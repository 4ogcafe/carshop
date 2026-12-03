<?php

use App\Http\Controllers\Admin\SalesReportController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\LlmsController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CompareController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FavoritesController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\StockAlertController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/ja');
Route::get('/storage/{path}', function (string $path) {
    abort_if(str_contains($path, '..'), 404);

    return redirect('/media/'.$path, 301);
})->where('path', '.*');
Route::get('/sitemap.xml', [SitemapController::class, 'index']);
Route::get('/llms.txt', [LlmsController::class, 'index']);
Route::get('/robots.txt', function () {
    $body = implode("\n", [
        'User-agent: *',
        'Disallow: /admin',
        'Disallow: /ja/favorites',
        'Disallow: /en/favorites',
        'Disallow: /ja/compare',
        'Disallow: /en/compare',
        '',
        'Sitemap: '.url('/sitemap.xml'),
        '',
    ]);

    return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
});

Route::middleware(['auth'])->prefix('admin/sales-report')->name('admin.sales-report.')->group(function () {
    Route::get('/export', [SalesReportController::class, 'exportCsv'])->name('export');
    Route::get('/print', [SalesReportController::class, 'print'])->name('print');
});

Route::prefix('{locale}')
    ->where(['locale' => 'ja|en'])
    ->middleware([SetLocale::class])
    ->group(function () {
        Route::get('/',                         HomeController::class)->name('home');
        Route::get('/cars',                     [CarController::class, 'index'])->name('cars.index');
        Route::get('/cars/{car}',               [CarController::class, 'show'])->name('cars.show');
        Route::get('/cars/{car}/history',       [CarController::class, 'history'])->name('cars.history');
        Route::post('/cars/{car}/inquire',      [InquiryController::class, 'store'])->middleware('throttle:public-forms')->name('cars.inquire');
        Route::get('/favorites',                [FavoritesController::class, 'index'])->name('favorites');
        Route::get('/compare',                  [CompareController::class, 'index'])->name('compare');
        Route::get('/contact',                  [ContactController::class, 'index'])->name('contact');
        Route::post('/contact',                 [ContactController::class, 'store'])->middleware('throttle:public-forms')->name('contact.store');
        Route::get('/blog',                     [BlogController::class, 'index'])->name('blog.index');
        Route::get('/blog/{post:slug}',         [BlogController::class, 'show'])->name('blog.show');
        Route::get('/pages/{page:slug}',        [PageController::class, 'show'])->name('pages.show');
        Route::post('/stock-alert',             [StockAlertController::class, 'store'])->middleware('throttle:public-forms')->name('stock-alert.store');
    });
