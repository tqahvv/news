<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolePermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('name', 'admin')->first();
        $editorRole = Role::where('name', 'editor')->first();
        $authorRole = Role::where('name', 'author')->first();

        $permissions = Permission::all();

        $adminRole->permissions()->sync($permissions);
        $editorPermission = $permissions->whereIn('name', ['edit_post', 'delete_post', 'publish_post']);
        $editorRole->permissions()->sync($editorPermission);

        $authorPermission = $permissions->whereIn('name', ['create_post']);
        $authorRole->permissions()->sync($authorPermission);
    }
}
