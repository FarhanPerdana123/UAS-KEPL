<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test API routes exist and return proper responses
     */
    public function test_api_endpoints_exist(): void
    {
        // Test register endpoint validation (should return 422 for empty data)
        $response = $this->postJson('/api/register', []);
        $response->assertStatus(422);

        // Test login endpoint validation (should return 422 for empty data)
        $response = $this->postJson('/api/login', []);
        $response->assertStatus(422);

        // Test protected endpoints require authentication (should return 401)
        $response = $this->getJson('/api/suppliers');
        $response->assertStatus(401);

        $response = $this->getJson('/api/products');
        $response->assertStatus(401);

        $response = $this->getJson('/api/transactions');
        $response->assertStatus(401);
    }
}