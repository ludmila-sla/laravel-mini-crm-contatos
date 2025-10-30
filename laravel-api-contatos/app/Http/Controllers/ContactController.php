<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessContactScore;
use App\Http\Requests\StoreContactRequest;
use App\Http\Resources\ContactResource;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return Contact::all();
    }

    public function show($id)
    {
        return Contact::findOrFail($id);
    }

    public function store(StoreContactRequest $request)
    {
        $contact = Contact::create($request->validated());
        return new ContactResource($contact);
    }


    public function update(Request $request, $id)
    {
        $contact = Contact::findOrFail($id);

        $data = $request->validate([
            'name' => 'sometimes|required|string',
            'email' => 'sometimes|required|email|unique:contacts,email,' . $id,
            'phone' => 'sometimes|required|string',
            'score' => 'integer',
            'updated_at' => 'nullable|date'
        ]);

        $contact->update($data);

        return response()->json($contact);
    }

    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->deleted_at = now();
        $contact->update();

        return response()->json(['message' => 'Contact deleted']);
    }
    public function processScore($id)
    {
        $contact = Contact::findOrFail($id);
        ProcessContactScore::dispatch($contact);
        return response()->json(['message' => 'Score processing dispatched']);
    }
}
