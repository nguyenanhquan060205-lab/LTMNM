<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class StudentTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_hello_route_returns_laravel_12(): void
    {
        $response = $this->get('/hello');

        $response->assertStatus(200);
        $response->assertSee('Laravel 12');
    }
}
