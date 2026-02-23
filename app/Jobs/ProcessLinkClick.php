<?php 

namespace App\Jobs;

use App\Models\Link;
use App\Models\Analytic;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Bus\Dispatchable;
use Jenssegers\Agent\Agent; // Install via composer

class ProcessLinkClick implements ShouldQueue {
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        protected $linkId, 
        protected $ip, 
        protected $userAgent, 
        protected $referrer
    ) {}

    public function handle() {
        $agent = new Agent();
        $agent->setUserAgent($this->userAgent);

        // Simpan data analitik
        Analytic::create([
            'link_id' => $this->linkId,
            'ip_address' => $this->ip,
            'device' => $agent->isMobile() ? 'Mobile' : ($agent->isTablet() ? 'Tablet' : 'Desktop'),
            'browser' => $agent->browser(),
            'platform' => $agent->platform(),
            'referrer' => $this->referrer,
        ]);

        // Increment total klik di MariaDB
        Link::where('id', $this->linkId)->increment('total_clicks');
    }
}
