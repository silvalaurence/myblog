<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Tests\TestCase;

class WelcomeControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_welcome_page_displays_paginated_posts_with_their_authors(): void
    {
        $user = User::factory()->create(['name' => 'Post Author']);
        Post::factory()->for($user)->create(['description' => 'My first post']);

        $response = $this->get('/welcome');

        $response
            ->assertOk()
            ->assertViewHas('posts')
            ->assertSee('My first post')
            ->assertSee('Post Author');
        $this->assertInstanceOf(LengthAwarePaginator::class, $response->viewData('posts'));
    }
}
