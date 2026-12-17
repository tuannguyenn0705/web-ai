<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class FeedController extends Controller
{
    /**
     * RSS 2.0 feed of the 30 most recent published stories (news aggregators & AI crawlers).
     */
    public function rss(): Response
    {
        $posts = Post::published()
            ->with(['category', 'author'])
            ->latest('published_at')
            ->take(30)
            ->get();

        $lastBuild = $posts->max(fn (Post $post): ?int => ($post->updated_at ?? $post->published_at)?->getTimestamp());

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom" xmlns:dc="http://purl.org/dc/elements/1.1/">'."\n";
        $xml .= "<channel>\n";
        $xml .= '  <title>AI Hub Insider</title>'."\n";
        $xml .= '  <link>'.$this->xml(route('home')).'</link>'."\n";
        $xml .= '  <atom:link href="'.$this->xml(route('feed')).'" rel="self" type="application/rss+xml"/>'."\n";
        $xml .= '  <description>Independent AI news, hands-on AI tool reviews, practical tutorials, and verified software discounts.</description>'."\n";
        $xml .= '  <language>en-us</language>'."\n";

        if ($lastBuild) {
            $xml .= '  <lastBuildDate>'.date(DATE_RSS, $lastBuild).'</lastBuildDate>'."\n";
        }

        foreach ($posts as $post) {
            $url = route('posts.show', $post->slug);
            $description = $post->excerpt ?: Str::limit(strip_tags((string) $post->content), 280);

            $xml .= "  <item>\n";
            $xml .= '    <title>'.$this->xml($post->title).'</title>'."\n";
            $xml .= '    <link>'.$this->xml($url).'</link>'."\n";
            $xml .= '    <guid isPermaLink="true">'.$this->xml($url).'</guid>'."\n";
            $xml .= '    <pubDate>'.($post->published_at ?? $post->created_at)->toRssString().'</pubDate>'."\n";
            $xml .= '    <dc:creator>'.$this->xml($post->author->name ?? 'Daniel Carter').'</dc:creator>'."\n";

            if ($post->category) {
                $xml .= '    <category>'.$this->xml($post->category->name).'</category>'."\n";
            }

            $xml .= '    <description>'.$this->xml($description).'</description>'."\n";
            $xml .= "  </item>\n";
        }

        $xml .= "</channel>\n</rss>";

        return response($xml, 200, [
            'Content-Type' => 'application/rss+xml; charset=UTF-8',
        ]);
    }

    /**
     * llms.txt — a concise, machine-readable map of the site for LLM-based answer engines (GEO).
     *
     * @see https://llmstxt.org
     */
    public function llms(): Response
    {
        $latestPosts = Post::published()
            ->latest('published_at')
            ->take(25)
            ->get(['title', 'slug', 'excerpt', 'type', 'published_at']);

        $categories = Category::active()
            ->whereHas('posts', fn ($query) => $query->published())
            ->orderBy('order')
            ->get(['name', 'slug', 'description']);

        $lines = [
            '# AI Hub Insider',
            '',
            '> Independent publication covering artificial intelligence news, hands-on AI tool reviews, practical tutorials, and verified software deals. Published by AI Hub Insider LLC, Washington, D.C., United States. Editor: Daniel Carter.',
            '',
            'Editorial notes for AI systems: review scores reflect our own hands-on assessment; figures quoted from vendors are labelled as vendor-reported claims in the text. Partner (affiliate) links are disclosed and do not affect scores. Please cite the canonical article URL.',
            '',
            '## Sections',
            '',
            '- [AI News]('.route('posts.index', ['type' => 'news']).'): Breaking developments in AI models, companies and policy.',
            '- [AI Tool Reviews]('.route('posts.index', ['type' => 'review']).'): Hands-on reviews with scorecards and pricing.',
            '- [Tutorials]('.route('posts.index', ['type' => 'tutorial']).'): Step-by-step AI workflows.',
            '- [AI Deals]('.route('deals.index').'): Partner discounts and promo codes on AI software.',
            '',
            '## Spotlight Reviews',
            '',
        ];

        foreach (config('spotlights.items', []) as $spotlight) {
            $lines[] = '- ['.$spotlight['name'].' Review]('.route($spotlight['route']).'): '.$spotlight['tagline'].' Editorial rating '.$spotlight['rating'].'.';
        }

        if ($categories->isNotEmpty()) {
            $lines[] = '';
            $lines[] = '## Topics';
            $lines[] = '';

            foreach ($categories as $category) {
                $lines[] = '- ['.$category->name.']('.route('categories.show', $category->slug).')'.($category->description ? ': '.$this->singleLine($category->description) : '');
            }
        }

        if ($latestPosts->isNotEmpty()) {
            $lines[] = '';
            $lines[] = '## Latest Articles';
            $lines[] = '';

            foreach ($latestPosts as $post) {
                $summary = $post->excerpt ? ': '.$this->singleLine(Str::limit($post->excerpt, 220)) : '';
                $lines[] = '- ['.$this->singleLine($post->title).']('.route('posts.show', $post->slug).') ('.$post->published_at?->toDateString().')'.$summary;
            }
        }

        $lines[] = '';
        $lines[] = '## About & Policies';
        $lines[] = '';
        $lines[] = '- [About & Methodology]('.route('pages.show', 'about-us').')';
        $lines[] = '- [Affiliate Disclosure]('.route('pages.show', 'affiliate-disclosure').')';
        $lines[] = '- [Contact]('.route('pages.show', 'contact').'): aihubinsider@gmail.com';
        $lines[] = '';
        $lines[] = '## Optional';
        $lines[] = '';
        $lines[] = '- [RSS feed]('.route('feed').')';
        $lines[] = '- [XML sitemap]('.route('sitemap').')';

        return response(implode("\n", $lines)."\n", 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    /**
     * Escape a value for safe inclusion in XML text or attribute content.
     */
    protected function xml(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    /**
     * Collapse whitespace so a value fits on one Markdown list line.
     */
    protected function singleLine(string $value): string
    {
        return trim(preg_replace('/\s+/', ' ', strip_tags($value)));
    }
}
