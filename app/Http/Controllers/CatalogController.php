<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Branch;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $titles = Book::query()
            ->search($request->query('q'))
            ->when($request->filled('branch'), fn ($q) => $q->where('books.branch_id', $request->query('branch')))
            ->select('books.book_name', 'books.book_author')
            ->selectRaw('count(*) as copies')
            ->selectRaw('count(books.user_id) as on_loan') // counts only non-null = copies out on loan
            ->groupBy('books.book_name', 'books.book_author')
            ->orderBy('books.book_name')
            ->paginate(20)
            ->withQueryString();

        return view('catalog.index', [
            'titles' => $titles,
            'branches' => Branch::orderBy('location')->get(),
        ]);
    }
}
