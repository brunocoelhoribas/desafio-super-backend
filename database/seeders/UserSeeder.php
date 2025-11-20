<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userA = User::create([
            'name' => 'Bruno SubadqA',
            'email' => 'a@teste.com',
            'password' => Hash::make('password'),
            'document' => '11111111111',
            'gateway_provider' => 'subadqa',
        ]);

        $userB = User::create([
            'name' => 'Bruno SubadqB',
            'email' => 'b@teste.com',
            'password' => Hash::make('password'),
            'document' => '22222222222',
            'gateway_provider' => 'subadqb',
        ]);


        $tokenA = $userA->createToken('test-token')->plainTextToken;
        $tokenB = $userB->createToken('test-token')->plainTextToken;

        $this->command->info("Token User A (SubadqA): $tokenA");
        $this->command->info("Token User B (SubadqB): $tokenB");
    }
}
