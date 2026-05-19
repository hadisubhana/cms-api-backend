<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_categories()
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        Category::factory()->count(3)->create();

        $response = $this->getJson('/api/categories');

        $response->assertOk();
    }

    public function test_create_category()
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/categories', [
            'name' => 'Technology',
        ]);

        $response
            ->assertCreated()
            ->assertJsonFragment([
                'name' => 'Technology',
            ]);

        $this->assertDatabaseHas('categories', [
            'name' => 'Technology',
        ]);
    }

    public function test_validate_create_category()
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/categories', [
            'name' => '',
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors('name');
    }

    public function test_update_category()
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $category = Category::factory()->create();

        $response = $this->putJson(
            "/api/categories/{$category->id}",
            [
                'name' => 'Programming',
            ]
        );

        $response->assertOk();

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Programming',
        ]);
    }

    public function test_delete_category()
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $category = Category::factory()->create();

        $response = $this->deleteJson(
            "/api/categories/{$category->id}"
        );

        $response->assertOk();

        $this->assertDatabaseMissing('categories', [
            'id' => $category->id,
        ]);
    }

    public function test_unauthorized_create_category()
    {
        $response = $this->postJson('/api/categories', [
            'name' => 'Technology',
        ]);

        $response->assertUnauthorized();
    }

}
