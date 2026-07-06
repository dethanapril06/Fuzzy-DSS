<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\LinguisticScale;

class LinguisticScaleTest extends TestCase
{
    public function test_can_get_all_linguistic_scales(): void
    {
        LinguisticScale::factory()->count(3)->create();

        $response = $this->getJson('/linguistic-scales');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    '*' => ['id', 'name', 'code', 'lower_bound', 'middle_point', 'upper_bound']
                ]
            ]);
    }

    public function test_can_create_linguistic_scale(): void
    {
        $data = [
            'name' => 'Test Scale',
            'code' => 'TS',
            'lower_bound' => 0,
            'middle_point' => 0.5,
            'upper_bound' => 1,
        ];

        $response = $this->postJson('/linguistic-scales', $data);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.name', 'Test Scale');

        $this->assertDatabaseHas('linguistic_scales', $data);
    }

    public function test_can_update_linguistic_scale(): void
    {
        $scale = LinguisticScale::factory()->create();
        
        $data = [
            'name' => 'Updated Scale',
            'code' => 'US',
            'lower_bound' => 0.1,
            'middle_point' => 0.5,
            'upper_bound' => 0.9,
        ];

        $response = $this->putJson("/linguistic-scales/{$scale->id}", $data);

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('linguistic_scales', ['id' => $scale->id, 'name' => 'Updated Scale']);
    }

    public function test_can_delete_linguistic_scale(): void
    {
        $scale = LinguisticScale::factory()->create();

        $response = $this->deleteJson("/linguistic-scales/{$scale->id}");

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('linguistic_scales', ['id' => $scale->id]);
    }

    public function test_validates_required_fields_on_create(): void
    {
        $response = $this->postJson('/linguistic-scales', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'code', 'lower_bound', 'middle_point', 'upper_bound']);
    }

    public function test_validates_unique_name(): void
    {
        LinguisticScale::factory()->create(['name' => 'Duplicate Name']);

        $response = $this->postJson('/linguistic-scales', [
            'name' => 'Duplicate Name',
            'code' => 'DN',
            'lower_bound' => 0,
            'middle_point' => 0.5,
            'upper_bound' => 1,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('name');
    }
}
