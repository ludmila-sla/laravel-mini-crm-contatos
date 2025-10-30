<?php

namespace App\Listeners;

use App\Events\ContactScoreProcessed;
use Illuminate\Support\Facades\Log;

class LogContactScoreProcessed
{
    public function handle(ContactScoreProcessed $event)
    {
        $contact = $event->contact;
        Log::channel('contact')->info('Score processed', [
            'id' => $contact->id,
            'email' => $contact->email,
            'score' => $contact->score,
            'timestamp' => now(),
        ]);
    }
}
