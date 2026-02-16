<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_redirects_guest(): void
    {
        $response = $this->get('/dashboard');

        $response->assertStatus(302); // Redirect to login? Or just redirects
        // Since I'm using manual auth middleware 'auth', it defaults to redirecting to 'login' route if not authenticated.
        // But did I name the login route 'login'? Yes in web.php: Route::get('/login', ...)->name('login');
        $response->assertRedirect('/login');
    }

    public function test_admin_can_login(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_dashboard_loads(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Dashboard');
    }
}
