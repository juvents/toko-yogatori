<?php
// =============================================
// database/seeders/AdminSeeder.php
// =============================================

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name'     => 'Admin Yoga Tori',
                'email'    => 'yogatori@gmail.com',
                'username' => 'admin',
                'password' => Hash::make('admin123'),
            ]
        );

        $this->command->info('✅ Admin seeder berhasil: yogatori@gmail.com / admin123');
    }
}