<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use DatabaseTransactions;

    public function test_login_is_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 10; $attempt++) {
            $this->post('/login', [
                'email' => 'invalid@example.test',
                'password' => 'wrong-password',
            ]);
        }

        $this->post('/login', [
            'email' => 'invalid@example.test',
            'password' => 'wrong-password',
        ])->assertStatus(429);
    }

    public function test_public_api_order_creation_is_not_exposed(): void
    {
        $this->postJson('/api/v1/orders', [
            'table_id' => 1,
            'customer_session_id' => 'spoofed',
            'items' => [],
        ])->assertNotFound();
    }
}
