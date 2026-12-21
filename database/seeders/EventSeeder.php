<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        Event::upsert([
            [
                'slug' => 'dem-nhac-ben-song',
                'name' => 'Đêm nhạc bên sông',
                'category' => 'Âm nhạc',
                'starts_at' => '2027-01-16 12:30:00',
                'location' => 'Bến Bạch Đằng, TP. Hồ Chí Minh',
                'price' => 290000,
                'description' => 'Một đêm nhạc ngoài trời với các ban nhạc indie và những bản acoustic bên sông Sài Gòn.',
            ],
            [
                'slug' => 'xuong-in-thu-cong',
                'name' => 'Xưởng in thủ công',
                'category' => 'Workshop',
                'starts_at' => '2027-01-23 02:00:00',
                'location' => 'Quận Hoàn Kiếm, Hà Nội',
                'price' => 180000,
                'description' => 'Làm quen với kỹ thuật in khắc cao su và tự tay in một bộ bưu thiếp mang về.',
            ],
            [
                'slug' => 'chay-cung-bien',
                'name' => 'Chạy cùng biển',
                'category' => 'Thể thao',
                'starts_at' => '2027-02-06 23:00:00',
                'location' => 'Bãi biển Mỹ Khê, Đà Nẵng',
                'price' => 0,
                'description' => 'Buổi chạy cộng đồng cự ly 5 km dọc bờ biển, phù hợp với người mới bắt đầu.',
            ],
        ], ['slug'], ['name', 'category', 'starts_at', 'location', 'price', 'description']);
    }
}
