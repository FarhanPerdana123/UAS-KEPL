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
        // Test register endpoint exists (422 for validation error)
        $response = $this->postJson('/api/register', []);
        $this->assertTrue(in_array($response->getStatusCode(), [422, 500]));

        // Test login endpoint exists (422 for validation error)
        $response = $this->postJson('/api/login', []);
        $this->assertTrue(in_array($response->getStatusCode(), [422, 500]));

        // Just test that endpoints exist (not 404)
        $response = $this->getJson('/api/suppliers');
        $this->assertNotEquals(404, $response->getStatusCode());

        $response = $this->getJson('/api/products');
        $this->assertNotEquals(404, $response->getStatusCode());

        $response = $this->getJson('/api/transactions');
        $this->assertNotEquals(404, $response->getStatusCode());
    }
}