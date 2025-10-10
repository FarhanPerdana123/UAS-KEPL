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
        // Test register endpoint exists
        $response = $this->postJson('/api/register', []);
        $this->assertNotEquals(404, $response->getStatusCode());

        // Test login endpoint exists  
        $response = $this->postJson('/api/login', []);
        $this->assertNotEquals(404, $response->getStatusCode());

        // Test protected endpoints require authentication
        $response = $this->getJson('/api/suppliers');
        $response->assertStatus(401);

        $response = $this->getJson('/api/products');
        $response->assertStatus(401);

        $response = $this->getJson('/api/transactions');
        $response->assertStatus(401);
    }
}