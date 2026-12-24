<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Admin LearnLoop',
                'nim' => '00000001',
                'email' => 'admin@learnloop.test',
                'semester' => 5,
                'age' => 21,
                'role' => 'admin',
                'is_verified_mentor' => true,
            ],
            [
                'name' => 'User Mahasiswa',
                'nim' => '25210094',
                'email' => 'user@learnloop.test',
                'semester' => 3,
                'age' => 19,
                'role' => 'student',
                'is_verified_mentor' => false,
            ],
            [
                'name' => 'Mentor LearnLoop',
                'nim' => '23210001',
                'email' => 'mentor@learnloop.test',
                'semester' => 7,
                'age' => 22,
                'role' => 'mentor',
                'is_verified_mentor' => true,
            ],
            [
                'name' => 'Samsol',
                'nim' => '25210095',
                'email' => 'samsol@learnloop.test',
                'semester' => 3,
                'age' => 19,
                'role' => 'student',
                'is_verified_mentor' => false,
            ],
            [
                'name' => 'Admin Mentor',
                'nim' => '23210002',
                'email' => 'admin@gmail.com',
                'semester' => 7,
                'age' => 22,
                'role' => 'mentor',
                'is_verified_mentor' => true,
            ],
        ];
        foreach ($accounts as $acc) {
            User::updateOrCreate(
                ['email' => $acc['email']],
                [
                    'name' => $acc['name'],
                    'nim' => $acc['nim'],
                    'semester' => $acc['semester'],
                    'age' => $acc['age'],
                    'password' => Hash::make('password123'),
                    'role' => $acc['role'],
                    'is_verified_mentor' => $acc['is_verified_mentor'],
                ]
            );
        }
    }
}