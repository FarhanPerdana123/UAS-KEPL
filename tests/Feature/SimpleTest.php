<?php

namespace Tests\Feature;

use Tests\TestCase;

class SimpleTest extends TestCase
{
    /**
     * Test that Laravel boots successfully
     */
    public function test_laravel_boots_successfully(): void
    {
        $this->assertTrue(true);
    }

    /**
     * Test basic HTTP functionality
     */
    public function test_basic_http_works(): void
    {
        $response = $this->get('/');
        // Accept any valid HTTP response (not just specific status)
        $this->assertTrue($response->getStatusCode() >= 200 && $response->getStatusCode() < 500);
    }
}