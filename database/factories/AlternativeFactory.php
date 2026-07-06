<?php

namespace Database\Factories;

use App\Models\Alternative;
use Illuminate\Database\Eloquent\Factories\Factory;

class AlternativeFactory extends Factory
{
    protected $model = Alternative::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->city(),
            'code' => $this->faker->unique()->bothify('??'),
            'description' => $this->faker->sentence(),
            'order' => $this->faker->numberBetween(1, 10),
            'is_active' => true,
        ];
    }
}
