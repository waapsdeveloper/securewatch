<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrototypeAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_superadmin_can_sign_in_and_open_the_console(): void
    {
        $this->seed();

        $this->get('/')->assertOk()->assertSee('SecureWatch');
        $this->get('/login')->assertOk()->assertSee('companyadmin@email.com');
        $this->get('/')->assertOk()->assertSee('companyadmin@email.com')->assertDontSee('Access roles');

        $this->post('/login', [
            'email' => 'superadmin@email.com',
            'password' => 'admin123$',
        ])->assertRedirect(route('dashboard'));

        $this->get('/dashboard')->assertOk()->assertSee('Real-Time Guard Tracking');
        $this->get('/users')->assertOk()->assertSee('superadmin@email.com');
        $this->get('/personnel')->assertOk()->assertSee('Liam Reed');
        $this->get('/sites')->assertOk()->assertSee('City Center Complex');
        $this->get('/assets')->assertOk()->assertSee('P226-01');
    }

    public function test_superadmin_can_create_a_company_admin(): void
    {
        $this->seed();

        $this->post('/login', [
            'email' => 'superadmin@email.com',
            'password' => 'admin123$',
        ]);

        $role = Role::query()->where('slug', 'company_admin')->firstOrFail();

        $this->post('/users', [
            'name' => 'Company Desk',
            'email' => 'company@email.com',
            'password' => 'password123',
            'role_id' => $role->id,
        ])->assertRedirect(route('users.index'));

        $created = User::query()->where('email', 'company@email.com')->first();
        $this->assertNotNull($created);
        $this->assertSame('company_admin', $created->role->slug);

        $this->post('/logout');

        $this->post('/login', [
            'email' => 'company@email.com',
            'password' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $this->get('/users')->assertForbidden();
        $this->get('/dashboard')->assertOk();
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }
}
