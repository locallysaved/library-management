<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Branch;
use App\Models\LoanHistory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $status = in_array($request->query('status'), ['overdue', 'history'], true) ? $request->query('status') : 'active';
        $q = trim((string) $request->query('q', ''));
        $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q).'%';

        if ($status === 'history') {
            $rows = LoanHistory::with(['book', 'user', 'issuedBranch', 'returnedBranch'])
                ->when($q !== '', function ($x) use ($q, $like) {
                    $x->where(function ($w) use ($q, $like) {
                        $w->whereHas('user', fn ($u) => $u->search($q))
                            ->orWhereHas('book', fn ($b) => $b->where('book_name', 'ilike', $like));
                        if (ctype_digit($q)) {
                            $w->orWhere('book_id', (int) $q);
                        }
                    });
                })
                ->orderByDesc('returned_at')
                ->paginate(20)
                ->withQueryString();
        } else {
            $rows = Book::with(['borrower', 'branch'])
                ->whereNotNull('user_id')
                ->when($status === 'overdue', fn ($x) => $x->whereDate('due_date', '<', today()))
                ->when($q !== '', function ($x) use ($q, $like) {
                    $x->where(function ($w) use ($q, $like) {
                        $w->whereHas('borrower', fn ($u) => $u->search($q))
                            ->orWhere('book_name', 'ilike', $like);
                        if (ctype_digit($q)) {
                            $w->orWhere('books.id', (int) $q);
                        }
                    });
                })
                ->orderBy('due_date')
                ->paginate(20)
                ->withQueryString();
        }

        return view('staff.loans.index', [
            'rows' => $rows,
            'branches' => Branch::orderBy('location')->get(),
            'status' => $status,
            'q' => $q,
        ]);
    }

    /** Issue a copy to a reader. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'reader_email' => ['required', 'email', 'exists:users,email'],
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'due_date' => ['required', 'date', 'after:today'],
        ]);

        $reader = User::where('email', $data['reader_email'])->firstOrFail();

        DB::transaction(function () use ($data, $reader, $request) {
            // lock the copy's row so two librarians can't issue it at the same moment
            $book = Book::lockForUpdate()->findOrFail($data['book_id']);

            if ($book->isOnLoan()) {
                throw ValidationException::withMessages(['book_id' => "Eksemplārs #{$book->id} jau ir izsniegts."]);
            }

            if (Book::where('user_id', $reader->id)->count() >= Book::MAX_LOANS_PER_READER) {
                throw ValidationException::withMessages(['reader_email' => 'Šim lasītājam jau ir maksimālais grāmatu skaits ('.Book::MAX_LOANS_PER_READER.').']);
            }

            // one UPDATE, so your chk_loan_consistency constraint is always satisfied
            Book::whereKey($book->id)->update([
                'user_id' => $reader->id,
                'due_date' => $data['due_date'],
                'issued_at' => now(),
                'issued_by' => $request->user()->id,
            ]);
        });

        return back()->with('status', "Eksemplārs #{$data['book_id']} izsniegts lietotājam {$reader->name}.");
    }

    /** Return a copy to ANY branch. */
    public function return(Request $request, Book $book)
    {
        $data = $request->validate([
            'branch_id' => ['required', 'integer', 'exists:branches,id'],
        ]);

        DB::transaction(function () use ($book, $data, $request) {
            $book = Book::lockForUpdate()->findOrFail($book->id);

            if (! $book->isOnLoan()) {
                throw ValidationException::withMessages(['book' => "Eksemplārs #{$book->id} nav izsniegts."]);
            }

            // archive the finished loan (a copy doesn't change branch while on loan,
            // so its current branch is where it was issued)
            LoanHistory::create([
                'book_id' => $book->id,
                'user_id' => $book->user_id,
                'issued_by' => $book->issued_by,
                'issued_branch_id' => $book->branch_id,
                'issued_at' => $book->issued_at,
                'due_date' => $book->due_date,
                'returned_at' => now(),
                'returned_branch_id' => $data['branch_id'],
                'received_by' => $request->user()->id,
            ]);

            // Clear the loan AND move the copy in one UPDATE. If the branch differs, your
            // trg_log_transfer trigger writes the transfer_history row automatically.
            Book::whereKey($book->id)->update([
                'user_id' => null,
                'due_date' => null,
                'issued_at' => null,
                'issued_by' => null,
                'branch_id' => $data['branch_id'],
            ]);
        });

        return back()->with('status', 'Grāmata atdota.');
    }
}
