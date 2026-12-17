<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoOptimizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_has_clean_brand_title_without_home_prefix_and_website_schema(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('<title>AI Hub Insider — Latest AI News, Tool Reviews &amp; Exclusive Deals</title>', false);
        $response->assertDontSee('<title>Home -', false);
        $response->assertSee('<link rel="canonical" href="'.route('home').'">', false);
        $response->assertSee('<meta property="og:site_name" content="AI Hub Insider">', false);
        $response->assertSee('"@type":"WebSite"', false);
        $response->assertSee('"@type":"Organization"', false);
    }

    public function test_tag_pages_are_noindexed_via_meta_tag_and_http_header(): void
    {
        $tag = Tag::create([
            'name' => 'Automation',
            'slug' => 'automation',
        ]);

        $response = $this->get(route('tags.show', $tag->slug));

        $response->assertStatus(200);
        $response->assertHeader('X-Robots-Tag', 'noindex, follow');
        $response->assertSee('<meta name="robots" content="noindex, follow">', false);
    }

    public function test_search_pages_are_noindexed_while_articles_have_newsarticle_schema_and_nofollow_tags(): void
    {
        $user = User::factory()->create(['name' => 'Admin AI Hub']);
        $category = Category::create([
            'name' => 'AI News',
            'slug' => 'ai-news',
            'is_active' => true,
        ]);
        $tag = Tag::create([
            'name' => 'LLM',
            'slug' => 'llm',
        ]);

        $post = Post::create([
            'title' => 'Breaking AI Benchmark Update',
            'slug' => 'breaking-ai-benchmark-update',
            'excerpt' => 'A concise summary of the latest AI benchmark update.',
            'content' => '<p>Full editorial coverage of the benchmark update.</p>',
            'category_id' => $category->id,
            'user_id' => $user->id,
            'status' => 'published',
            'type' => 'news',
            'published_at' => now()->subHour(),
        ]);
        $post->tags()->attach($tag->id);

        $searchResponse = $this->get(route('posts.index', ['search' => 'benchmark']));
        $searchResponse->assertStatus(200);
        $searchResponse->assertSee('<meta name="robots" content="noindex, follow">', false);

        $articleResponse = $this->get(route('posts.show', $post->slug));
        $articleResponse->assertStatus(200);
        $articleResponse->assertSee('<meta property="og:type" content="article">', false);
        $articleResponse->assertSee('<link rel="canonical" href="'.route('posts.show', $post->slug).'">', false);
        $articleResponse->assertSee('"@type":"NewsArticle"', false);
        $articleResponse->assertSee('"@type":"BreadcrumbList"', false);
        $articleResponse->assertSee('rel="nofollow"', false);

        $sitemapResponse = $this->get(route('sitemap'));
        $sitemapResponse->assertStatus(200);
        $sitemapResponse->assertSee(route('posts.show', $post->slug));
        $sitemapResponse->assertDontSee('/tags/');
    }

    public function test_about_page_does_not_repeat_site_name_and_seo_cleanup_fixes_audit_issues(): void
    {
        $user = User::factory()->create([
            'name' => 'Admin AI Hub',
            'email' => 'adminaihub@gmail.com',
        ]);
        $artCategory = Category::create([
            'name' => 'AI Art & Design',
            'slug' => 'ai-art-design',
            'is_active' => true,
        ]);
        $post = Post::create([
            'title' => 'wetracked.io Review',
            'slug' => 'wetrackedio-review-stop-letting-broken-pixels-eat-your-ad-spend-2026-in-depth-analysis',
            'excerpt' => "Impact-Site-Verification: 0885c672-8680-4187-96c2-a6584e4ff7ee\nReal excerpt text.",
            'content' => '<h1>Duplicate Title</h1><p>Body text.</p>',
            'category_id' => $artCategory->id,
            'user_id' => $user->id,
            'status' => 'published',
            'type' => 'review',
            'published_at' => now()->subHour(),
        ]);
        $clickfunnels = Post::create([
            'title' => 'ClickFunnels Review',
            'slug' => 'clickfunnels-review-2026-is-the-ultimate-all-in-one-funnel-builder-still-worth-it',
            'excerpt' => 'Funnel review.',
            'content' => '<p>Funnel content.</p>',
            'category_id' => $artCategory->id,
            'user_id' => $user->id,
            'status' => 'published',
            'type' => 'review',
            'published_at' => now()->subHour(),
        ]);

        $this->artisan('posts:seo-cleanup')->assertExitCode(0);

        $post->refresh();
        $clickfunnels->refresh();
        $user->refresh();

        $this->assertStringNotContainsString('Impact-Site-Verification', $post->excerpt);
        $this->assertSame('<p>Body text.</p>', $post->content);
        $this->assertSame('Daniel Carter', $user->name);
        $this->assertSame('ai-productivity', $clickfunnels->category->slug);

        $aboutResponse = $this->get(route('pages.show', 'about-us'));
        $aboutResponse->assertStatus(200);
        $aboutResponse->assertDontSee('AI Hub Insider - AI Hub Insider');
        $aboutResponse->assertDontSee('Gemini 2.0');
    }
}
