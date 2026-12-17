<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DiscoveryFeedsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Create a published news post with an author and category.
     */
    protected function createPublishedPost(array $overrides = []): Post
    {
        $author = User::factory()->create(['name' => 'Daniel Carter']);
        $category = Category::create([
            'name' => 'AI Policy',
            'slug' => 'ai-policy',
            'is_active' => true,
        ]);

        return Post::create(array_merge([
            'title' => 'Frontier Labs Agree on Shared Safety Benchmarks & Audits',
            'slug' => 'frontier-labs-shared-safety-benchmarks',
            'excerpt' => 'Three labs signed onto a common evaluation suite.',
            'content' => '<h2>What changed</h2><p>Details of the agreement.</p><h2>Why it matters</h2><p>Context.</p>',
            'category_id' => $category->id,
            'user_id' => $author->id,
            'status' => 'published',
            'type' => 'news',
            'published_at' => now()->subHour(),
        ], $overrides));
    }

    public function test_rss_feed_lists_published_posts_with_escaped_titles(): void
    {
        $post = $this->createPublishedPost();
        Post::create([
            'title' => 'Unpublished Draft',
            'slug' => 'unpublished-draft',
            'content' => '<p>Not ready.</p>',
            'status' => 'draft',
            'type' => 'news',
            'user_id' => $post->user_id,
            'category_id' => $post->category_id,
        ]);

        $response = $this->get(route('feed'));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/rss+xml; charset=UTF-8');
        $response->assertSee('<rss version="2.0"', false);
        $response->assertSee('Frontier Labs Agree on Shared Safety Benchmarks &amp; Audits', false);
        $response->assertSee(route('posts.show', $post->slug), false);
        $response->assertSee('<dc:creator>Daniel Carter</dc:creator>', false);
        $response->assertDontSee('Unpublished Draft');
    }

    public function test_llms_txt_maps_sections_spotlight_reviews_and_latest_articles(): void
    {
        $post = $this->createPublishedPost();

        $response = $this->get(route('llms'));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $response->assertSee('# AI Hub Insider', false);
        $response->assertSee('vendor-reported claims', false);
        $response->assertSee('[AIApply Review]('.route('spotlights.iapply').')', false);
        $response->assertSee('[Meshy AI Review]('.route('spotlights.meshy').')', false);
        $response->assertSee('('.route('posts.show', $post->slug).')', false);
    }

    public function test_layout_advertises_feeds_and_organization_entity_on_every_page(): void
    {
        $response = $this->get(route('posts.index'));

        $response->assertOk();
        $response->assertSee('<link rel="alternate" type="application/rss+xml"', false);
        $response->assertSee('href="'.route('llms').'"', false);
        $response->assertSee('"legalName":"AI Hub Insider LLC"', false);
        $response->assertSee('"@type":"PostalAddress"', false);
    }

    public function test_article_page_exposes_author_dates_and_reading_aids(): void
    {
        $post = $this->createPublishedPost();

        $response = $this->get(route('posts.show', $post->slug));

        $response->assertOk();
        $response->assertSee('<meta property="article:published_time"', false);
        $response->assertSee('"url":"'.route('pages.show', 'about-us').'"', false);
        $response->assertSee('"wordCount":', false);
        $response->assertSee('data-article-body', false);
        $response->assertSee('data-reading-progress', false);
        $response->assertSee('rel="author"', false);
    }

    public function test_spotlight_review_pages_publish_review_and_faq_structured_data(): void
    {
        $response = $this->get(route('spotlights.anara'));

        $response->assertOk();
        $response->assertSee('"@type":"Review"', false);
        $response->assertSee('"@type":"SoftwareApplication"', false);
        $response->assertSee('"@type":"FAQPage"', false);
        $response->assertSee('"ratingValue":"4.8"', false);
        $response->assertDontSee('anara.ai');
    }

    public function test_paginated_archives_are_self_canonical(): void
    {
        $response = $this->get(route('posts.index', ['type' => 'news', 'page' => 2]));

        $response->assertOk();
        $response->assertSee('<link rel="canonical" href="'.e(route('posts.index', ['type' => 'news', 'page' => 2])).'">', false);
    }
}
