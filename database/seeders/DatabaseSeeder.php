<?php

namespace Database\Seeders;

use App\Models\DanhMuc;
use App\Models\TinTuc;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin Account (BT01 & BT08)
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        // Create Editor Account (for BT08 testing 403)
        User::updateOrCreate(
            ['email' => 'editor@example.com'],
            [
                'name' => 'Editor User',
                'password' => Hash::make('editor123'),
                'role' => 'editor',
            ]
        );

        // 2. Create 15 Categories to test pagination (paginate 10)
        $categoriesData = [
            'Công nghệ',
            'Thể thao',
            'Thời sự',
            'Kinh doanh',
            'Giải trí',
            'Giáo dục',
            'Sức khỏe',
            'Du lịch',
            'Pháp luật',
            'Xe & Công nghệ',
            'Khoa học',
            'Ẩm thực',
            'Đời sống',
            'Văn hóa',
            'Bất động sản',
        ];

        $categoryModels = [];
        foreach ($categoriesData as $catName) {
            $categoryModels[] = DanhMuc::firstOrCreate(
                ['ten' => $catName],
                ['slug' => Str::slug($catName)]
            );
        }

        // 3. Create 25 News posts to test pagination and filters
        $sampleTitles = [
            'Laravel 11 chính thức ra mắt với nhiều cải tiến vượt trội',
            'Tổ chức chương trình Ngày hội việc làm HUIT Talent Day 2026',
            'Thị trường bất động sản sôi động trở lại trong quý III',
            'Giá vàng hôm nay tiếp tục biến động mạnh trên thị trường',
            'Đội tuyển bóng đá Việt Nam chuẩn bị cho giải đấu châu Á',
            'Công nghệ AI thay đổi cách vận hành của các doanh nghiệp',
            'Xu hướng du lịch xanh lên ngôi trong mùa hè năm nay',
            'Những lưu ý quan trọng để bảo vệ sức khỏe mùa nắng nóng',
            'Bí quyết khởi nghiệp thành công cho sinh viên ngành CNTT',
            'Đánh giá xe ô tô điện mới ra mắt với phạm vi di chuyển 500km',
            'Khám phá ẩm thực vùng cao qua những món ăn truyền thống',
            'Nâng cao chất lượng giáo dục đại học gắn liền với thực tiễn',
            'Phát hiện loài sinh vật biển mới tại vùng biển sâu',
            'Kỹ năng quản lý tài chính cá nhân hiệu quả cho người trẻ',
            'Những bộ phim chiếu rạp hấp dẫn nhất tháng này',
            'Chuyển đổi số trong ngành y tế giúp rút ngắn thời gian khám chữa bệnh',
            'Giải chạy việt dã thu hút hơn 5000 vận động viên tham gia',
            'Dự án đường cao tốc hoàn thành đúng tiến độ đề ra',
            'Mẹo sử dụng máy tính giúp tăng tuổi thọ linh kiện',
            'Hội thảo bảo mật thông tin trong kỷ nguyên internet',
            'Bài viết bản nháp 1 chưa xuất bản',
            'Bài viết bản nháp 2 đang biên tập',
            'Bài viết bản nháp 3 lưu tạm',
            'Tin tức thời sự nóng trong ngày',
            'Tổng kết hoạt động sinh viên tuần qua',
        ];

        foreach ($sampleTitles as $index => $title) {
            $cat = $categoryModels[$index % count($categoryModels)];
            $isDraft = $index >= 20; // 5 drafts, 20 published

            TinTuc::firstOrCreate(
                ['tieude' => $title],
                [
                    'slug' => Str::slug($title) . ($index > 0 ? "-{$index}" : ''),
                    'tomtat' => 'Tóm tắt nội dung chi tiết bài viết số ' . ($index + 1) . ' về chủ đề ' . $cat->ten,
                    'noidung' => 'Nội dung chi tiết bài viết số ' . ($index + 1) . '. Đây là nội dung mẫu thử nghiệm phân trang, tìm kiếm và hiển thị trên giao diện quản trị.',
                    'danhmuc_id' => $cat->id,
                    'trang_thai' => $isDraft ? 'draft' : 'published',
                    'ngaydang' => now()->subDays($index)->toDateString(),
                ]
            );
        }
    }
}
