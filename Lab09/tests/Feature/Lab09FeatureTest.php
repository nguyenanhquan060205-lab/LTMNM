<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Lab09FeatureTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test 1: Truy cập route bảo vệ khi chưa đăng nhập -> Trả 302 redirect về /login
     */
    public function test_unauthenticated_user_access_protected_route_returns_302_to_login(): void
    {
        $response = $this->get('/articles/create');

        $response->assertStatus(302);
        $response->assertRedirect('/login');
    }

    /**
     * Test 2: Đăng nhập thành công với tài khoản đúng
     */
    public function test_user_can_login_with_correct_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'testuser@example.com',
            'password' => bcrypt('password123'),
            'email_verified_at' => now(),
        ]);

        $response = $this->post('/login', [
            'email' => 'testuser@example.com',
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect('/articles');
    }

    /**
     * Test 3: Đăng nhập thất bại khi nhập sai mật khẩu
     */
    public function test_user_cannot_login_with_incorrect_password(): void
    {
        $user = User::factory()->create([
            'email' => 'testuser@example.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'testuser@example.com',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }
}
