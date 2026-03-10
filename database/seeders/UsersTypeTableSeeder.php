<?php

namespace Database\Seeders;

use App\Models\UserType;
use Illuminate\Database\Seeder;

class UsersTypeTableSeeder extends Seeder
{
    public function run()
    {
        $usersType = [
            [
                'id'             => 1,
                'code'           => 1,
                'is_enabled'     => 1,
                'name'           => 'Teacher',
            ],
            [
                'id'             => 2,
                'code'           => 2,
                'is_enabled'     => 1,
                'name'           => 'Student',
            ],
            [
                'id'             => 3,
                'code'           => 3,
                'is_enabled'     => 1,
                'name'           => 'Institute',
            ],
            [
                'id'             => 4,
                'code'           => 4,
                'is_enabled'     => 1,
                'name'           => 'Native User',
            ],
        ];

        foreach($usersType as $userType) {
            UserType::create($userType);
        }
    }
}
