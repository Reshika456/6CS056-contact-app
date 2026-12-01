<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;
use App\Http\Resources\ContactResource;
use App\Models\Contact;

class ContactController extends Controller
{
    // GET /api/contacts → sabai contacts
    public function index()
    {
        return ContactResource::collection(Contact::latest()->get());
    }

    // POST /api/contacts → naya contact banaune (201)
    public function store(StoreContactRequest $request)
    {
        $contact = Contact::create($request->validated());
        return (new ContactResource($contact))->response()->setStatusCode(201);
    }

    // GET /api/contacts/{id} → ek ota contact
    public function show(Contact $contact)
    {
        return new ContactResource($contact);
    }

    // PUT /api/contacts/{id} → contact update
    public function update(UpdateContactRequest $request, Contact $contact)
    {
        $contact->update($request->validated());
        return new ContactResource($contact);
    }

    // DELETE /api/contacts/{id} → contact delete (204)
    public function destroy(Contact $contact)
    {
        $contact->delete();
        return response()->noContent();
    }
}