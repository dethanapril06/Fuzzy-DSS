<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Alternative;

class AlternativeTest extends TestCase
{
    public function test_can_get_all_alternatives(): void
    {
        Alternative::factory()->count(3)->create();

        $response = $this->getJson('/alternatives');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    '*' => ['id', 'name', 'code', 'is_active']
                ]
            ]);
    }

    public function test_can_create_alternative(): void
    {
        $data = [
            'name' => 'Desa A',
            'code' => 'DA',
            'description' => 'Desa A daerah pegunungan',
            'order' => 1,
            'is_active' => true,
        ];

        $response = $this->postJson('/alternatives', $data);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.name', 'Desa A');

        $this->assertDatabaseHas('alternatives', ['name' => 'Desa A']);
    }

    public function test_can_update_alternative(): void
    {
        $alternative = Alternative::factory()->create();
        
        $data = [
            'name' => 'Desa B Updated',
            'code' => 'DBU',
            'is_active' => false,
        ];

        $response = $this->putJson("/alternatives/{$alternative->id}", $data);

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('alternatives', ['id' => $alternative->id, 'name' => 'Desa B Updated']);
    }

    public function test_can_delete_alternative(): void
    {
        $alternative = Alternative::factory()->create();

        $response = $this->deleteJson("/alternatives/{$alternative->id}");

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('alternatives', ['id' => $alternative->id]);
    }

    public function test_validates_unique_name(): void
    {
        Alternative::factory()->create(['name' => 'Desa Existing']);

        $response = $this->postJson('/alternatives', [
            'name' => 'Desa Existing',
            'code' => 'DE',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('name');
    }

    public function test_validates_unique_code(): void
    {
        Alternative::factory()->create(['code' => 'DX']);

        $response = $this->postJson('/alternatives', [
            'name' => 'New Desa',
            'code' => 'DX',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('code');
    }
}
