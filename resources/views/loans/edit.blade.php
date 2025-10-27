@extends('layouts.app')

@section('content')
<h2>Edit Loan</h2>

<form method="POST" action="{{ route('loans.update', $loan) }}" style="max-width:520px;">
    @csrf
    @method('PUT')
    <label>Book
        <select name="book_id" required>
            @foreach($books as $book)
                <option value="{{ $book->id }}" @selected(old('book_id', $loan->book_id)==$book->id)>
                    {{ $book->title }}
                </option>
            @endforeach
        </select>
    </label>
    @error('book_id')<div style="color:#dc2626;">{{ $message }}</div>@enderror

    <label>Member
        <select name="member_id" required>
            @foreach($members as $member)
                <option value="{{ $member->id }}" @selected(old('member_id', $loan->member_id)==$member->id)>{{ $member->name }}</option>
            @endforeach
        </select>
    </label>
    @error('member_id')<div style="color:#dc2626;">{{ $message }}</div>@enderror

    <label>Loaned At
        <input type="date" name="loaned_at" value="{{ old('loaned_at', $loan->loaned_at->toDateString()) }}" required>
    </label>
    @error('loaned_at')<div style="color:#dc2626;">{{ $message }}</div>@enderror

    <label>Due At
        <input type="date" name="due_at" value="{{ old('due_at', $loan->due_at->toDateString()) }}" required>
    </label>
    @error('due_at')<div style="color:#dc2626;">{{ $message }}</div>@enderror

    <label>Returned At
        <input type="date" name="returned_at" value="{{ old('returned_at', optional($loan->returned_at)->toDateString()) }}">
    </label>
    @error('returned_at')<div style="color:#dc2626;">{{ $message }}</div>@enderror

    <div class="actions" style="margin-top:12px;">
        <button class="btn">Update</button>
        <a class="btn secondary" href="{{ route('loans.index') }}">Cancel</a>
    </div>
</form>
@endsection


