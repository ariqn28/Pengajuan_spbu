<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CreateUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $users = [
            [
                'name' => 'User',
                'email' => 'users@gmail.com',
                'role' => 0,
                'password' => bcrypt('user-280702'),
            ],
            [
                'name' => 'Editor',
                'email' => 'editor@cambotutorial.com',
                'role' => 1,
                'password' => bcrypt('123456'),
            ],
            [
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'role' => 2,
                'password' => bcrypt('admin-280702'),
            ],

        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
