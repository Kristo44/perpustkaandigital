<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Member;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        Member::updateOrCreate(
            ['email' => 'member@example.com'],
            [
                'name' => 'John Doe',
                'phone' => '08123456789',
                'password' => Hash::make('password'),
            ]
        );
    }
}
