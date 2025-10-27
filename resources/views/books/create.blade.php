@extends('layouts.app')

@section('content')
<h2>Add Book</h2>

<form method="POST" action="{{ route('books.store') }}" style="max-width:520px;">
    @csrf
    <label>Title
        <input name="title" value="{{ old('title') }}" required>
    </label>
    @error('title')<div style="color:#dc2626;">{{ $message }}</div>@enderror

    <label>Author
        <input name="author" value="{{ old('author') }}" required>
    </label>
    @error('author')<div style="color:#dc2626;">{{ $message }}</div>@enderror

    <label>ISBN
        <input name="isbn" value="{{ old('isbn') }}" required>
    </label>
    @error('isbn')<div style="color:#dc2626;">{{ $message }}</div>@enderror

    <label>Total Copies
        <input type="number" min="1" name="copies_total" value="{{ old('copies_total', 1) }}" required>
    </label>
    @error('copies_total')<div style="color:#dc2626;">{{ $message }}</div>@enderror

    <div class="actions" style="margin-top:12px;">
        <button class="btn">Save</button>
        <a class="btn secondary" href="{{ route('books.index') }}">Cancel</a>
    </div>
</form>
@endsection


