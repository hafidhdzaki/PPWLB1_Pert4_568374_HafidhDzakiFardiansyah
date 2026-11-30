<?php

namespace App\Jobs;

use App\Models\Contact;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendContactNotification implements ShouldQueue
{
    use Queueable;

    public int $tries = 2;

    public function __construct(public Contact $contact)
    {
    }

    public function handle(): void
    {
         throw new \Exception('Simulasi gagal');

        sleep(3);

        Log::info("Pesan baru dari {$this->contact->name}", [
            'contact_id' => $this->contact->id,
            'email'      => $this->contact->email,
        ]);
    }

    public function failed(Throwable $exception): void
    {
        Log::error("Job SendContactNotification gagal untuk contact_id: {$this->contact->id}", [
            'contact_id' => $this->contact->id,
            'error'      => $exception->getMessage(),
        ]);
    }
}