<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Database\Seeders\PostSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostTest extends TestCase
{
    use RefreshDatabase;

    public function test_post_factory_creates_a_post_with_a_user_and_description(): void
    {
        $post = Post::factory()->create();

        $this->assertModelExists($post);
        $this->assertNotSame('', $post->description);
        $this->assertSame($post->user_id, $post->user->id);
    }

    public function test_user_has_many_posts(): void
    {
        $user = User::factory()
            ->has(Post::factory()->count(2))
            ->create();

        $this->assertCount(2, $user->posts);
    }

    public function test_post_seeder_creates_three_users_each_with_one_post(): void
    {
        $this->seed(PostSeeder::class);

        $this->assertSame(3, User::count());
        $this->assertSame(3, Post::count());
        $this->assertTrue(
            User::withCount('posts')->get()->every(fn (User $user) => (int) $user->posts_count === 1)
        );
    }
}
