<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DealController as AdminDealController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\TagController as AdminTagController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DealController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SpotlightController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - AI Hub Insider
|--------------------------------------------------------------------------
*/

// === DEDICATED AI REVIEW SUBDOMAINS (KEPT LIVE FOR ADS — CANONICAL & NOINDEX TO /reviews/*) ===
// - aiapplyreview.aihubinsider.com  -> canonical: /reviews/aiapply
// - anarareview.aihubinsider.com    -> canonical: /reviews/anara
// - typelessreview.aihubinsider.com -> canonical: /reviews/typeless
// - meshyreview.aihubinsider.com    -> canonical: /reviews/meshy
Route::domain('aiapplyreview.{base_domain}')
    ->where(['base_domain' => '.+'])
    ->group(function () {
        Route::get('/', [SpotlightController::class, 'iapply'])->name('spotlights.subdomain.iapply');
    });

Route::domain('anarareview.{base_domain}')
    ->where(['base_domain' => '.+'])
    ->group(function () {
        Route::get('/', [SpotlightController::class, 'anara'])->name('spotlights.subdomain.anara');
    });

Route::domain('typelessreview.{base_domain}')
    ->where(['base_domain' => '.+'])
    ->group(function () {
        Route::get('/', [SpotlightController::class, 'typeless'])->name('spotlights.subdomain.typeless');
    });

Route::domain('meshyreview.{base_domain}')
    ->where(['base_domain' => '.+'])
    ->group(function () {
        Route::get('/', [SpotlightController::class, 'meshy'])->name('spotlights.subdomain.meshy');
    });

// Alias Subdomains (kept active for ad/direct traffic, canonicalized to /reviews/*)
Route::domain('{alias}.{base_domain}')
    ->where(['alias' => 'iapplyreview|aiapply|iapply', 'base_domain' => '.+'])
    ->group(function () {
        Route::get('/', [SpotlightController::class, 'iapply'])->name('spotlights.alias.iapply');
    });

Route::domain('anara.{base_domain}')
    ->where(['base_domain' => '.+'])
    ->group(function () {
        Route::get('/', [SpotlightController::class, 'anara'])->name('spotlights.alias.anara');
    });

Route::domain('typeless.{base_domain}')
    ->where(['base_domain' => '.+'])
    ->group(function () {
        Route::get('/', [SpotlightController::class, 'typeless'])->name('spotlights.alias.typeless');
    });

Route::domain('meshy.{base_domain}')
    ->where(['base_domain' => '.+'])
    ->group(function () {
        Route::get('/', [SpotlightController::class, 'meshy'])->name('spotlights.alias.meshy');
    });

// === TRANG CÔNG KHAI (PUBLIC CLIENT ROUTES - ENGLISH URLS) ===

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Articles / Posts
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{slug}', [PostController::class, 'show'])->name('posts.show');

// Canonical AI Spotlight Review Pages (Primary SEO URLs under /reviews/*)
Route::prefix('reviews')->group(function () {
    Route::get('/aiapply', [SpotlightController::class, 'iapply'])->name('spotlights.iapply');
    Route::permanentRedirect('/iapply', '/reviews/aiapply');
    Route::get('/anara', [SpotlightController::class, 'anara'])->name('spotlights.anara');
    Route::get('/typeless', [SpotlightController::class, 'typeless'])->name('spotlights.typeless');
    Route::get('/meshy', [SpotlightController::class, 'meshy'])->name('spotlights.meshy');
});

// Legacy /ai/* paths permanently 301-redirected to canonical /reviews/*
Route::prefix('ai')->group(function () {
    Route::permanentRedirect('/iapply', '/reviews/aiapply')->name('spotlights.path.iapply');
    Route::permanentRedirect('/aiapply', '/reviews/aiapply')->name('spotlights.path.aiapply');
    Route::permanentRedirect('/anara', '/reviews/anara')->name('spotlights.path.anara');
    Route::permanentRedirect('/typeless', '/reviews/typeless')->name('spotlights.path.typeless');
    Route::permanentRedirect('/meshy', '/reviews/meshy')->name('spotlights.path.meshy');
});

// Deals & Affiliate AI
Route::get('/deals', [DealController::class, 'index'])->name('deals.index');
Route::get('/deals/{deal}/go', [DealController::class, 'go'])->name('deals.go');

// Categories
Route::get('/categories/{slug}', [CategoryController::class, 'show'])->name('categories.show');

// Tags
Route::get('/tags/{slug}', [TagController::class, 'show'])->name('tags.show');

// Static Pages & Sitemap
Route::get('/pages/{slug}', [PageController::class, 'show'])->name('pages.show');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Feeds & AI-answer-engine discovery (GEO)
Route::get('/feed.xml', [FeedController::class, 'rss'])->name('feed');
Route::get('/llms.txt', [FeedController::class, 'llms'])->name('llms');

// Newsletter Subscription
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

// === XÁC THỰC (AUTH) ===
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// === ADMIN PANEL (yêu cầu đăng nhập) ===

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Upload ảnh trong nội dung bài viết (WYSIWYG editor)
    Route::post('posts/upload-image', [AdminPostController::class, 'uploadImage'])->name('posts.upload-image');

    // Quản lý bài viết
    Route::resource('posts', AdminPostController::class);

    // Quản lý Deals
    Route::resource('deals', AdminDealController::class)->except(['show']);

    // Quản lý danh mục
    Route::resource('categories', AdminCategoryController::class);

    // Quản lý thẻ Tags nhanh từ trang bài viết (AJAX)
    Route::post('tags', [AdminTagController::class, 'store'])->name('tags.store');
    Route::delete('tags/{tag}', [AdminTagController::class, 'destroy'])->name('tags.destroy');
});
