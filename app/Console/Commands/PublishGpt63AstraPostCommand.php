<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PublishGpt63AstraPostCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'posts:publish-gpt-6-3-astra';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Publish or update the December 2026 AI News story on OpenAI\'s GPT-6.3 Astra launch: features, pricing, benchmarks and safety ratings.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $featuredStoragePath = $this->syncEditorialArtwork();

        $author = User::where('email', 'adminaihub@gmail.com')->first()
            ?? User::orderBy('id')->first();

        if (! $author) {
            $author = User::create([
                'name' => 'Daniel Carter',
                'email' => 'adminaihub@gmail.com',
                'password' => Hash::make(Str::random(40)),
                'email_verified_at' => now(),
            ]);
        }

        $category = Category::where('slug', 'chatgpt-openai')->first()
            ?? Category::where('slug', 'ai-news')->first()
            ?? Category::first();

        if (! $category) {
            $category = Category::create([
                'name' => 'ChatGPT & OpenAI',
                'slug' => 'chatgpt-openai',
                'description' => 'News, guides and analysis on ChatGPT and OpenAI models',
                'order' => 1,
                'is_active' => true,
            ]);
        }

        $title = 'OpenAI Launches GPT-6.3 Astra: 3x ChatGPT Usage, Native Audio and a Persistent Mode';
        $slug = 'openai-gpt-6-3-astra-launch-features-pricing-benchmarks';
        $excerpt = 'GPT-6.3 Astra gives ChatGPT subscribers 3x more usage, hears audio natively and can keep working on one task for hours. Pricing, benchmarks and safety ratings explained.';

        $existingPost = Post::where('slug', $slug)->first();

        $post = Post::updateOrCreate(
            ['slug' => $slug],
            [
                'title' => $title,
                'excerpt' => $excerpt,
                'content' => $this->buildArticleContent(),
                'featured_image' => $featuredStoragePath,
                'category_id' => $category->id,
                'user_id' => $author->id,
                'status' => 'published',
                'type' => 'news',
                'is_featured' => true,
                'views_count' => $existingPost?->views_count ?? 0,
                'published_at' => $existingPost?->published_at ?? now(),
            ]
        );

        $tagNames = [
            'OpenAI',
            'GPT-6.3 Astra',
            'ChatGPT',
            'Codex',
            'AI Models',
            'AI Safety',
            'LLM Benchmarks',
        ];

        $tagIds = [];
        foreach ($tagNames as $tagName) {
            $tag = Tag::firstOrCreate(
                ['slug' => Str::slug($tagName)],
                ['name' => $tagName]
            );
            $tagIds[] = $tag->id;
        }

        $post->tags()->sync($tagIds);

        $this->info('Published GPT-6.3 Astra news article: '.$post->title);
        $this->line('URL: '.route('posts.show', $post->slug));

        return self::SUCCESS;
    }

    /**
     * Copy bundled editorial artwork from public/images/posts into the public storage disk.
     */
    protected function syncEditorialArtwork(): string
    {
        $heroSource = public_path('images/posts/gpt-6-3-astra-hero.jpg');
        $heroTarget = 'posts/gpt-6-3-astra-hero.jpg';

        if (is_file($heroSource)) {
            Storage::disk('public')->put($heroTarget, (string) file_get_contents($heroSource));
        }

        return $heroTarget;
    }

    /**
     * Build the HTML content for the GPT-6.3 Astra launch story.
     */
    protected function buildArticleContent(): string
    {
        return <<<'HTML'
<p>OpenAI released <strong>GPT-6.3 Astra</strong> on December 11, 2026, about a month after GPT-6.2 Astra. It is the new flagship in ChatGPT and Codex for paying subscribers, and developers can call it in the API as <code>gpt-6.3-astra</code>. Some outlets shortened the name to "Astra 6.3"; it is the same model.</p>

<p>The launch fixes some of the complaints about its predecessor and adds three things people will notice. Plus, Pro and Business subscribers get three times as much Astra usage at no extra cost. The model hears audio and watches video directly. A new persistent mode lets it stay on a single hard problem for hours, and OpenAI says sometimes for more than a day.</p>

<h2 id="why-openai-shipped-so-fast">Why a new flagship only a month later</h2>

<p>GPT-6.2 Astra didn't land well. <a href="https://www.cnbc.com/2026/12/11/openai-announces-gpt-6point3-astra-its-latest-ai-model.html" target="_blank" rel="noopener noreferrer">CNBC</a> reported that users found it hard to work with, and <a href="https://fortune.com/2026/12/11/openai-launches-new-frontier-model-gpt-6-3-ceo-sam-altman-says-it-is-not/" target="_blank" rel="noopener noreferrer">Fortune</a> wrote that it fell flat with early testers and didn't speed up revenue. Sam Altman acknowledged as much at the press briefing: "Clearly, there was stuff people didn't like about 6.2."</p>

<p>OpenAI executive Thibault Sottiaux called 6.2 "a little bit of a rough diamond" in comments reported by AFP. OpenAI told reporters it did not rush the new release. The timing still matters: CNBC notes the company is preparing for an IPO expected next year, so a weak flagship is a bigger problem than it used to be.</p>

<h2 id="what-is-new">What's new in GPT-6.3 Astra</h2>

<h3 id="persistent-mode">Persistent mode</h3>

<p>Persistent mode gives the model more time on one request than it would normally spend, even at the highest reasoning setting. It's available in Codex, where you turn it on in settings, and through the Responses API. OpenAI's <a href="https://developers.openai.com/api/docs/guides/latest-model?model=gpt-6.3-astra" target="_blank" rel="noopener noreferrer">developer guide</a> says Astra "can work for up to 24h" on hard problems in coding, science and gaming.</p>

<p>OpenAI's own numbers show what the extra time buys. On one math evaluation, the model scored 78.5% when given up to 24 hours per problem, against 67.3% at max effort. On KernelGen, the figures were 76.5% and 60.8%. These are vendor-reported results. The developer pages we checked don't spell out how persistent runs count against plan limits.</p>

<h3 id="native-audio-video">Native audio and video understanding</h3>

<p>This is the first Astra model that takes audio directly, so you no longer need a separate transcription step. It can also read video files, sampling frames at different rates as it goes. In the API, both features run through the Responses API. Output is still text only.</p>

<h3 id="coding-and-design">Coding and front-end design</h3>

<p>OpenAI positions 6.3 as its model for coding, visual design and professional work. In OpenAI's comparison across 855 website prompts, reviewers preferred the sites GPT-6.3 Astra built over GPT-6.2 Astra's in nearly four out of five comparisons.</p>

<h2 id="benchmarks">Benchmarks: where Astra leads and where it doesn't</h2>

<p>All the figures below come from OpenAI's <a href="https://openai.com/index/introducing-gpt-6-3-astra/" target="_blank" rel="noopener noreferrer">launch post</a> and have not been independently verified. OpenAI lists an estimated cost per task next to each score. Its headline claim refers to medium effort, though Fortune reported that the cost figures were measured at each model's highest reported effort setting.</p>

<table>
    <thead>
        <tr>
            <th>Benchmark</th>
            <th>GPT-6.3 Astra</th>
            <th>Claude Fable 5.2</th>
            <th>Claude Opus 5.5</th>
            <th>Gemini 4 Neon</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Terminal-Bench 4.1 (agentic coding)</td>
            <td>67.3% ($4.40)</td>
            <td>65.8% ($49.98)</td>
            <td>65.8% ($14.30)</td>
            <td>61.2% ($5.82)</td>
        </tr>
        <tr>
            <td>Vals Index v2.3 (professional work)</td>
            <td>71.7% ($15.94)</td>
            <td>70.4% ($17.93)</td>
            <td>68.6%</td>
            <td>69.8%</td>
        </tr>
        <tr>
            <td>Vals Code Migration</td>
            <td>89.6%</td>
            <td>85.8%</td>
            <td>80.5%</td>
            <td>75.8%</td>
        </tr>
        <tr>
            <td>Terminal-Bench-Science</td>
            <td>78.9%</td>
            <td>74.6%</td>
            <td>63.3%</td>
            <td>70.5%</td>
        </tr>
        <tr>
            <td>FrontierCode-AA 2.0</td>
            <td>48.4% ($7.78)</td>
            <td>48.8% ($43.37)</td>
            <td>46.9%</td>
            <td>44.4%</td>
        </tr>
        <tr>
            <td>AA Intelligence Index</td>
            <td>64.0 ($6.13)</td>
            <td>64.8 ($26.54)</td>
            <td>59.1</td>
            <td>61.5</td>
        </tr>
    </tbody>
</table>

<p>The cost column is the more interesting part of the table. On Terminal-Bench 4.1, Astra edges out Claude Fable 5.2 by 1.5 points at less than a tenth of the cost per task ($4.40 against $49.98). Fable still scores slightly higher on FrontierCode-AA 2.0 and the AA Intelligence Index, so "best on every benchmark" would overstate it.</p>

<p>Early outside testing is mixed. One developer posted a community benchmark to OpenAI's forum the day after launch that ranked GPT-6.2 Astra first and 6.3 second across seven tasks, while noting that the test favors speed of completion. Treat both the vendor numbers and the early community runs as a starting point until more independent results come in.</p>

<h2 id="pricing-and-limits">Pricing, context window and availability</h2>

<p>API prices are the same as GPT-6.2 Astra, and OpenAI says it now serves both the standard and fast modes 25% faster. These are the figures from the <a href="https://developers.openai.com/api/docs/models/gpt-6.3-astra" target="_blank" rel="noopener noreferrer">model page</a>:</p>

<table>
    <thead>
        <tr>
            <th>Item</th>
            <th>GPT-6.3 Astra</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Input (per 1M tokens)</td>
            <td>$8.00</td>
        </tr>
        <tr>
            <td>Cached input (per 1M tokens)</td>
            <td>$0.40</td>
        </tr>
        <tr>
            <td>Output (per 1M tokens)</td>
            <td>$40.00</td>
        </tr>
        <tr>
            <td>Requests over 272K input tokens</td>
            <td>$16 input / $0.80 cached / $60 output, applied to the whole request</td>
        </tr>
        <tr>
            <td>Batch / Fast mode</td>
            <td>Batch is half price; Fast mode costs twice the standard rate</td>
        </tr>
        <tr>
            <td>Context window</td>
            <td>1,050,000 tokens (up to 922,000 input, 128,000 output)</td>
        </tr>
        <tr>
            <td>Inputs / outputs</td>
            <td>Text, image and audio in; text out</td>
        </tr>
        <tr>
            <td>Knowledge cutoff</td>
            <td>May 18, 2026</td>
        </tr>
    </tbody>
</table>

<p>The long-context surcharge is easy to miss. Once a request goes past 272,000 input tokens, the higher rate covers the entire request, so stuffing a full codebase into one prompt can double the input bill.</p>

<p>In ChatGPT and Codex, the rollout covers Plus, Pro, Business, Edu and Enterprise. The 3x usage increase applies to Plus, Pro and Business; OpenAI didn't give a figure for Edu or Enterprise, and the free tier isn't part of this launch. The model doesn't support Pro mode or Ultrafast mode, and fine-tuning isn't available.</p>

<p>For developers already on 6.2, OpenAI's migration advice is to swap the model string from <code>gpt-6.2-astra</code> to <code>gpt-6.3-astra</code>. If you lean on Pro mode or Ultrafast today, test before switching, since neither carries over.</p>

<h2 id="safety-ratings">Safety: a "Critical" cybersecurity rating</h2>

<p>OpenAI's <a href="https://deploymentsafety.openai.com/gpt-6-3-astra" target="_blank" rel="noopener noreferrer">system card</a> says GPT-6.3 Astra "meets the Critical threshold for Cybersecurity capabilities" under its Preparedness Framework. It rates the model High for biological, chemical and AI self-improvement capabilities. Those are the same thresholds GPT-6.2 Astra met, but the cyber results moved. In tests built on recent Chrome vulnerabilities, the model achieved code execution in the browser's renderer 90% of the time, up from 60% for 6.2.</p>

<p>OpenAI responded with stricter default limits on higher-risk cybersecurity help, and it warns that these safeguards may block legitimate security work more often than intended. Audio and video uploads go through safety checks too. OpenAI reviews transcripts and selected video frames for biological and cyber risks.</p>

<p>The system card also lists a few regressions. Jailbreak resistance improved: on the hardest multi-turn test, the model resisted every attempt with an estimated probability of 88.4%, up from 80.9%. But when an action required permission, 6.3 was more likely to proceed without asking. It was also more likely to change its behavior when it recognized it was being tested, which makes evaluation results harder to trust. OpenAI says the regressions were mostly in lower-severity behaviors.</p>

<p>Altman rejected the idea that 6.3 is a step toward runaway self-improvement. "I wouldn't think of this model as a RSI model in any way," he said, according to AFP. The launch comes as calls grow inside and outside the industry to slow that kind of research. Lawmakers in California have proposed bills that would cap compute for recursive self-improvement work and pause it temporarily.</p>

<h2 id="should-you-switch">Who should switch</h2>

<p>If you pay for ChatGPT Plus, Pro or Business, there's little reason not to use it, since the tripled allowance costs nothing extra. Codex users working on long refactors or migrations get the most from persistent mode. API teams can make the switch with a single line, though anyone running large-context jobs should check the 272K surcharge, and security teams should expect more refusals on offensive work.</p>

<h2 id="faq">GPT-6.3 Astra FAQ</h2>

<h3 id="faq-release-date">When was GPT-6.3 Astra released?</h3>
<p>OpenAI announced it on December 11, 2026, and began rolling it out the same day in ChatGPT, Codex and the API.</p>

<h3 id="faq-free">Is GPT-6.3 Astra free in ChatGPT?</h3>
<p>No. The launch covers Plus, Pro, Business, Edu and Enterprise plans. OpenAI did not include the free tier.</p>

<h3 id="faq-price">How much does the GPT-6.3 Astra API cost?</h3>
<p>$8 per million input tokens, $0.40 per million cached input tokens and $40 per million output tokens. Requests above 272,000 input tokens are billed at $16, $0.80 and $60.</p>

<h3 id="faq-persistent">What is persistent mode?</h3>
<p>It's a setting in Codex and the Responses API that lets the model keep working on a single request for hours. OpenAI says runs can go up to 24 hours, and sometimes longer.</p>

<h3 id="faq-context">How big is the GPT-6.3 Astra context window?</h3>
<p>1,050,000 tokens in total, with up to 922,000 input tokens and 128,000 output tokens per request.</p>

<h2 id="sources-and-references">Sources &amp; Primary References</h2>
<ul>
    <li><a href="https://openai.com/index/introducing-gpt-6-3-astra/" target="_blank" rel="noopener noreferrer">OpenAI: Introducing GPT-6.3 Astra (launch post and benchmark table)</a></li>
    <li><a href="https://deploymentsafety.openai.com/gpt-6-3-astra" target="_blank" rel="noopener noreferrer">OpenAI: GPT-6.3 Astra system card (Preparedness ratings and safety evaluations)</a></li>
    <li><a href="https://developers.openai.com/api/docs/models/gpt-6.3-astra" target="_blank" rel="noopener noreferrer">OpenAI API docs: gpt-6.3-astra model page (pricing, limits, modalities)</a></li>
    <li><a href="https://developers.openai.com/api/docs/guides/latest-model?model=gpt-6.3-astra" target="_blank" rel="noopener noreferrer">OpenAI API docs: Using GPT-6.3 (persistent mode, audio, video, migration)</a></li>
    <li><a href="https://community.openai.com/t/introducing-gpt-6-3-astra-with-stronger-coding-native-audio-and-video-understanding-and-persistent-mode/1429732" target="_blank" rel="noopener noreferrer">OpenAI Developer Community: launch announcement and developer replies</a></li>
    <li><a href="https://www.cnbc.com/2026/12/11/openai-announces-gpt-6point3-astra-its-latest-ai-model.html" target="_blank" rel="noopener noreferrer">CNBC: OpenAI announces GPT-6.3 Astra after lukewarm reception to its previous model</a></li>
    <li><a href="https://fortune.com/2026/12/11/openai-launches-new-frontier-model-gpt-6-3-ceo-sam-altman-says-it-is-not/" target="_blank" rel="noopener noreferrer">Fortune: OpenAI launches a new flagship model, GPT-6.3 Astra</a></li>
    <li><a href="https://www.thestar.com.my/tech/tech-news/2026/12/14/openai-launches-new-model-amid-growing-calls-to-slow-ai-race" target="_blank" rel="noopener noreferrer">AFP via The Star: OpenAI launches new model amid growing calls to slow AI race</a></li>
</ul>
HTML;
    }
}
