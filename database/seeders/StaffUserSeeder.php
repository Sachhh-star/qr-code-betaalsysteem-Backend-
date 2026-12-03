<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class StaffUserSeeder extends Seeder
{
    public function run(): void
    {
        $staff = [
            ['name' => 'Beheerder', 'email' => 'beheerder@example.com', 'role' => 'beheerder'],
            ['name' => 'Keuken', 'email' => 'keuken@example.com', 'role' => 'keuken'],
            ['name' => 'Bediening', 'email' => 'bediening@example.com', 'role' => 'bediening'],
        ];

        foreach ($staff as $member) {
            $user = User::firstOrCreate(
                ['email' => $member['email']],
                ['name' => $member['name'], 'password' => 'password'],
            );

            $user->role = $member['role'];
            $user->save();
        }
    }
}
