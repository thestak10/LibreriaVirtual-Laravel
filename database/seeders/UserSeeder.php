<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'alice',
            'email' => 'alice@gmail.com',
            'password' => Hash::make('alice1234'),
            'dni' => '12345678X',
            'phone_number' => '747588631',
            'address' => 'Calle Nueva 12, Alhaurin el Grande',
            'zip_code' => '29120',
        ]);
    }
}
