@extends('layouts.app')

@section('content')
<div class="actions" style="margin-bottom:12px;">
    <a class="btn" href="{{ route('members.create') }}">Add Member</a>
    <a class="btn secondary" href="{{ route('books.index') }}">View Books</a>
    <a class="btn secondary" href="{{ route('loans.index') }}">View Loans</a>
  </div>

<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @foreach($members as $member)
        <tr>
            <td>{{ $member->name }}</td>
            <td>{{ $member->email }}</td>
            <td>{{ $member->phone }}</td>
            <td class="actions">
                <a class="btn secondary" href="{{ route('members.edit', $member) }}">Edit</a>
                <form class="inline" method="POST" action="{{ route('members.destroy', $member) }}">
                    @csrf
                    @method('DELETE')
                    <button class="btn danger" onclick="return confirm('Delete this member?')">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

<div style="margin-top:12px;">
    {{ $members->links() }}
  </div>
@endsection


