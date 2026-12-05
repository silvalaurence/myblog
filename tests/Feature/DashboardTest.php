<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_feed_shows_posts_from_all_authors_with_newest_first(): void
    {
        $reader = User::factory()->create();
        $older = Post::factory()->for($reader)->create(['created_at' => now()->subDay()]);
        $newer = Post::factory()->for(User::factory())->create(['created_at' => now()]);

        $this->actingAs($reader)->get(route('dashboard'))
            ->assertOk()
            ->assertSeeInOrder([$newer->description, $older->description])
            ->assertViewHas('totalPosts', 2)
            ->assertViewHas('myPosts', 1);
    }

    public function test_my_posts_only_shows_the_signed_in_users_posts_and_keeps_the_filter_on_the_next_page(): void
    {
        $reader = User::factory()->create();
        $older = Post::factory()->for($reader)->create(['created_at' => now()->subDay()]);
        Post::factory()->count(10)->for($reader)->create(['created_at' => now()]);
        $otherPost = Post::factory()->for(User::factory())->create();

        $firstPage = $this->actingAs($reader)->get(route('dashboard', ['feed' => 'mine']));
        $firstPage->assertOk()
            ->assertDontSee($otherPost->description)
            ->assertDontSee($older->description)
            ->assertViewHas('myPosts', 11);

        $this->get($firstPage->viewData('posts')->nextPageUrl())
            ->assertOk()
            ->assertViewHas('onlyMine', true)
            ->assertSee($older->description)
            ->assertDontSee($otherPost->description);
    }
}
