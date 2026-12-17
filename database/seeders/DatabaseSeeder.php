<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Setting;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed dữ liệu mẫu cho AI Hub Insider
     */
    public function run(): void
    {
        // === Tạo Admin User ===
        $admin = User::firstOrCreate(
            ['email' => 'adminaihub@gmail.com'],
            [
                'name' => 'Daniel Carter',
                'password' => bcrypt('Tuan2006@'),
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'admin@aihubinsider.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );

        // === Create Categories ===
        $categories = [
            ['name' => 'ChatGPT & OpenAI', 'slug' => 'chatgpt-openai', 'description' => 'Latest news, updates, and guides on ChatGPT, GPT-5, and OpenAI', 'order' => 1],
            ['name' => 'Google AI', 'slug' => 'google-ai', 'description' => 'Gemini, Google DeepMind, and Google AI ecosystem breakthroughs', 'order' => 2],
            ['name' => 'AI Tools', 'slug' => 'ai-tools', 'description' => 'In-depth reviews and comparisons of top AI productivity tools', 'order' => 3],
            ['name' => 'AI for Coding', 'slug' => 'ai-coding', 'description' => 'AI coding assistants: Cursor, GitHub Copilot, Claude Code, and more', 'order' => 4],
            ['name' => 'AI Art & Design', 'slug' => 'ai-art-design', 'description' => 'Midjourney, DALL-E, Stable Diffusion, and generative design tools', 'order' => 5],
            ['name' => 'AI News', 'slug' => 'ai-news', 'description' => 'Breaking artificial intelligence industry news and research', 'order' => 6],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // === Create Tags ===
        $tagNames = ['ChatGPT', 'GPT-4', 'Gemini', 'Claude', 'Midjourney', 'Stable Diffusion', 'LLM',
            'Machine Learning', 'Deep Learning', 'NLP', 'Computer Vision', 'Prompt Engineering',
            'AI Agent', 'RAG', 'Fine-tuning', 'Open Source'];

        foreach ($tagNames as $name) {
            Tag::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name]);
        }

        // === Create Sample Deals ===
        $this->call(DealSeeder::class);

        // === Create Essential Legal & Trust Static Pages ===
        $this->call(PageSeeder::class);

        // === Create Settings ===
        Setting::set('site_name', 'AI Hub Insider');
        Setting::set('site_description', 'Latest AI news, tool reviews, tutorials, and exclusive AI deals');
        Setting::set('posts_per_page', '15');
        Setting::set('contact_email', 'aihubinsider@gmail.com');
    }
}
