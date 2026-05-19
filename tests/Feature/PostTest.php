<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PostTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_posts()
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        Post::factory()->count(3)->create();

        $response = $this->getJson('/api/posts');

        $response->assertOk();
    }

    public function test_show_post()
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $post = Post::factory()->create();

        $response = $this->getJson("/api/posts/{$post->id}");

        $response
            ->assertOk()
            ->assertJsonFragment([
                'title' => $post->title,
            ]);
    }

    public function test_create_post()
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $category = Category::factory()->create();

        $response = $this->postJson('/api/posts', [
            'category_id' => $category->id,
            'title' => 'Laravel API',
            'content' => 'Learn Laravel API',
        ]);

        $response
            ->assertCreated()
            ->assertJsonFragment([
                'title' => 'Laravel API',
            ]);

        $this->assertDatabaseHas('posts', [
            'title' => 'Laravel API',
        ]);
    }

    public function test_create_post_validation()
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/posts', []);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'category_id',
                'title',
                'content',
            ]);
    }

    public function test_update_post()
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $post = Post::factory()->create();

        $response = $this->putJson(
            "/api/posts/{$post->id}",
            [
                'category_id' => $post->category_id,
                'title' => 'Updated Post',
                'content' => 'Updated Content',
            ]
        );

        $response->assertOk();

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Updated Post',
        ]);
    }

    public function test_delete_post()
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $post = Post::factory()->create();

        $response = $this->deleteJson(
            "/api/posts/{$post->id}"
        );

        $response->assertOk();

        $this->assertDatabaseMissing('posts', [
            'id' => $post->id,
        ]);
    }

    public function test_unauthorized_create_post()
    {
        $category = Category::factory()->create();

        $response = $this->postJson('/api/posts', [
            'category_id' => $category->id,
            'title' => 'Laravel',
            'content' => 'Content',
        ]);

        $response->assertUnauthorized();
    }

    public function test_search_posts()
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);
        
        Post::factory()->create([
            'title' => 'Laravel Tutorial',
        ]);

        Post::factory()->create([
            'title' => 'Vue Tutorial',
        ]);

        $response = $this->getJson('/api/posts?search=Laravel');

        $response
            ->assertOk()
            ->assertJsonFragment([
                'title' => 'Laravel Tutorial',
            ])
            ->assertJsonMissing([
                'title' => 'Vue Tutorial',
            ]);
    }
}
