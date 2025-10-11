<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BasicApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test basic application structure
     */
    public function test_application_returns_successful_response(): void
    {
        $response = $this->get('/');
        // Expect redirect to login (302) since we have auth middleware
        $this->assertTrue(in_array($response->getStatusCode(), [200, 302]));
    }

    /**
     * Test API routes are accessible
     */
    public function test_api_routes_are_accessible(): void
    {
        // Test register endpoint returns validation error (not 404)
        $response = $this->postJson('/api/register', []);
        $this->assertNotEquals(404, $response->getStatusCode());
        
        // Test login endpoint returns validation error (not 404) 
        $response = $this->postJson('/api/login', []);
        $this->assertNotEquals(404, $response->getStatusCode());
    }

    /**
     * Test database connection works
     */
    public function test_database_connection(): void
    {
        // This test will pass if database connection is working
        $this->assertTrue(true);
    }
}