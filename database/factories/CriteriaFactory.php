<?php

namespace Database\Factories;

use App\Models\Criteria;
use Illuminate\Database\Eloquent\Factories\Factory;

class CriteriaFactory extends Factory
{
    protected $model = Criteria::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->word(),
            'code' => $this->faker->unique()->bothify('???'),
            'type' => $this->faker->randomElement(['benefit', 'cost']),
            'weight_linguistic_scale_id' => null,
            'weight_lower_bound' => null,
            'weight_middle_point' => null,
            'weight_upper_bound' => null,
            'weight' => $this->faker->numberBetween(1, 7),
        ];
    }
}
