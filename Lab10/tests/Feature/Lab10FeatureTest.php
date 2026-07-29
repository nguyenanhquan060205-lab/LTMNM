<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\TinTuc;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Lab10FeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /**
     * Test 1: Trang chủ hiển thị danh sách tin tức
     */
    public function test_homepage_displays_news_list(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Đột phá mới trong Điện toán Lượng tử');
    }

    /**
     * Test 2: Trang chi tiết bài viết hiển thị đầy đủ thông tin
     */
    public function test_detail_page_displays_article_content(): void
    {
        $tin = TinTuc::first();

        $response = $this->get('/tin/' . $tin->id);

        $response->assertStatus(200);
        $response->assertSee($tin->tieude);
    }

    /**
     * Test 3: Lọc tin tức theo danh mục
     */
    public function test_filter_news_by_category(): void
    {
        $response = $this->get('/danhmuc/cong-nghe');

        $response->assertStatus(200);
        $response->assertSee('Công nghệ');
    }

    /**
     * Test 4: Tìm kiếm tin tức theo từ khóa
     */
    public function test_search_news_by_keyword(): void
    {
        $response = $this->get('/?q=MySQL');

        $response->assertStatus(200);
        $response->assertSee('MySQL tung ra bản cập nhật 9.0');
    }

    /**
     * Test 5: Admin có thể thêm bài viết mới
     */
    public function test_admin_can_create_new_article(): void
    {
        $cat = Category::first();

        $response = $this->post('/admin/tin-tuc', [
            'tieude' => 'Bài viết tin tức thử nghiệm Lab 10',
            'tomtat' => 'Tóm tắt bài viết thử nghiệm',
            'noidung' => 'Nội dung chi tiết bài viết thử nghiệm hệ thống.',
            'category_id' => $cat->id,
        ]);

        $response->assertRedirect('/admin/tin-tuc');
        $this->assertDatabaseHas('tin_tucs', [
            'tieude' => 'Bài viết tin tức thử nghiệm Lab 10',
        ]);
    }
}
