@extends('layouts.app')

@section('title', 'Edit Contact')

@section('content')
    <h1>Edit Contact</h1>

    <form method="POST" action="/contacts/{{ $contact->id }}">
        @csrf
        @method('PUT')

        <label>Name</label>
        <input type="text" name="name" value="{{ old('name', $contact->name) }}">
        @error('name')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Email</label>
        <input type="text" name="email" value="{{ old('email', $contact->email) }}">
        @error('email')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit">Update</button>
    </form>
@endsection