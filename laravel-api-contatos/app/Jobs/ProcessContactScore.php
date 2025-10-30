<?php

namespace App\Jobs;

use App\Events\ContactScoreProcessed;
use App\Models\Contact;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessContactScore implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $contact;

    public function __construct(Contact $contact)
    {
        $this->contact = $contact;
        $this->queue = 'contacts';
    }

    public function handle()
    {
        sleep(2);

        $this->contact->score = rand(0, 100);
        $this->contact->processed_at = now();
        $this->contact->save();

        ContactScoreProcessed::dispatch($this->contact);
    }
}
