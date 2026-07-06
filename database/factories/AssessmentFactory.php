<?php

namespace Database\Factories;

use App\Models\Assessment;
use App\Models\Alternative;
use App\Models\Criteria;
use App\Models\LinguisticScale;
use Illuminate\Database\Eloquent\Factories\Factory;

class AssessmentFactory extends Factory
{
    protected $model = Assessment::class;

    public function definition(): array
    {
        return [
            'alternative_id' => Alternative::factory(),
            'criteria_id' => Criteria::factory(),
            'linguistic_scale_id' => LinguisticScale::factory(),
            'note' => $this->faker->sentence(),
        ];
    }
}
