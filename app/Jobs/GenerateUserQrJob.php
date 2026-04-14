<?php
namespace App\Jobs;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenerateUserQrJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public User $user;

    /**
     * Create a new job instance.
     */
    public function __construct(User $user)
    {
        $this->user = $user;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $user = $this->user;

        try {
            $content = url('/profile/' . $user->id);
            $fileName = 'qr_codes/user_' . $user->id . '_' . time() . '.png';
            $fullPath = storage_path('app/public/' . $fileName);

            // Try Endroid first
            if (class_exists('Endroid\\QrCode\\Builder\\Builder') && method_exists('Endroid\\QrCode\\Builder\\Builder', 'create')) {
                \Endroid\QrCode\Builder\Builder::create()
                    ->data($content)
                    ->size(300)
                    ->margin(10)
                    ->build()
                    ->saveToFile($fullPath);
            } elseif (class_exists('BaconQrCode\\Writer')) {
                // Fallback to BaconQrCode (installed)
                try {
                    $renderer = new \BaconQrCode\Renderer\ImageRenderer(
                        new \BaconQrCode\Renderer\RendererStyle\RendererStyle(300),
                        new \BaconQrCode\Renderer\Image\GdImageBackEnd()
                    );
                    $writer = new \BaconQrCode\Writer($renderer);
                    $writer->writeFile($content, $fullPath);
                } catch (\Throwable $e) {
                    // Try Imagick backend if GD not available
                    $renderer = new \BaconQrCode\Renderer\ImageRenderer(
                        new \BaconQrCode\Renderer\RendererStyle\RendererStyle(300),
                        new \BaconQrCode\Renderer\Image\ImagickImageBackEnd()
                    );
                    $writer = new \BaconQrCode\Writer($renderer);
                    $writer->writeFile($content, $fullPath);
                }
            } else {
                Log::warning('No QR library available to generate QR for user '.$user->id);
                return;
            }

            $user->qr_code_path = $fileName;
            $user->qr_generated_at = now();
            $user->save();
        } catch (\Throwable $e) {
            Log::error('Failed to generate QR in job for user '.($user->id ?? 'unknown').': '.$e->getMessage());
        }
    }
}
