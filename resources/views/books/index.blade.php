@extends('layouts.app')

@section('content')
<div class="actions" style="margin-bottom:12px;">
    <a class="btn" href="{{ route('books.create') }}">Add Book</a>
    <a class="btn secondary" href="{{ route('loans.create') }}">New Loan</a>
    <a class="btn secondary" href="{{ route('members.create') }}">Add Member</a>
    <a class="btn secondary" href="{{ route('loans.index') }}">View Loans</a>
    <a class="btn secondary" href="{{ route('members.index') }}">View Members</a>
  </div>

<table>
    <thead>
        <tr>
            <th>Title</th>
            <th>Author</th>
            <th>ISBN</th>
            <th>Available</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @foreach($books as $book)
        <tr>
            <td>{{ $book->title }}</td>
            <td>{{ $book->author }}</td>
            <td>{{ $book->isbn }}</td>
            <td>{{ $book->copies_available }} / {{ $book->copies_total }}</td>
            <td class="actions">
                <a class="btn secondary" href="{{ route('books.edit', $book) }}">Edit</a>
                <form class="inline" method="POST" action="{{ route('books.destroy', $book) }}">
                    @csrf
                    @method('DELETE')
                    <button class="btn danger" onclick="return confirm('Delete this book?')">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

<div style="margin-top:12px;">
    {{ $books->links() }}
  </div>
@endsection


