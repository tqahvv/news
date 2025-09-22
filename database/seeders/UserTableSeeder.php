<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Hoàng Văn Lập',
            'email' => 'laphoang@gmail.com',
            'password' => bcrypt('123456'),
            'status' => 'active',
            'phone_number' => '0987651234',
            'avatar' => '',
            'address' => 'Tân Hương,Tân Kỳ, Nghệ An',
            'role_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        User::create([
            'name' => 'Nguyễn Vĩnh Bảo',
            'email' => 'nguyenvinhbao@gmail.com',
            'password' => bcrypt('123456'),
            'status' => 'active',
            'phone_number' => '0987654123',
            'avatar' => '',
            'address' => 'Phú Sơn,Tân Kỳ, Nghệ An',
            'role_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        User::create([
            'name' => 'Trần Thị Quỳnh Trang',
            'email' => 'trangquynh@gmail.com',
            'password' => bcrypt('123456'),
            'status' => 'active',
            'phone_number' => '0987654312',
            'avatar' => '',
            'address' => 'Phú Sơn,Tân Kỳ, Nghệ An',
            'role_id' => 3,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        User::create([
            'name' => 'Nguyễn Văn Hiệp',
            'email' => 'vanhiep@gmail.com',
            'password' => bcrypt('123456'),
            'status' => 'active',
            'phone_number' => '0987123456',
            'avatar' => '',
            'address' => 'Nghĩa Hành,Tân Kỳ, Nghệ An',
            'role_id' => 3,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        User::create([
            'name' => 'Nguyễn Anh Đức',
            'email' => 'anhducnguyen@gmail.com',
            'password' => bcrypt('123456'),
            'status' => 'active',
            'phone_number' => '0987612345',
            'avatar' => '',
            'address' => 'Tân Hương,Tân Kỳ, Nghệ An',
            'role_id' => 3,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        User::create([
            'name' => 'Thái Quỳnh Anh',
            'email' => 'quynhanh@gmail.com',
            'password' => bcrypt('123456'),
            'status' => 'active',
            'phone_number' => '0981234567',
            'avatar' => '',
            'address' => 'Thị trấn Tân Kỳ,Tân Kỳ, Nghệ An',
            'role_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
