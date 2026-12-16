<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_can_open_admin_pages(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        foreach ([
            '/admin/dashboard',
            '/admin/airports',
            '/admin/airlines',
            '/admin/flights',
            '/admin/airports/create',
            '/admin/flights/create',
        ] as $uri) {
            $this->actingAs($admin)->get($uri)->assertOk();
        }
    }

    public function test_customer_cannot_open_admin_pages(): void
    {
        $customer = User::where('role', 'customer')->firstOrFail();

        $this->actingAs($customer)->get('/admin/dashboard')->assertForbidden();
    }
}
