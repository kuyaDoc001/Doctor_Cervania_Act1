@extends('layouts.app')

@section('content')
<div class="actions" style="margin-bottom:12px;">
    <a class="btn" href="{{ route('loans.create') }}">New Loan</a>
    <a class="btn secondary" href="{{ route('books.index') }}">View Books</a>
    <a class="btn secondary" href="{{ route('members.index') }}">View Members</a>
  </div>

<table>
    <thead>
        <tr>
            <th>Book</th>
            <th>Member</th>
            <th>Loaned</th>
            <th>Due</th>
            <th>Returned</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @foreach($loans as $loan)
        <tr>
            <td>{{ $loan->book->title }}</td>
            <td>{{ $loan->member->name }}</td>
            <td>{{ $loan->loaned_at->format('Y-m-d') }}</td>
            <td>{{ $loan->due_at->format('Y-m-d') }}</td>
            <td>{{ $loan->returned_at? $loan->returned_at->format('Y-m-d') : '—' }}</td>
            <td class="actions">
                <a class="btn secondary" href="{{ route('loans.edit', $loan) }}">Edit</a>
                @if(!$loan->returned_at)
                <form class="inline" method="POST" action="{{ route('loans.return', $loan) }}">
                    @csrf
                    @method('PATCH')
                    <button class="btn">Mark Returned</button>
                </form>
                @endif
                <form class="inline" method="POST" action="{{ route('loans.destroy', $loan) }}">
                    @csrf
                    @method('DELETE')
                    <button class="btn danger" onclick="return confirm('Delete this loan?')">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

<div style="margin-top:12px;">
    {{ $loans->links() }}
  </div>
@endsection


