<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::insert([
            ['name' => 'Thời sự', 'slug' => 'thoi-su', 'parent_id' => null],
            ['name' => 'Chính trị', 'slug' => 'chinh-tri', 'parent_id' => 1],
            ['name' => 'Kỷ nguyên mới', 'slug' => 'ky-nguyen-moi', 'parent_id' => 1],
            ['name' => 'Dân sinh', 'slug' => 'dan-sinh', 'parent_id' => 1],
            ['name' => 'Việc làm', 'slug' => 'viec-lam', 'parent_id' => 1],

            ['name' => 'Thế giới', 'slug' => 'the-gioi', 'parent_id' => null],
            ['name' => 'Kinh doanh', 'slug' => 'kinh-doanh', 'parent_id' => null],

            ['name' => 'Sức khỏe', 'slug' => 'suc-khoe', 'parent_id' => null],
            ['name' => 'Tin tức', 'slug' => 'tin-tuc-suc-khoe', 'parent_id' => 8],
            ['name' => 'Các bệnh', 'slug' => 'cac-benh', 'parent_id' => 8],
            ['name' => 'Sống khỏe', 'slug' => 'song-khoe', 'parent_id' => 8],

            ['name' => 'Thể thao', 'slug' => 'the-thao', 'parent_id' => null],
            ['name' => 'Bóng đá', 'slug' => 'bong-da', 'parent_id' => 12],
            ['name' => 'Tenis', 'slug' => 'tenis', 'parent_id' => 12],
            ['name' => 'Các môn khác', 'slug' => 'cac-mon-khac', 'parent_id' => 12],

            ['name' => 'Giải trí', 'slug' => 'giai-tri', 'parent_id' => null],
            ['name' => 'Pháp luật', 'slug' => 'phap-luat', 'parent_id' => null],

            ['name' => 'Du lịch', 'slug' => 'du-lich', 'parent_id' => null],
            ['name' => 'Điểm đến', 'slug' => 'diem-den', 'parent_id' => 18],
            ['name' => 'Ẩm thực', 'slug' => 'am-thuc', 'parent_id' => 18],
            ['name' => 'Cẩm nang', 'slug' => 'cam-nang', 'parent_id' => 18],

            ['name' => 'Giáo dục', 'slug' => 'giao-duc', 'parent_id' => null],
            ['name' => 'Tin tức', 'slug' => 'tin-tuc-giao-duc', 'parent_id' => 22],
            ['name' => 'Tuyển sinh', 'slug' => 'tuyen-sinh', 'parent_id' => 22],
            ['name' => 'Du học', 'slug' => 'du-hoc', 'parent_id' => 22],
        ]);
    }
}
