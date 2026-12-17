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

class PublishAwsReinventErgoPostCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'posts:publish-aws-reinvent-ergo';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Publish or update the breaking December 2026 AWS re:Invent news article covering Amazon Ergo 1.0, Trainium4, Nvidia Vera Rubin EC2 P7, and OpenAI Managed Agents.';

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
                'password' => Hash::make('Tuan2006@'),
                'email_verified_at' => now(),
            ]);
        }

        $category = Category::where('slug', 'ai-coding')->first()
            ?? Category::where('slug', 'ai-news')->first()
            ?? Category::first();

        if (! $category) {
            $category = Category::create([
                'name' => 'AI for Coding',
                'slug' => 'ai-coding',
                'description' => 'AI coding assistants: Cursor, GitHub Copilot, Claude Code, and more',
                'order' => 4,
                'is_active' => true,
            ]);
        }

        $title = 'AWS re:Invent 2026 Bombshell: Amazon Drops 1.1T Open-Weights “Ergo” Coding Model at 400+ Tok/s Alongside Nvidia Vera Rubin & Trainium4';
        $slug = 'aws-reinvent-2026-amazon-ergo-open-weights-coding-model-nvidia-vera-rubin-trainium4';
        $excerpt = 'Live from Las Vegas: AWS unveils Amazon Ergo 1.0—a 1.1-trillion-parameter (55B active) open-weights MoE model hitting 74.2% on DeepSWE at $1/$3 per million tokens—plus EC2 P7 Vera Rubin NVL72 clusters, SRAM-accelerated Trainium3SR, and OpenAI Bedrock Managed Agents.';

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
                'views_count' => $existingPost?->views_count ?? 186,
                'published_at' => $existingPost?->published_at ?? now(),
            ]
        );

        $tagNames = [
            'Open Source',
            'AI Agent',
            'LLM',
            'OpenAI',
            'Claude',
            'Amazon Ergo',
            'AWS re:Invent',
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

        $this->info('Published AWS re:Invent 2026 breaking news article: '.$post->title);
        $this->line('URL: '.route('posts.show', $post->slug));

        return self::SUCCESS;
    }

    /**
     * Copy bundled editorial artwork from public/images/posts into the public storage disk.
     */
    protected function syncEditorialArtwork(): string
    {
        $heroSource = public_path('images/posts/aws-reinvent-ergo-hero.jpg');
        $archSource = public_path('images/posts/aws-reinvent-ergo-architecture.jpg');

        $heroTarget = 'posts/aws-reinvent-ergo-hero.jpg';
        $archTarget = 'posts/content/aws-reinvent-ergo-architecture.jpg';

        if (is_file($heroSource)) {
            Storage::disk('public')->put($heroTarget, (string) file_get_contents($heroSource));
        }

        if (is_file($archSource)) {
            Storage::disk('public')->put($archTarget, (string) file_get_contents($archSource));
        }

        return $heroTarget;
    }

    /**
     * Build the HTML content for the AWS re:Invent 2026 & Amazon Ergo breaking news article.
     */
    protected function buildArticleContent(): string
    {
        return <<<'HTML'
<p>Just 24 hours after Anthropic and OpenAI stunned the AI industry with synchronized calls to pace frontier pretraining, <strong>Amazon Web Services (AWS)</strong> walked onto the keynote stage at <strong>AWS re:Invent 2026 in Las Vegas</strong> (December 1–2, 2026) and detonated a full-stack counteroffensive across open-weights models, custom 3nm silicon, next-generation Nvidia superclusters, and managed enterprise agents.</p>

<p>Headlining the keynote is <strong>Amazon Ergo 1.0</strong>—the debut flagship release from Amazon Frontier Model Research (FMR). Built as a massive <strong>1.1-trillion-parameter sparse Mixture-of-Experts (MoE)</strong> coding and agentic reasoning model with downloadable open weights on Hugging Face, Ergo clocks <strong>over 400 output tokens per second</strong> on Amazon Bedrock while undercutting proprietary frontier APIs at just <strong>$1.00 input / $3.00 output per million tokens</strong>.</p>

<p>Here is our complete technical breakdown of Amazon Ergo’s benchmarks, the new SRAM-powered <strong>Trainium3SR</strong> and <strong>Trainium4</strong> roadmap, general availability of <strong>Nvidia Vera Rubin EC2 P7 UltraServers</strong>, and AWS’s expanded <strong>OpenAI Bedrock Managed Agents</strong> alliance.</p>

<h2 id="amazon-ergo-specs">1. Amazon Ergo 1.0: America’s #1 Open-Weights Coding &amp; Agentic Model</h2>

<p>For the past year, Chinese open-weights labs (led by DeepSeek and Moonshot AI’s Kimi K3.1 Pro) dominated high-capacity open Mixture-of-Experts checkpoints while U.S. hyperscalers kept their trillion-parameter reasoning weights locked behind proprietary APIs. With <strong>Amazon Ergo 1.0</strong>, AWS flips that script directly for enterprise engineering teams:</p>

<ul>
    <li><strong>1.1T Total / 55B Active MoE Architecture:</strong> Ergo routes each token through just <strong>55 billion active parameters</strong> out of 1.1 trillion total parameters, pairing frontier repository comprehension with ultra-lean inference compute.</li>
    <li><strong>1M Context Window &amp; 128K Max Output:</strong> Supports a full <strong>1,000,000-token context window</strong> and up to <strong>128,000 output tokens</strong> per pass for multi-file code generation, legacy migration, and deep log debugging.</li>
    <li><strong>400+ Tokens/Second on AWS Silicon:</strong> Running natively on 3nm AWS Trainium3 clusters, Ergo sustains <strong>400+ output tokens/sec</strong> on Amazon Bedrock—turning multi-minute agentic refactor loops into sub-15-second executions.</li>
    <li><strong>Permissive Commercial Open Weights:</strong> Released in <code>BF16</code>, <code>MXFP8</code>, and <code>MXFP4</code> precision checkpoints on Hugging Face and Amazon SageMaker AI under the <strong>Amazon Ergo Open-Weights License</strong>, allowing enterprises to self-host, fine-tune on proprietary repositories, and deploy air-gapped inside regulated environments.</li>
</ul>

<figure>
    <img src="/images/posts/aws-reinvent-ergo-architecture.jpg" alt="AWS re:Invent 2026 Full-Stack Agentic AI Architecture: Amazon Ergo 1.1T MoE, Trainium4, and Nvidia Vera Rubin EC2 P7">
    <figcaption>Inside AWS re:Invent 2026’s three-layer enterprise offensive: Amazon Ergo 1.0 open-weights MoE, disaggregated Trainium3/Trainium4 custom silicon, and Nvidia Vera Rubin EC2 P7 + OpenAI/Claude managed agent orchestration.</figcaption>
</figure>

<h2 id="ergo-benchmarks-pricing">Benchmarks &amp; Token Economics: Amazon Ergo vs. Proprietary Frontier Rivals</h2>

<p>On autonomous software engineering and enterprise workflow benchmarks published alongside the December 1 launch, Amazon Ergo immediately claims the crown as the <strong>highest-scoring U.S. open-weights coding model</strong>—edging past several closed flagships that cost 5× more per token:</p>

<table>
    <thead>
        <tr>
            <th>Model</th>
            <th>License / Access</th>
            <th>DeepSWE Score</th>
            <th>Context / Max Out</th>
            <th>Standard API Price (Input / Cached / Output)</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Amazon Ergo 1.0 (1.1T / 55B)</strong></td>
            <td><strong>Open-Weights + Bedrock</strong></td>
            <td><strong>74.2%</strong></td>
            <td>1M / 128K</td>
            <td><strong>$1.00 / $0.03 / $3.00</strong> per 1M</td>
        </tr>
        <tr>
            <td><strong>Claude Opus 5.5</strong></td>
            <td>Proprietary API</td>
            <td>74.2%</td>
            <td>1M / 64K+</td>
            <td>Higher proprietary frontier tier</td>
        </tr>
        <tr>
            <td><strong>GPT-6 Astra</strong></td>
            <td>Proprietary API</td>
            <td>74.1%</td>
            <td>1.05M / 128K</td>
            <td>Higher proprietary frontier tier</td>
        </tr>
        <tr>
            <td><strong>Gemini 4 Neon</strong></td>
            <td>Proprietary API</td>
            <td>Frontier Agent Tier</td>
            <td>1M / 1M Long Decode</td>
            <td>$3.00 / $0.15 / $15.00 per 1M</td>
        </tr>
        <tr>
            <td><strong>Kimi K3.1 Pro</strong></td>
            <td>Open-Weights MoE</td>
            <td><strong>77.9%</strong></td>
            <td>1M Context</td>
            <td>Varies by inference provider</td>
        </tr>
    </tbody>
</table>

<p>Beyond hitting <strong>74.2% on DeepSWE</strong> and <strong>70.0 on the independent AutomationBench-AA leaderboard</strong>, Ergo’s <strong>$0.03 per million cached input token</strong> rate (a 97% cache discount) makes continuous repository-indexed CI/CD coding agents dramatically cheaper to run around the clock.</p>

<h2 id="trainium4-vera-rubin">2. Silicon Shakeup: SRAM-Powered Trainium3SR, Trainium4 &amp; Nvidia Vera Rubin EC2 P7</h2>

<p>AWS CEO Matt Garman paired the Ergo model drop with three major datacenter hardware milestones aimed squarely at breaking the inference memory wall:</p>

<ol>
    <li><strong>Disaggregated Inference with Trainium3 + Trainium3SR:</strong> Built on TSMC’s 3nm process with HBM3e memory, standard <strong>Trainium3</strong> chips now team up with <strong>Trainium3SR</strong>—a dedicated SRAM-centric accelerator purpose-built for token decoding. Trainium3 crunches massive 1M-token input prompts (prefill), then hands generation off to Trainium3SR to blast out ultra-low-latency reasoning chains.</li>
    <li><strong>Trainium4 Targets 10× FP4 Compute + Direct On-Premises Sales:</strong> Slated for late-2027 production, <strong>Trainium4</strong> raises performance targets to <strong>10× FP4 compute</strong>, <strong>5× memory bandwidth</strong>, and <strong>2× power efficiency</strong> over Trainium3—complete with <strong>NVIDIA NVLink Fusion</strong> support for mixed ASIC-GPU racks. Even more surprising: Amazon announced it will sell Trainium servers <em>directly to corporate buyers</em> for private on-prem data centers starting late 2027.</li>
    <li><strong>Nvidia Vera Rubin Hits General Availability on EC2 P7:</strong> For teams standardized on CUDA, AWS launched general availability of <strong>Amazon EC2 P7-VeraRubin UltraServers</strong> uniting <strong>72 Nvidia Rubin GPUs</strong> in a single NVLink domain (delivering up to 2.5× faster inference than prior-gen Blackwell systems), backed by a commitment to deploy <strong>2 million additional Nvidia GPUs</strong> across 2027–2028.</li>
</ol>

<blockquote>
    “Enterprises don’t want to choose between open-weights sovereignty and frontier reasoning speed. Pairing a 55B-active MoE like Amazon Ergo with disaggregated SRAM decoding changes the unit economics of 24/7 autonomous software engineering.”
</blockquote>

<h2 id="openai-claude-bedrock-agents">3. OpenAI Joins Anthropic Deep Inside Amazon Bedrock Managed Agents</h2>

<p>In arguably the most pragmatic enterprise cloud twist of 2026, AWS deepened its multi-lab neutrality by expanding partnerships with <em>both</em> OpenAI and Anthropic simultaneously:</p>

<ul>
    <li><strong>Amazon Bedrock Managed Agents for OpenAI:</strong> Built on an AWS-native adaptation of OpenAI’s Agents API, enterprises can now run stateful, multi-step OpenAI models (including specialized <code>GPT-6-Cyber</code> defensive security models) directly inside their AWS VPC perimeter—governed by native AWS IAM roles, durable session state, and <strong>Model Context Protocol (MCP)</strong> tool connectors. AWS and OpenAI are even co-deploying <strong>Forward Deployed Engineers (FDEs)</strong> into Fortune 500 environments.</li>
    <li><strong>Bedrock AgentCore + AWS Greenlight Deterministic Guardrails:</strong> Alongside Anthropic’s Claude lineup on Bedrock AgentCore, AWS unveiled <strong>AWS Greenlight</strong>—an automated formal-reasoning guardrail service that translates plain-English corporate compliance policies into mathematical verification checks, blocking rogue agent actions before an API call or database write ever executes.</li>
    <li><strong>$100M Amazon Discovery Labs:</strong> Rounding out the keynote, AWS committed up to <strong>$100 million</strong> in partnership with Lila Sciences to build autonomous active-learning laboratories for materials science and clean-energy discovery.</li>
</ul>

<h2 id="takeaway">Bottom Line: Why AWS re:Invent 2026 Reshapes the 2027 AI Playbook</h2>

<p>While pure-play AI labs spend December debating statutory pretraining speed limits, AWS just handed CTOs and developer teams an immediately actionable blueprint: <strong>downloadable 1.1T open weights (`Amazon Ergo 1.0`) at $1/$3 token economics</strong>, 400+ token/sec SRAM-accelerated inference, Vera Rubin NVL72 superclusters, and mathematically verified guardrails (`AWS Greenlight`) running OpenAI, Claude, and Ergo side by side under one enterprise roof.</p>
HTML;
    }
}
