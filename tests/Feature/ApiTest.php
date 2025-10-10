<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create a test user
        $this->user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
        ]);
    }

    /**
     * Test API authentication endpoint
     */
    public function test_api_login_returns_token(): void
    {
        $response = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'access_token',
                    'token_type',
                    'user'
                ]);
    }

    /**
     * Test API login with invalid credentials
     */
    public function test_api_login_fails_with_invalid_credentials(): void
    {
        $response = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(401)
                ->assertJson([
                    'message' => 'Invalid credentials'
                ]);
    }

    /**
     * Test suppliers API endpoint requires authentication
     */
    public function test_suppliers_api_requires_authentication(): void
    {
        $response = $this->getJson('/api/suppliers');

        $response->assertStatus(401);
    }

    /**
     * Test products API endpoint requires authentication
     */
    public function test_products_api_requires_authentication(): void
    {
        $response = $this->getJson('/api/products');

        $response->assertStatus(401);
    }

    /**
     * Test transactions API endpoint requires authentication
     */
    public function test_transactions_api_requires_authentication(): void
    {
        $response = $this->getJson('/api/transactions');

        $response->assertStatus(401);
    }
}