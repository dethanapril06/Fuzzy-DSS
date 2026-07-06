<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Criteria;

class CriteriaTest extends TestCase
{
    public function test_can_get_all_criteria(): void
    {
        Criteria::factory()->count(3)->create();

        $response = $this->getJson('/criteria');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    '*' => ['id', 'name', 'code', 'type', 'weight', 'is_active']
                ]
            ]);
    }

    public function test_can_create_criteria(): void
    {
        $data = [
            'name' => 'Kecepatan',
            'code' => 'KEC',
            'type' => 'benefit',
            'weight' => 0.3,
            'order' => 1,
            'is_active' => true,
        ];

        $response = $this->postJson('/criteria', $data);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.name', 'Kecepatan');

        $this->assertDatabaseHas('criteria', ['name' => 'Kecepatan']);
    }

    public function test_can_update_criteria(): void
    {
        $criteria = Criteria::factory()->create();
        
        $data = [
            'name' => 'Kualitas',
            'code' => 'KUL',
            'type' => 'benefit',
            'weight' => 0.5,
            'is_active' => true,
        ];

        $response = $this->putJson("/criteria/{$criteria->id}", $data);

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('criteria', ['id' => $criteria->id, 'name' => 'Kualitas']);
    }

    public function test_can_delete_criteria(): void
    {
        $criteria = Criteria::factory()->create();

        $response = $this->deleteJson("/criteria/{$criteria->id}");

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('criteria', ['id' => $criteria->id]);
    }

    public function test_validates_type_enum(): void
    {
        $response = $this->postJson('/criteria', [
            'name' => 'Invalid Type',
            'code' => 'INV',
            'type' => 'invalid_type',
            'weight' => 0.3,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('type');
    }

    public function test_validates_weight_range(): void
    {
        $response = $this->postJson('/criteria', [
            'name' => 'Over Weight',
            'code' => 'OW',
            'type' => 'benefit',
            'weight' => 1.5,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('weight');
    }
}
