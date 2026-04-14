<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class BackfillUserQrs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:backfill-qrs {--force : Continue even if errors occur}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate QR codes for users missing qr_code_path';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $users = User::whereNull('qr_code_path')->get();
        $total = $users->count();
        $this->info("Found {$total} users without QR code.");

        if ($total === 0) {
            return 0;
        }

        foreach ($users as $user) {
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
                    try {
                        $renderer = new \BaconQrCode\Renderer\ImageRenderer(
                            new \BaconQrCode\Renderer\RendererStyle\RendererStyle(300),
                            new \BaconQrCode\Renderer\Image\GdImageBackEnd()
                        );
                        $writer = new \BaconQrCode\Writer($renderer);
                        $writer->writeFile($content, $fullPath);
                    } catch (\Throwable $e) {
                        $renderer = new \BaconQrCode\Renderer\ImageRenderer(
                            new \BaconQrCode\Renderer\RendererStyle\RendererStyle(300),
                            new \BaconQrCode\Renderer\Image\ImagickImageBackEnd()
                        );
                        $writer = new \BaconQrCode\Writer($renderer);
                        $writer->writeFile($content, $fullPath);
                    }
                } else {
                    $this->error('No QR library available. Install endroid/qr-code or bacon/bacon-qr-code.');
                    return 1;
                }

                $user->qr_code_path = $fileName;
                $user->qr_generated_at = now();
                $user->save();

                $this->info("Generated QR for user {$user->id}");
                // avoid same-timestamp collisions
                sleep(1);
            } catch (\Throwable $e) {
                $this->error("Failed to generate QR for user {$user->id}: " . $e->getMessage());
                Log::error('BackfillUserQrs error for user '.$user->id.': '.$e->getMessage());
                if (! $this->option('force')) {
                    return 1;
                }
            }
        }

        $this->info('Backfill complete.');
        return 0;
    }
}
