@extends('layouts.app')

@section('content')
<h2>New Loan</h2>

<form method="POST" action="{{ route('loans.store') }}" style="max-width:520px;">
    @csrf
    <label>Book
        <select name="book_id" required>
            <option value="">Select a book</option>
            @foreach($books as $book)
                <option value="{{ $book->id }}" @selected(old('book_id')==$book->id)>
                    {{ $book->title }} ({{ $book->copies_available }}/{{ $book->copies_total }})
                </option>
            @endforeach
        </select>
    </label>
    @error('book_id')<div style="color:#dc2626;">{{ $message }}</div>@enderror

    <label>Member
        <select name="member_id" required>
            <option value="">Select a member</option>
            @foreach($members as $member)
                <option value="{{ $member->id }}" @selected(old('member_id')==$member->id)>{{ $member->name }}</option>
            @endforeach
        </select>
    </label>
    @error('member_id')<div style="color:#dc2626;">{{ $message }}</div>@enderror

    <label>Loaned At
        <input type="date" name="loaned_at" value="{{ old('loaned_at', now()->toDateString()) }}" required>
    </label>
    @error('loaned_at')<div style="color:#dc2626;">{{ $message }}</div>@enderror

    <label>Due At
        <input type="date" name="due_at" value="{{ old('due_at', now()->addDays(14)->toDateString()) }}" required>
    </label>
    @error('due_at')<div style="color:#dc2626;">{{ $message }}</div>@enderror

    <div class="actions" style="margin-top:12px;">
        <button class="btn">Save</button>
        <a class="btn secondary" href="{{ route('loans.index') }}">Cancel</a>
    </div>
</form>
@endsection


