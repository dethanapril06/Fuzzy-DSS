<?php

namespace Database\Factories;

use App\Models\LinguisticScale;
use Illuminate\Database\Eloquent\Factories\Factory;

class LinguisticScaleFactory extends Factory
{
    protected $model = LinguisticScale::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->word(),
            'code' => $this->faker->unique()->bothify('??'),
            'lower_bound' => $this->faker->randomFloat(2, 0, 0.8),
            'middle_point' => $this->faker->randomFloat(2, 0.2, 0.8),
            'upper_bound' => $this->faker->randomFloat(2, 0.5, 1),
            'description' => $this->faker->sentence(),
        ];
    }
}
