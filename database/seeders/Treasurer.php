<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class Treasurer extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'username' => 'Treasurer',
            'email' => 'treasurer.caac@yopmail.com',
            'role_id' => 7,
            'account_status' => 'active'
        ]);
    }
}