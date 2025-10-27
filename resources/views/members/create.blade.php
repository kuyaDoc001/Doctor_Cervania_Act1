@extends('layouts.app')

@section('content')
<h2>Add Member</h2>

<form method="POST" action="{{ route('members.store') }}" style="max-width:520px;">
    @csrf
    <label>Name
        <input name="name" value="{{ old('name') }}" required>
    </label>
    @error('name')<div style="color:#dc2626;">{{ $message }}</div>@enderror

    <label>Email
        <input type="email" name="email" value="{{ old('email') }}" required>
    </label>
    @error('email')<div style="color:#dc2626;">{{ $message }}</div>@enderror

    <label>Phone
        <input name="phone" value="{{ old('phone') }}">
    </label>
    @error('phone')<div style="color:#dc2626;">{{ $message }}</div>@enderror

    <div class="actions" style="margin-top:12px;">
        <button class="btn">Save</button>
        <a class="btn secondary" href="{{ route('members.index') }}">Cancel</a>
    </div>
</form>
@endsection


