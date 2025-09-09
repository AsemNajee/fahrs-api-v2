<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Space;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Roles and Permissions
        $viewAllUsers = Permission::create([
            'name' => 'view-users-list'
        ]);
        $deleteUser = Permission::create([
            'name' => 'delete-user'
        ]);
        $admin = Role::create([
            'name' => 'admin'
        ]);
        $admin->givePermissionTo([
            $viewAllUsers,
            $deleteUser
        ]);

        $user = User::factory()->create([
            'name' => 'Admin',
            'slug' => 'admin',
        ]);

        $user->assignRole($admin);
        $user->assignRole(Role::create(['name' => 'empty-role']));

        // Users
        $users = User::factory()->count(10)->create();

        $user = User::factory()->create([
            'slug' => 'asem',
            'password' => 'asem',
            'name' => 'Asem Najee'
        ]);

        // Spaces
        $spaces = Space::factory(5)->for($user, 'owner')->create();

        // posts
        // Post::factory(5)->for($users->random(), 'poster')->create();

        User::factory(5)
            ->has(
                Space::factory()
                    ->has(
                        Post::factory(5)
                            ->sequence(['posterId' => $users->pluck('id')->random()])
                    ),
            )->create();
    }
}
