<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\PageSeeder;
use Illuminate\Console\Command;

class CleanupSeoAuditIssuesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'posts:seo-cleanup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean leaked verification strings from posts, replace generic Admin author names, recategorize off-topic posts, and refresh static page metadata.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $cleanedPosts = 0;

        Post::query()->each(function (Post $post) use (&$cleanedPosts) {
            $originalExcerpt = $post->excerpt ?? '';
            $originalContent = $post->content ?? '';

            $cleanedExcerpt = trim((string) preg_replace(
                '/\s*Impact-Site-Verification:\s*[a-zA-Z0-9-]+\s*/i',
                "\n",
                $originalExcerpt
            ));
            $cleanedExcerpt = trim((string) preg_replace("/\n{2,}/", "\n", $cleanedExcerpt));

            $cleanedContent = trim((string) preg_replace(
                '/\s*Impact-Site-Verification:\s*[a-zA-Z0-9-]+\s*/i',
                ' ',
                $originalContent
            ));
            // Strip redundant leading <h1> tag inside post body so template renders a single H1
            $cleanedContent = (string) preg_replace(
                '/^\s*<h1\b[^>]*>.*?<\/h1>\s*(?:<p><br><\/p>\s*)?/is',
                '',
                $cleanedContent
            );

            if ($cleanedExcerpt !== $originalExcerpt || $cleanedContent !== $originalContent) {
                $post->update([
                    'excerpt' => $cleanedExcerpt,
                    'content' => $cleanedContent,
                ]);
                $cleanedPosts++;
            }
        });

        // Replace generic "Admin AI Hub" display name with named editorial author while preserving credentials
        $updatedAuthors = User::query()
            ->where(function ($query) {
                $query->where('name', 'Admin AI Hub')
                    ->orWhere('email', 'adminaihub@gmail.com');
            })
            ->where('name', '!=', 'Daniel Carter')
            ->update(['name' => 'Daniel Carter']);

        // Fix diluted categories: move ClickFunnels & Toolsaday AI into AI Productivity so Art & Design stays focused
        $productivityCategory = Category::firstOrCreate(
            ['slug' => 'ai-productivity'],
            [
                'name' => 'AI Productivity',
                'description' => 'AI productivity suites, marketing automation, writing assistants, and workflow software',
                'order' => 7,
                'is_active' => true,
            ]
        );

        $recategorized = Post::query()
            ->whereIn('slug', [
                'clickfunnels-review-2026-is-the-ultimate-all-in-one-funnel-builder-still-worth-it',
                'toolsaday-ai-review-2026-the-all-in-one-writing-creative-suite-for-modern-authors',
            ])
            ->update(['category_id' => $productivityCategory->id]);

        // Refresh About / Contact / Legal pages with updated SEO meta titles & editorial standards
        app(PageSeeder::class)->run();

        $this->info("Cleaned verification strings / duplicate H1 on {$cleanedPosts} post(s).");
        $this->info("Updated {$updatedAuthors} author profile(s) to Daniel Carter.");
        $this->info("Reassigned {$recategorized} post(s) to AI Productivity.");
        $this->info('Refreshed static pages via PageSeeder.');

        return self::SUCCESS;
    }
}
