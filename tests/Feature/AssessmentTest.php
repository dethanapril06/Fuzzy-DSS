<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Assessment;
use App\Models\Alternative;
use App\Models\Criteria;
use App\Models\LinguisticScale;

class AssessmentTest extends TestCase
{
    public function test_can_get_all_assessments(): void
    {
        $assessments = Assessment::factory()->count(3)->create();

        $response = $this->getJson('/assessments');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    '*' => ['id', 'alternative_id', 'criteria_id', 'linguistic_scale_id', 'alternative', 'criteria', 'linguisticScale']
                ]
            ]);
    }

    public function test_can_create_assessment(): void
    {
        $alternative = Alternative::factory()->create();
        $criteria = Criteria::factory()->create();
        $scale = LinguisticScale::factory()->create();

        $data = [
            'alternative_id' => $alternative->id,
            'criteria_id' => $criteria->id,
            'linguistic_scale_id' => $scale->id,
            'note' => 'Penilaian berdasarkan pengamatan lapangan',
        ];

        $response = $this->postJson('/assessments', $data);

        $response->assertStatus(201)
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('assessments', [
            'alternative_id' => $alternative->id,
            'criteria_id' => $criteria->id,
        ]);
    }

    public function test_can_update_assessment(): void
    {
        $assessment = Assessment::factory()->create();
        $newScale = LinguisticScale::factory()->create();

        $data = [
            'alternative_id' => $assessment->alternative_id,
            'criteria_id' => $assessment->criteria_id,
            'linguistic_scale_id' => $newScale->id,
            'note' => 'Updated note',
        ];

        $response = $this->putJson("/assessments/{$assessment->id}", $data);

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('assessments', [
            'id' => $assessment->id,
            'linguistic_scale_id' => $newScale->id,
        ]);
    }

    public function test_can_delete_assessment(): void
    {
        $assessment = Assessment::factory()->create();

        $response = $this->deleteJson("/assessments/{$assessment->id}");

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('assessments', ['id' => $assessment->id]);
    }

    public function test_validates_foreign_keys(): void
    {
        $response = $this->postJson('/assessments', [
            'alternative_id' => 999,
            'criteria_id' => 999,
            'linguistic_scale_id' => 999,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['alternative_id', 'criteria_id', 'linguistic_scale_id']);
    }

    public function test_unique_constraint_alternative_criteria(): void
    {
        $assessment = Assessment::factory()->create();

        $response = $this->postJson('/assessments', [
            'alternative_id' => $assessment->alternative_id,
            'criteria_id' => $assessment->criteria_id,
            'linguistic_scale_id' => LinguisticScale::factory()->create()->id,
        ]);

        $response->assertStatus(422);
    }

    public function test_can_get_form_data_for_create(): void
    {
        Alternative::factory()->count(2)->create();
        Criteria::factory()->count(2)->create();
        LinguisticScale::factory()->count(5)->create();

        $response = $this->getJson('/assessments/create');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'alternatives' => [
                    '*' => ['id', 'name', 'code']
                ],
                'criteria' => [
                    '*' => ['id', 'name', 'code']
                ],
                'scales' => [
                    '*' => ['id', 'name', 'code']
                ]
            ]);
    }
}
