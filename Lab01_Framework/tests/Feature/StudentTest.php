<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class StudentTest extends TestCase
{
    // --- BÀI TẬP 11: Chấm điểm tự động (Viết PHPUnit Test đơn giản) ---
    /**
     * Kiểm tra route /hello trả về HTTP status 200 và có chứa chữ "Laravel 12"
     */
    public function test_hello_route_returns_laravel_12(): void
    {
        // Gửi 1 request GET đến URL /hello
        $response = $this->get('/hello');

        // Khẳng định (Assert) mã trạng thái trả về là 200 (OK)
        $response->assertStatus(200);
        
        // Khẳng định nội dung trả về có chứa chuỗi 'Laravel 12'
        $response->assertSee('Laravel 12');
    }
}
