<?php

namespace Database\Seeders;

use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TinTucSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $catTech = Category::where('slug', 'cong-nghe')->first()?->id ?? 1;
        $catWorld = Category::where('slug', 'the-gioi')->first()?->id ?? 2;
        $catSports = Category::where('slug', 'the-thao')->first()?->id ?? 3;

        DB::table('tin_tucs')->truncate();

        DB::table('tin_tucs')->insert([
            [
                'category_id' => $catTech,
                'tieude' => 'Laravel 11 chính thức ra mắt',
                'tomtat' => 'Phiên bản mới với nhiều cải tiến về hiệu năng và bảo mật.',
                'noidung' => "Laravel 11 mang đến nhiều tính năng hiện đại, hỗ trợ developer tốt hơn...\n\nHệ thống đã tối giản hóa cấu trúc thư mục, loại bỏ các file cấu hình dư thừa và nâng cao tốc độ phản hồi của toàn bộ Framework.",
                'hinhanh' => '1.jpg',
                'ngaydang' => Carbon::now()->subDays(5),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => $catTech,
                'tieude' => 'PHP 8.3 được cộng đồng đón nhận tích cực',
                'tomtat' => 'Ngôn ngữ PHP tiếp tục phát triển mạnh mẽ với nhiều tính năng mới.',
                'noidung' => "Cộng đồng mã nguồn mở đánh giá cao tốc độ và khả năng tối ưu bộ nhớ của PHP 8.3.\n\nCác tính năng nổi bật bao gồm Override Attribute, Readonly Class Modification và cải tiến hiệu năng JIT compiler.",
                'hinhanh' => '2.jpg',
                'ngaydang' => Carbon::now()->subDays(4),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => $catTech,
                'tieude' => 'MySQL tung ra bản cập nhật 9.0',
                'tomtat' => 'Bản nâng cấp tăng cường khả năng xử lý dữ liệu lớn và tối ưu query.',
                'noidung' => "Phiên bản mới của MySQL tập trung vào performance tuning, tự động tối ưu các câu lệnh SQL phức tạp và hỗ trợ Vector Search cho trí tuệ nhân tạo AI.",
                'hinhanh' => '3.jpg',
                'ngaydang' => Carbon::now()->subDays(3),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => $catTech,
                'tieude' => 'VS Code trở thành IDE phổ biến nhất năm 2025',
                'tomtat' => 'Báo cáo từ StackOverflow cho thấy VS Code vẫn dẫn đầu thị phần lập trình viên.',
                'noidung' => "Với hệ sinh thái mở rộng mạnh mẽ, tích hợp AI Assistant chuyên sâu, VS Code tiếp tục chiếm lĩnh cộng đồng lập trình viên trên toàn thế giới.",
                'hinhanh' => '4.jpg',
                'ngaydang' => Carbon::now()->subDays(2),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => $catTech,
                'tieude' => 'GitHub ra mắt tính năng AI Commit Summarizer',
                'tomtat' => 'Công cụ giúp tự động sinh mô tả commit bằng AI Copilot.',
                'noidung' => "GitHub tiếp tục mở rộng tính năng Copilot nhằm tăng hiệu suất làm việc của lập trình viên, giúp tự động tóm tắt mã nguồn và gợi ý tự động kiểm thử phần mềm.",
                'hinhanh' => '5.jpg',
                'ngaydang' => Carbon::now()->subDays(1),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => $catWorld,
                'tieude' => 'Hội nghị Công nghệ Toàn cầu 2026 khai mạc',
                'tomtat' => 'Các tập đoàn công nghệ hàng đầu thế giới thảo luận về tương lai của AI.',
                'noidung' => "Sự kiện thu hút hơn 10.000 chuyên gia công nghệ đến tham dự, chia sẻ các công trình nghiên cứu nổi bật về mô hình trí tuệ nhân tạo đa phương thức.",
                'hinhanh' => '1.jpg',
                'ngaydang' => Carbon::now()->subHours(12),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => $catSports,
                'tieude' => 'Ứng dụng công nghệ VAR thế hệ mới trong bóng đá',
                'tomtat' => 'Công nghệ xác định việt vị tự động giúp các trận đấu công bằng hơn.',
                'noidung' => "Liên đoàn bóng đá công bố hệ thống camera cảm biến 3D mới giúp trọng tài đưa ra quyết định việt vị trong vòng chưa đầy 5 giây.",
                'hinhanh' => '2.jpg',
                'ngaydang' => Carbon::now()->subHours(6),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => $catTech,
                'tieude' => 'Xu hướng Kiến trúc Microservices trong năm 2026',
                'tomtat' => 'Tối ưu hóa khả năng mở rộng hệ thống phần mềm quy mô lớn.',
                'noidung' => "Cách phân rã monolithic sang microservices hiệu quả với Docker, Kubernetes và gRPC mang lại độ ổn định cao cho dịch vụ đám mây.",
                'hinhanh' => '3.jpg',
                'ngaydang' => Carbon::now()->subHours(3),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => $catTech,
                'tieude' => 'An toàn thông tin trong thời đại Điện toán Đám mây',
                'tomtat' => 'Giải pháp phòng chống tấn công mạng Zero Trust Architecture.',
                'noidung' => "Các nguyên tắc bảo mật Zero Trust giúp doanh nghiệp bảo vệ dữ liệu nhạy cảm trước các cuộc tấn công đánh cắp dữ liệu ngày càng phức tạp.",
                'hinhanh' => '4.jpg',
                'ngaydang' => Carbon::now()->subHours(1),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => $catWorld,
                'tieude' => 'Đột phá mới trong Điện toán Lượng tử',
                'tomtat' => 'Chip lượng tử mới đạt tốc độ xử lý gấp 1 triệu lần siêu máy tính.',
                'noidung' => "Các nhà khoa học vừa thử nghiệm thành công bộ vi xử lý lượng tử mới mở ra kỷ nguyên mới cho y học và tính toán khoa học.",
                'hinhanh' => '5.jpg',
                'ngaydang' => Carbon::now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
