<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_posts(): void
    {
        $response = $this->get(route('posts.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_posts_with_their_authors(): void
    {
        $author = User::factory()->create(['name' => 'Post Author']);
        Post::factory()->for($author)->create(['description' => 'My first post']);

        $response = $this->actingAs($author)->get(route('posts.index'));

        $response
            ->assertOk()
            ->assertViewHas('posts')
            ->assertSee('My first post')
            ->assertSee('Post Author');
    }

    public function test_authenticated_user_can_view_a_post(): void
    {
        $author = User::factory()->create(['name' => 'Post Author']);
        $post = Post::factory()->for($author)->create(['description' => 'My first post']);

        $response = $this->actingAs($author)->get(route('posts.show', $post));

        $response
            ->assertOk()
            ->assertSee('My first post')
            ->assertSee('Post Author');
    }

    public function test_authenticated_user_can_create_a_post(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('posts.store'), [
            'description' => 'My new post',
        ]);

        $post = $user->posts()->first();
        $response->assertRedirect(route('posts.show', $post));
        $this->assertModelExists($post);
        $this->assertSame('My new post', $post->description);
    }

    public function test_user_cannot_create_a_post_without_a_description(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('posts.store'), []);

        $response->assertSessionHasErrors('description');
        $this->assertSame(0, Post::count());
    }

    public function test_owner_can_update_their_post(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->for($user)->create(['description' => 'Original post']);

        $response = $this->actingAs($user)->patch(route('posts.update', $post), [
            'description' => 'Updated post',
        ]);

        $response->assertRedirect(route('posts.show', $post));
        $this->assertSame('Updated post', $post->refresh()->description);
    }

    public function test_owner_can_delete_their_post(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->for($user)->create();

        $response = $this->actingAs($user)->delete(route('posts.destroy', $post));

        $response->assertRedirect(route('posts.index'));
        $this->assertNull($post->fresh());
    }

    public function test_non_owner_cannot_view_the_edit_form_for_another_users_post(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $post = Post::factory()->for($owner)->create();

        $response = $this->actingAs($otherUser)->get(route('posts.edit', $post));

        $response->assertForbidden();
    }

    public function test_non_owner_cannot_delete_another_users_post(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $post = Post::factory()->for($owner)->create();

        $response = $this->actingAs($otherUser)->delete(route('posts.destroy', $post));

        $response->assertForbidden();
        $this->assertNotNull($post->fresh());
    }
}
