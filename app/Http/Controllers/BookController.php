<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(): View
    {
        $books = Book::orderBy('title')->paginate(10);
        return view('books.index', compact('books'));
    }

    public function create(): View
    {
        return view('books.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn' => ['required', 'string', 'max:255', 'unique:books,isbn'],
            'copies_total' => ['required', 'integer', 'min:1'],
        ]);

        $data['copies_available'] = $data['copies_total'];
        Book::create($data);

        return redirect()->route('books.index')->with('status', 'Book created');
    }

    public function edit(Book $book): View
    {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn' => ['required', 'string', 'max:255', 'unique:books,isbn,' . $book->id],
            'copies_total' => ['required', 'integer', 'min:1'],
        ]);

        // Adjust available copies if total decreased below current available
        $delta = $data['copies_total'] - $book->copies_total;
        $book->fill($data);
        $book->copies_available = max(0, $book->copies_available + $delta);
        $book->save();

        return redirect()->route('books.index')->with('status', 'Book updated');
    }

    public function destroy(Book $book): RedirectResponse
    {
        $book->delete();
        return redirect()->route('books.index')->with('status', 'Book deleted');
    }
}


