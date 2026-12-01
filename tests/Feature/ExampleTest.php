<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->withSession([
            'portal_access_token' => 'encrypted-token',
            'portal_user' => ['full_name' => 'Portal User', 'job_position' => 'Staf'],
        ])->get('/');

        $response->assertOk();
    }
}
