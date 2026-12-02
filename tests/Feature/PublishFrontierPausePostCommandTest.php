<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublishFrontierPausePostCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_publish_frontier_pause_command_creates_published_breaking_news_post_with_images_and_tags(): void
    {
        Storage::fake('public');

        $this->artisan('posts:publish-frontier-pause')
            ->assertExitCode(0);

        $post = Post::where('slug', 'the-great-frontier-pause-why-anthropic-delayed-next-gen-ai-pretraining-until-2027-and-how-openai-responded')->first();

        $this->assertNotNull($post);
        $this->assertSame('news', $post->type);
        $this->assertSame('published', $post->status);
        $this->assertTrue($post->is_featured);
        $this->assertSame('posts/frontier-pause-2027-hero.jpg', $post->featured_image);
        $this->assertGreaterThanOrEqual(6, $post->tags()->count());

        Storage::disk('public')->assertExists('posts/frontier-pause-2027-hero.jpg');
        Storage::disk('public')->assertExists('posts/content/frontier-pause-2027-timeline.jpg');

        $newsIndexResponse = $this->get(route('posts.index', ['type' => 'news']));
        $newsIndexResponse->assertStatus(200);
        $newsIndexResponse->assertSee('The Great Frontier Pause');

        $showResponse = $this->get(route('posts.show', $post->slug));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('The Great Frontier Pause');
        $showResponse->assertSee('frontier-pause-2027-timeline.jpg');
        $showResponse->assertSee('We Must Pace the Frontier, Part 2');
        $showResponse->assertSee('January 2027');
        $showResponse->assertSee('Siren');
    }
}
