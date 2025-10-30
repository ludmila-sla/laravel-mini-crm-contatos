<?php

namespace App\Observers;

use App\Models\Contact;
use Illuminate\Support\Facades\Log;

class ContactObserver
{
    public function saving(Contact $contact)
    {
        $contact->phone = preg_replace('/\D/', '', $contact->phone);
    }

    public function created(Contact $contact)
    {
        Log::info("Contact created", [
            'id' => $contact->id,
            'email' => $contact->email,
            'timestamp' => now(),
        ]);
    }
}
