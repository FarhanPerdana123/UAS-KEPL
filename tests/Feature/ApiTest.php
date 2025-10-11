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
        foreach (['/api/suppliers', '/api/products', '/api/transactions'] as $url) {
            $response = $this->getJson($url);
            if ($response->getStatusCode() !== 401) {
                dump($response->getContent());
            }
            $response->assertStatus(401);
        }
    }
}