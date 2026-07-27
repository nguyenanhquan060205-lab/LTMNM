<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class AuthTest extends TestCase
{
    use RefreshDatabase;
    public function test_user_can_login_with_correct_credentials(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('password123'),
        ]);
        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);
        $this->assertAuthenticated();
        $response->assertRedirect('/dashboard'); // or redirect to intended
    }
    public function test_user_cannot_access_protected_route_without_login(): void
    {
        $response = $this->get('/articles/create');
        $response->assertStatus(302);
        $response->assertRedirect('/login');
    }
}