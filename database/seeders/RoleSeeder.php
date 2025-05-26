<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'user']);

        // Assigning all permissions
        $adminRole = Role::where('name', 'admin')->first();
        $adminRole->syncPermissions(Permission::all());
        // Assigning user permissions
        $userRole = Role::where('name', 'user')->first();
        $userRole->syncPermissions([
            'likeVideo menu',
            'delete likeVideo',
            'setting menu',
        ]);


        //User Assign admin role
        $admin_user = User::where('email', 'admin@admin.com')->first();
        if ($admin_user) {
            $admin_user->assignRole('admin');
        } else {
            $admin_user = User::create([
                'first_name' => 'admin',
                'last_name' => 'admin',
                'email' => 'admin@admin.com',
                'password' => bcrypt('12345678'),
                'user_type' => '2',
            ]);
            $admin_user->assignRole('admin');
        }
        //User Assign user role
        $user = User::where('email', 'leel@altura.com')->first();
        if ($user) {
            $user->assignRole('user');
        } else {
            $admin_user = User::create([
                'name' => 'user',
                'username' => 'user',
                'email' => 'user@user.com',
                'password' => bcrypt('12345678'),
                'user_type' => '2',
            ]);
            $admin_user->assignRole('user');
        }
    }
}
