@extends('layouts.app')

@section('content')
<h2>Edit Book</h2>

<form method="POST" action="{{ route('books.update', $book) }}" style="max-width:520px;">
    @csrf
    @method('PUT')
    <label>Title
        <input name="title" value="{{ old('title', $book->title) }}" required>
    </label>
    @error('title')<div style="color:#dc2626;">{{ $message }}</div>@enderror

    <label>Author
        <input name="author" value="{{ old('author', $book->author) }}" required>
    </label>
    @error('author')<div style="color:#dc2626;">{{ $message }}</div>@enderror

    <label>ISBN
        <input name="isbn" value="{{ old('isbn', $book->isbn) }}" required>
    </label>
    @error('isbn')<div style="color:#dc2626;">{{ $message }}</div>@enderror

    <label>Total Copies
        <input type="number" min="1" name="copies_total" value="{{ old('copies_total', $book->copies_total) }}" required>
    </label>
    @error('copies_total')<div style="color:#dc2626;">{{ $message }}</div>@enderror

    <div class="actions" style="margin-top:12px;">
        <button class="btn">Update</button>
        <a class="btn secondary" href="{{ route('books.index') }}">Cancel</a>
    </div>
</form>
@endsection


