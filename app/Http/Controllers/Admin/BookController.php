<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Branch;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::with(['branch', 'borrower'])
            ->search($request->query('q'))
            ->when($request->filled('branch'), fn ($q) => $q->where('books.branch_id', $request->query('branch')))
            ->orderBy('book_name')
            ->orderBy('id')
            ->paginate(25)
            ->withQueryString();

        return view('admin.books.index', [
            'books' => $books,
            'branches' => Branch::orderBy('location')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.books.create', ['branches' => Branch::orderBy('location')->get()]);
    }

    /** Creates N physical copies of one title. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'book_name' => ['required', 'string', 'max:100'],
            'book_author' => ['required', 'string', 'max:100'],
            'branch_id' => ['required', 'integer', 'exists:branches,id'],
            'copies' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        DB::transaction(function () use ($data) {
            for ($i = 0; $i < $data['copies']; $i++) {
                Book::create([
                    'book_name' => $data['book_name'],
                    'book_author' => $data['book_author'],
                    'branch_id' => $data['branch_id'],
                ]);
            }
        });

        return redirect()->route('admin.books.index')->with('status', "Pievienoti {$data['copies']} grāmatas “{$data['book_name']}” eksemplāri.");
    }

    public function edit(Book $book)
    {
        return view('admin.books.edit', [
            'book' => $book,
            'branches' => Branch::orderBy('location')->get(),
        ]);
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'book_name' => ['required', 'string', 'max:100'],
            'book_author' => ['required', 'string', 'max:100'],
            'branch_id' => ['required', 'integer', 'exists:branches,id'],
        ]);

        if ((int) $data['branch_id'] !== (int) $book->branch_id && $book->isOnLoan()) {
            return back()->withInput()->withErrors(['branch_id' => 'Šis eksemplārs ir izsniegts. Tas tiks pārvietots pēc atdošanas.']);
        }

        // A branch change here is logged in transfer_history by your trigger.
        $book->update($data);

        return redirect()->route('admin.books.index')->with('status', "Eksemplārs #{$book->id} atjaunināts.");
    }

    public function destroy(Book $book)
    {
        if ($book->isOnLoan()) {
            return back()->withErrors(['book' => "Eksemplārs #{$book->id} ir izsniegts un to nevar dzēst."]);
        }

        try {
            $book->delete();
        } catch (QueryException $e) {
            return back()->withErrors(['book' => "Eksemplāram #{$book->id} ir izsniegumu vai pārvietošanas vēsture, tāpēc to nevar dzēst."]);
        }

        return back()->with('status', "Eksemplārs #{$book->id} dzēsts.");
    }
}
