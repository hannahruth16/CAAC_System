<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class TrainingCommittee extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'username' => 'Training Committee',
            'email' => 'trainingcommittee.caac@yopmail.com',
            'role_id' => 8,
            'account_status' => 'active'
        ]);
    }
}