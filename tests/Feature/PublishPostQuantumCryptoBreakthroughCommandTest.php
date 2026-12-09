<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublishPostQuantumCryptoBreakthroughCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_publish_post_quantum_crypto_command_creates_published_news_post_with_images_and_tags(): void
    {
        Storage::fake('public');

        $this->artisan('posts:publish-post-quantum-crypto-alert')
            ->assertExitCode(0);

        $post = Post::where('slug', 'cryptography-red-alert-openai-anthropic-uncover-classical-encryption-weaknesses-pqc-2027')->first();

        $this->assertNotNull($post);
        $this->assertSame('news', $post->type);
        $this->assertSame('published', $post->status);
        $this->assertTrue($post->is_featured);
        $this->assertSame('posts/ai-pqc-crypto-hero.jpg', $post->featured_image);
        $this->assertGreaterThanOrEqual(6, $post->tags()->count());

        Storage::disk('public')->assertExists('posts/ai-pqc-crypto-hero.jpg');
        Storage::disk('public')->assertExists('posts/content/ai-pqc-crypto-timeline.jpg');

        $newsIndexResponse = $this->get(route('posts.index', ['type' => 'news']));
        $newsIndexResponse->assertStatus(200);
        $newsIndexResponse->assertSee('Cryptography Red Alert');

        $showResponse = $this->get(route('posts.show', $post->slug));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Cryptography Red Alert');
        $showResponse->assertSee('ai-pqc-crypto-timeline.jpg');
        $showResponse->assertSee('ML-KEM');
        $showResponse->assertSee('Jan 31, 2027');
        $showResponse->assertSee('X25519MLKEM768');
    }
}
