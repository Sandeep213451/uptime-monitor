<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;
use App\Models\Client;
use App\Models\Website;
use App\Jobs\CheckWebsiteJob;
use App\Mail\WebsiteDown;

class CheckWebsiteJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_website_up_does_not_send_email()
    {
        Mail::fake();
        Http::fake([
            '*' => Http::response('OK', 200),
        ]);

        $client = Client::create(['email' => 'test@example.com']);
        $website = $client->websites()->create(['url' => 'https://example.com']);

        (new CheckWebsiteJob($website))->handle();

        $this->assertTrue($website->fresh()->is_up);
        Mail::assertNothingSent();
    }

    public function test_website_down_sends_email()
    {
        Mail::fake();
        Http::fake([
            '*' => Http::response('Error', 500),
        ]);

        $client = Client::create(['email' => 'test@example.com']);
        $website = $client->websites()->create(['url' => 'https://example.com']);

        (new CheckWebsiteJob($website))->handle();

        $this->assertFalse($website->fresh()->is_up);
        Mail::assertSent(WebsiteDown::class, function ($mail) use ($client) {
            return $mail->hasTo($client->email);
        });
    }
}
