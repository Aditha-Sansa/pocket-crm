<?php

namespace Tests\Feature;

use DB;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_user_can_register(): void
    {
        $response = $this->post('/api/register', [
            'name' => 'Test User',
            'email' => 'test@gmail.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'tenant_name' => 'Test Tenant'
        ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('tenants', [
            'name' => 'Test Tenant'
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'test@gmail.com'
        ]);

        $user = DB::table('users')->where('email', 'test@gmail.com')->first();
        $tenant = DB::table('tenants')->where('name', 'Test Tenant')->first();
        $this->assertDatabaseHas('tenant_users', [
            'user_id' => $user->id,
            'tenant_id' => $tenant->id
        ]);

    }
}
