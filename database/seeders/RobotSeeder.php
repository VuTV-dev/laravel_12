<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Robot;

class RobotSeeder extends Seeder
{
    public function run(): void
    {
        // Example:
        Robot::factory()->count(20)->create();
    }
}
