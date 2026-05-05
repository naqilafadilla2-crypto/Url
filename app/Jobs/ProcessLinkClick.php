<?php 

namespace App\Jobs;

use App\Models\Link;
use App\Models\Analytic;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Log;

class ProcessLinkClick implements ShouldQueue {
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        protected $linkId, 
        protected $ip, 
        protected $userAgent, 
        protected $referrer
    ) {}

    public function handle() {
        try {
            // Simpan data analitik
            $device = 'Desktop';
            $browser = 'Unknown';
            $platform = 'Unknown';
            
            // Coba parse user agent dengan aman
            try {
                $agent = new \Jenssegers\Agent\Agent();
                $agent->setUserAgent($this->userAgent);
                $device = $agent->isMobile() ? 'Mobile' : ($agent->isTablet() ? 'Tablet' : 'Desktop');
                $browser = $agent->browser() ?: 'Unknown';
                $platform = $agent->platform() ?: 'Unknown';
            } catch (\Exception $e) {
                Log::warning("Failed to parse user agent: {$e->getMessage()}");
                // Lanjut dengan default values
            }

            Analytic::create([
                'link_id' => $this->linkId,
                'ip_address' => $this->ip,
                'device' => $device,
                'browser' => $browser,
                'platform' => $platform,
                'referrer' => $this->referrer,
            ]);
        } catch (\Exception $e) {
            Log::error("Failed to create analytic record for link {$this->linkId}: {$e->getMessage()}");
            // Jangan throw exception, biarkan job complete
        }
    }
}
