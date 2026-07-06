<?php

namespace Database\Factories;

use App\Models\Criteria;
use App\Models\LinguisticScale;
use Illuminate\Database\Eloquent\Factories\Factory;

class CriteriaFactory extends Factory
{
    protected $model = Criteria::class;

    public function definition(): array
    {
        $scale = LinguisticScale::query()->inRandomOrder()->first();
        $lower = $scale ? (float) $scale->lower_bound : $this->faker->randomFloat(2, 0, 1);
        $middle = $scale ? (float) $scale->middle_point : $lower;
        $upper = $scale ? (float) $scale->upper_bound : $lower;

        return [
            'name' => $this->faker->unique()->word(),
            'code' => $this->faker->unique()->bothify('???'),
            'type' => $this->faker->randomElement(['benefit', 'cost']),
            'weight_linguistic_scale_id' => $scale?->id,
            'weight_lower_bound' => $lower,
            'weight_middle_point' => $middle,
            'weight_upper_bound' => $upper,
            'weight' => ($lower + $middle + $upper) / 3,
        ];
    }
}
