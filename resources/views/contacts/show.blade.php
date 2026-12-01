@extends('layouts.app')

@section('title', $contact->name)

@section('content')
    <h1>{{ $contact->name }}</h1>
    <p><strong>Email:</strong> {{ $contact->email }}</p>
    <p><strong>Created:</strong> {{ $contact->created_at }}</p>
    <p><strong>Updated:</strong> {{ $contact->updated_at }}</p>

    <a href="/contacts/{{ $contact->id }}/edit">Edit</a> |
    <a href="/contacts">Back</a>
@endsection