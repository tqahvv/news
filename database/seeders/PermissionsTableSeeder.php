<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = ['create_post', 'edit_post', 'delete_post', 'publish_post', 'manage_user', 'manage_cate'];
        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }
    }
}
