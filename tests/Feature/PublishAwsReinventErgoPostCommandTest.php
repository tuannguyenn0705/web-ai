<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublishAwsReinventErgoPostCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_publish_aws_reinvent_ergo_command_creates_published_news_post_with_images_and_tags(): void
    {
        Storage::fake('public');

        $this->artisan('posts:publish-aws-reinvent-ergo')
            ->assertExitCode(0);

        $post = Post::where('slug', 'aws-reinvent-2026-amazon-ergo-open-weights-coding-model-nvidia-vera-rubin-trainium4')->first();

        $this->assertNotNull($post);
        $this->assertSame('news', $post->type);
        $this->assertSame('published', $post->status);
        $this->assertTrue($post->is_featured);
        $this->assertSame('posts/aws-reinvent-ergo-hero.jpg', $post->featured_image);
        $this->assertGreaterThanOrEqual(6, $post->tags()->count());

        Storage::disk('public')->assertExists('posts/aws-reinvent-ergo-hero.jpg');
        Storage::disk('public')->assertExists('posts/content/aws-reinvent-ergo-architecture.jpg');

        $newsIndexResponse = $this->get(route('posts.index', ['type' => 'news']));
        $newsIndexResponse->assertStatus(200);
        $newsIndexResponse->assertSee('AWS re:Invent 2026 Bombshell');

        $showResponse = $this->get(route('posts.show', $post->slug));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Amazon Ergo 1.0');
        $showResponse->assertSee('aws-reinvent-ergo-architecture.jpg');
        $showResponse->assertSee('74.2%');
        $showResponse->assertSee('Trainium4');
        $showResponse->assertSee('Vera Rubin');
    }
}
