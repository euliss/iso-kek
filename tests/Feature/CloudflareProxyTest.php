<?php

namespace Tests\Feature;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class CloudflareProxyTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::get('/_test/client-ip', fn (Request $request) => $request->ip().'|'.($request->secure() ? 'https' : 'http'));
    }

    public function test_visitor_ip_is_read_from_cloudflare_headers(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '172.70.10.20'])
            ->withHeaders(['X-Forwarded-For' => '203.0.113.9', 'X-Forwarded-Proto' => 'https'])
            ->get('/_test/client-ip')
            ->assertSeeText('203.0.113.9|https');
    }

    public function test_forwarded_headers_from_other_sources_are_ignored(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.7'])
            ->withHeaders(['X-Forwarded-For' => '203.0.113.9', 'X-Forwarded-Proto' => 'https'])
            ->get('/_test/client-ip')
            ->assertSeeText('198.51.100.7|http');
    }
}
