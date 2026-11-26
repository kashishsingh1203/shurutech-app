<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItemApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_endpoint_returns_running(): void
    {
        $this->getJson('/api/health')
            ->assertOk()
            ->assertExactJson(['status' => 'running']);
    }

    public function test_can_create_item(): void
    {
        $response = $this->postJson('/api/items', [
            'name' => 'Sample Item',
            'description' => 'Testing DB and validation',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.name', 'Sample Item');

        $this->assertDatabaseHas('items', ['name' => 'Sample Item']);
    }

    public function test_create_item_validates_required_fields(): void
    {
        $this->postJson('/api/items', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name']);
    }

    public function test_index_returns_only_active_items(): void
    {
        Item::create(['name' => 'Active One', 'status' => 'active']);
        Item::create(['name' => 'Inactive One', 'status' => 'inactive']);

        $this->getJson('/api/items')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Active One');
    }
}