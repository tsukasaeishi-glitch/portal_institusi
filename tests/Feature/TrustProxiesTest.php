<?php

namespace Tests\Feature;

use Tests\TestCase;

class TrustProxiesTest extends TestCase
{
    public function test_forwarded_https_protocol_from_proxy_is_trusted(): void
    {
        $response = $this->withHeaders([
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'portal.example.vercel.app',
            'X-Forwarded-Port' => '443',
        ])->get('http://portal.example.vercel.app/admin/dashboard');

        $response->assertRedirect('https://portal.example.vercel.app/login');
    }
}
