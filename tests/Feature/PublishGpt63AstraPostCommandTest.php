<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublishGpt63AstraPostCommandTest extends TestCase
{
    use RefreshDatabase;

    private const SLUG = 'openai-gpt-6-3-astra-launch-features-pricing-benchmarks';

    public function test_command_publishes_featured_news_post_with_image_tags_and_sources(): void
    {
        Storage::fake('public');

        $this->artisan('posts:publish-gpt-6-3-astra')->assertExitCode(0);

        $post = Post::where('slug', self::SLUG)->first();

        $this->assertNotNull($post);
        $this->assertSame('news', $post->type);
        $this->assertSame('published', $post->status);
        $this->assertTrue($post->is_featured);
        $this->assertSame('posts/gpt-6-3-astra-hero.jpg', $post->featured_image);
        $this->assertTrue($post->tags()->where('slug', 'gpt-63-astra')->exists());
        $this->assertGreaterThanOrEqual(6, $post->tags()->count());
        Storage::disk('public')->assertExists('posts/gpt-6-3-astra-hero.jpg');

        $this->get(route('posts.index', ['type' => 'news']))
            ->assertOk()
            ->assertSee('GPT-6.3 Astra');

        $this->get(route('posts.show', $post->slug))
            ->assertOk()
            ->assertSee('<title>OpenAI Launches GPT-6.3 Astra', false)
            ->assertSee('gpt-6.3-astra')
            ->assertSee('1,050,000 tokens')
            ->assertSee('Critical threshold for Cybersecurity')
            ->assertSee('Sources &amp; Primary References', false)
            ->assertSee('https://openai.com/index/introducing-gpt-6-3-astra/')
            ->assertSee('https://deploymentsafety.openai.com/gpt-6-3-astra')
            ->assertSee('https://developers.openai.com/api/docs/models/gpt-6.3-astra');
    }

    public function test_rerunning_command_updates_post_without_duplicating_or_resetting_publish_date(): void
    {
        Storage::fake('public');

        $this->artisan('posts:publish-gpt-6-3-astra')->assertExitCode(0);
        $firstPublishedAt = Post::where('slug', self::SLUG)->value('published_at');

        $this->travel(2)->days();
        $this->artisan('posts:publish-gpt-6-3-astra')->assertExitCode(0);

        $this->assertSame(1, Post::where('slug', self::SLUG)->count());
        $this->assertEquals($firstPublishedAt, Post::where('slug', self::SLUG)->value('published_at'));
    }
}
