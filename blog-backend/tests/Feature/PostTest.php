<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Post;
use Laravel\Sanctum\Sanctum;

class PostTest extends TestCase
{
    public function test_authenticated_user_can_create_post()
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/posts', [
            'title' => 'Test Post',
            'body' => 'Test post content',
            'tags' => ['test', 'laravel']
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['id', 'title', 'body', 'tags']);
    }

    public function test_unauthenticated_user_cannot_create_post()
    {
        $response = $this->postJson('/api/posts', [
            'title' => 'Test Post',
            'body' => 'Test post content',
            'tags' => ['test']
        ]);

        $response->assertStatus(401);
    }

    public function test_user_can_view_posts()
    {
        Post::factory()->count(5)->create();

        $response = $this->getJson('/api/posts');

        $response->assertStatus(200)
            ->assertJsonStructure(['data']);
    }

    public function test_user_can_update_own_post()
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        
        $post = Post::factory()->create(['user_id' => $user->id]);

        $response = $this->putJson("/api/posts/{$post->id}", [
            'title' => 'Updated Title',
            'body' => 'Updated content',
            'tags' => ['updated']
        ]);

        $response->assertStatus(200)
            ->assertJson(['title' => 'Updated Title']);
    }

    public function test_user_cannot_update_others_post()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        
        Sanctum::actingAs($user1);
        $post = Post::factory()->create(['user_id' => $user2->id]);

        $response = $this->putJson("/api/posts/{$post->id}", [
            'title' => 'Updated Title'
        ]);

        $response->assertStatus(403);
    }
}