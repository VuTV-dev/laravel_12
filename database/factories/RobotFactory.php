<?php

namespace Database\Factories;

use Database\Factories\BaseModelFactory;
use App\Models\Robot;

class RobotFactory extends BaseModelFactory
{
    /**
     * @var class-string<\Illuminate\Database\Eloquent\Model>
     */
    protected $model = Robot::class;

    public function definition(): array
    {
        return [
            //
            'name' => $this->faker->word(),
            'type' => $this->faker->randomElement(['Type A', 'Type B', 'Type C']),
            'serial_number' => $this->faker->unique()->bothify('SN-####-????'),
            'status' => $this->faker->numberBetween(0, 2),
        ];
    }
}
