<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TenantControllerTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_it_can_list_tenants_of_current_user(): void
    {
        $user = User::factory()->create();
        $tenant = Tenant::create(['name' => 'Test Tenant']);
        $user->tenants()->attach($tenant->id);

        $this->actingAs($user, 'sanctum');

        $response = $this->get('api/list-tenants');

        $response->assertStatus(200);
    }
}
