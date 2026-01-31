<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BaseModelFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     * Override in child factories when needed.
     *
     * @var string|null
     */
    protected $model = \App\Models\BaseModel::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            // BaseModel doesn't define specific attributes by default.
            // Child factories should merge/override these values.
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
