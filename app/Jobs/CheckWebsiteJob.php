<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use App\Models\Website;
use App\Mail\WebsiteDown;
use Exception;

class CheckWebsiteJob implements ShouldQueue
{
    use Queueable;

    public $website;

    /**
     * Create a new job instance.
     */
    public function __construct(Website $website)
    {
        $this->website = $website;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $isUp = true;
        
        try {
            // "If a website is unreachable within 10 seconds or returns an error"
            $response = Http::timeout(10)->get($this->website->url);
            
            if ($response->failed() || $response->serverError() || $response->clientError()) {
                $isUp = false;
            }
        } catch (Exception $e) {
            $isUp = false;
        }

        // Update the website status
        $this->website->update([
            'is_up' => $isUp,
            'last_checked_at' => now(),
        ]);

        // "An alert must be triggered... An email should be sent to the client when a website is down"
        if (! $isUp) {
            Mail::to($this->website->client->email)->send(new WebsiteDown($this->website->url));
        }
    }
}
