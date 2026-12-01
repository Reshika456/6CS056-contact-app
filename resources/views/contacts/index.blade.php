@extends('layouts.app')

@section('title', 'Contacts')

@section('content')
    <h1>Contacts</h1>

    @forelse ($contacts as $contact)
        <div class="box">
            <h3>{{ $contact->name }}</h3>
            <p>{{ $contact->email }}</p>

            <a href="/contacts/{{ $contact->id }}">View</a> |
            <a href="/contacts/{{ $contact->id }}/edit">Edit</a>

            <form method="POST" action="/contacts/{{ $contact->id }}" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Delete this contact?')">Delete</button>
            </form>
        </div>
    @empty
        <p>No contacts found.</p>
    @endforelse
@endsection