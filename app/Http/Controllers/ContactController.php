<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    
    public function index()
    {
        $contacts = Contact::latest()->get();
        return view('contacts.index', compact('contacts'));
    }

    
    public function create()
    {
        return view('contacts.create');
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required',
            'email' => 'required|email',
        ]);

        Contact::create($request->only('name', 'email'));

        return redirect('/contacts')->with('success', 'Contact added!');
    }

    
    public function show(Contact $contact)
    {
        return view('contacts.show', compact('contact'));
    }

    // Edit form
    public function edit(Contact $contact)
    {
        return view('contacts.edit', compact('contact'));
    }

    
    public function update(Request $request, Contact $contact)
    {
        $request->validate([
            'name'  => 'required',
            'email' => 'required|email',
        ]);

        $contact->update($request->only('name', 'email'));

        return redirect('/contacts')->with('success', 'Contact updated!');
    }

    
    public function destroy(Contact $contact)
    {
        $contact->delete();

        return redirect('/contacts')->with('success', 'Contact deleted!');
    }
}