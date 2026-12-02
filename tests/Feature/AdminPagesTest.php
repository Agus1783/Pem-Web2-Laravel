<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_for_admin_pages(): void
    {
        foreach (['/dashboard', '/page1', '/page2'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_authenticated_user_can_open_dashboard_page1_and_page2(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee('AdminLTE')
            ->assertSee('css/adminlte.css')
            ->assertSee('js/adminlte.js')
            ->assertSee($user->name);

        $this->actingAs($user)->get('/page1')
            ->assertOk()
            ->assertSee('Halaman Page 1');

        $this->actingAs($user)->get('/page2')
            ->assertOk()
            ->assertSee('Halaman Page 2');
    }

    public function test_login_form_logs_user_in_and_redirects_to_dashboard(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
    }
}
