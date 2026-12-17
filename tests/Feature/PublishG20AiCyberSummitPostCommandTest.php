<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublishG20AiCyberSummitPostCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_publish_g20_ai_cyber_summit_command_creates_published_news_post_with_image_and_tags(): void
    {
        Storage::fake('public');

        $this->artisan('posts:publish-g20-ai-cyber-summit')
            ->assertExitCode(0);

        $post = Post::where('slug', 'g20-emergency-talks-altman-pichai-amodei-ai-cyberattacks-every-6-minutes')->first();

        $this->assertNotNull($post);
        $this->assertSame('news', $post->type);
        $this->assertSame('published', $post->status);
        $this->assertTrue($post->is_featured);
        $this->assertSame('posts/g20-ai-cyber-summit-hero.jpg', $post->featured_image);
        $this->assertGreaterThanOrEqual(6, $post->tags()->count());

        Storage::disk('public')->assertExists('posts/g20-ai-cyber-summit-hero.jpg');

        $newsIndexResponse = $this->get(route('posts.index', ['type' => 'news']));
        $newsIndexResponse->assertStatus(200);
        $newsIndexResponse->assertSee('Every 6 Minutes');

        $showResponse = $this->get(route('posts.show', $post->slug));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Sam Altman');
        $showResponse->assertSee('Sundar Pichai');
        $showResponse->assertSee('Dario Amodei');
        $showResponse->assertSee('Woolworths');
        $showResponse->assertSee('CI-ISAC Australia');
        $showResponse->assertSee('Sources &amp; Primary References', false);
        $showResponse->assertSee('https://www.theguardian.com/us-news/2026/dec/13/ai-leaders-g20-meeting-miami-cyberattacks');
        $showResponse->assertSee('https://www.asd.gov.au/news/2026-10-27-australian-signals-directorate-releases-seventh-annual-cyber-threat-report-2025-26');
    }
}
