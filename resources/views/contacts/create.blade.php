@extends('layouts.app')

@section('title', 'Add Contact')

@section('content')
    <h1>Add Contact</h1>

    <form method="POST" action="/contacts">
        @csrf

        <label>Name</label>
        <input type="text" name="name" value="{{ old('name') }}">
        @error('name')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Email</label>
        <input type="text" name="email" value="{{ old('email') }}">
        @error('email')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit">Save</button>
    </form>
@endsection