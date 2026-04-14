<?php
namespace App\Listeners;

use Illuminate\Auth\Events\Registered;
use App\Jobs\GenerateUserQrJob;

class GenerateUserQr
{
    /**
     * Handle the event.
     */
    public function handle(Registered $event): void
    {
        $user = $event->user;

        // Dispatch a queued job to generate the QR code (job is safe if QR library missing)
        GenerateUserQrJob::dispatch($user);
    }
}
