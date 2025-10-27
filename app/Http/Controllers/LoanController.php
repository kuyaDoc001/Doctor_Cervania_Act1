<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(): View
    {
        $loans = Loan::with(['book', 'member'])
            ->orderByDesc('created_at')
            ->paginate(10);
        return view('loans.index', compact('loans'));
    }

    public function create(): View
    {
        $books = Book::orderBy('title')->get();
        $members = Member::orderBy('name')->get();
        return view('loans.create', compact('books', 'members'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'book_id' => ['required', 'exists:books,id'],
            'member_id' => ['required', 'exists:members,id'],
            'loaned_at' => ['required', 'date'],
            'due_at' => ['required', 'date', 'after_or_equal:loaned_at'],
        ]);

        $book = Book::findOrFail($data['book_id']);
        if ($book->copies_available < 1) {
            return back()->withErrors(['book_id' => 'No copies available'])->withInput();
        }

        $loan = Loan::create($data);
        $book->decrement('copies_available');

        return redirect()->route('loans.index')->with('status', 'Loan created');
    }

    public function edit(Loan $loan): View
    {
        $books = Book::orderBy('title')->get();
        $members = Member::orderBy('name')->get();
        return view('loans.edit', compact('loan', 'books', 'members'));
    }

    public function update(Request $request, Loan $loan): RedirectResponse
    {
        $data = $request->validate([
            'book_id' => ['required', 'exists:books,id'],
            'member_id' => ['required', 'exists:members,id'],
            'loaned_at' => ['required', 'date'],
            'due_at' => ['required', 'date', 'after_or_equal:loaned_at'],
            'returned_at' => ['nullable', 'date'],
        ]);

        $loan->update($data);
        return redirect()->route('loans.index')->with('status', 'Loan updated');
    }

    public function destroy(Loan $loan): RedirectResponse
    {
        if ($loan->returned_at === null) {
            $loan->book->increment('copies_available');
        }
        $loan->delete();
        return redirect()->route('loans.index')->with('status', 'Loan deleted');
    }

    public function return(Loan $loan): RedirectResponse
    {
        if ($loan->returned_at === null) {
            $loan->update(['returned_at' => now()->toDateString()]);
            $loan->book->increment('copies_available');
        }
        return redirect()->route('loans.index')->with('status', 'Book returned');
    }
}


