<?php

use App\Http\Controllers\Admin\AdminAchievementController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminBlogController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminDisclosureController;
use App\Http\Controllers\Admin\AdminFooterController;
use App\Http\Controllers\Admin\AdminGalleryController;
use App\Http\Controllers\Admin\AdminHomeController;
use App\Http\Controllers\Admin\AdminPageContentController;
use App\Http\Controllers\Admin\AdminPopupController;
use App\Http\Controllers\Admin\SuperAdminBlogController;
use App\Http\Controllers\Admin\SuperAdminController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/academics', [PageController::class, 'academics'])->name('academics');
Route::get('/skill-development', [PageController::class, 'skillDevelopment'])->name('skill-development');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [PageController::class, 'blogShow'])->name('blog.show');
Route::get('/achievements', [PageController::class, 'achievements'])->name('achievements');
Route::get('/achievements/{slug}', [PageController::class, 'achievementShow'])->name('achievements.show');
Route::get('/admissions', [PageController::class, 'admissions'])->name('admissions');
Route::get('/enquire', [PageController::class, 'enquire'])->name('enquire');
Route::get('/disclosure', [PageController::class, 'disclosure'])->name('disclosure');
Route::get('/disclosures', [PageController::class, 'disclosure'])->name('disclosures');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/privacy-policy', [PageController::class, 'privacyPolicy'])->name('privacy-policy');
Route::get('/terms-and-conditions', [PageController::class, 'terms'])->name('terms-and-conditions');
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');
Route::post('/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::get('/super', [SuperAdminController::class, 'index'])->name('super.index');
        Route::post('/super/switch-campus', [SuperAdminController::class, 'switchCampus'])->name('super.switch');
        Route::post('/super/campuses', [SuperAdminController::class, 'storeCampus'])->name('super.campuses.store');
        Route::post('/super/campuses/{campus}/toggle', [SuperAdminController::class, 'toggleCampus'])->name('super.campuses.toggle');
        Route::post('/super/admins', [SuperAdminController::class, 'storeCampusAdmin'])->name('super.admins.store');
        Route::delete('/super/admins/{user}', [SuperAdminController::class, 'destroyCampusAdmin'])->name('super.admins.destroy');
        Route::post('/super/messages', [SuperAdminController::class, 'sendMessage'])->name('super.messages.store');
        Route::post('/super/monday-reminders', [SuperAdminController::class, 'triggerMondayReminders'])->name('super.monday-reminders');
        Route::get('/super/blogs', [SuperAdminBlogController::class, 'index'])->name('super.blogs');
        Route::post('/super/blogs/{blogPost}/approve', [SuperAdminBlogController::class, 'approve'])->name('super.blogs.approve');
        Route::post('/super/blogs/{blogPost}/update', [SuperAdminBlogController::class, 'update'])->name('super.blogs.update');
        Route::post('/super/blogs/{blogPost}/reject', [SuperAdminBlogController::class, 'reject'])->name('super.blogs.reject');

        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/home-builder', [AdminHomeController::class, 'index'])->name('home-builder');
        Route::post('/home-builder/banners', [AdminHomeController::class, 'storeBanner'])->name('home-builder.banners.store');
        Route::delete('/home-builder/banners/{campusBanner}', [AdminHomeController::class, 'destroyBanner'])->name('home-builder.banners.destroy');
        Route::post('/home-builder/settings', [AdminHomeController::class, 'updateSettings'])->name('home-builder.settings');

        Route::get('/pages', [AdminPageContentController::class, 'index'])->name('pages');
        Route::post('/pages', [AdminPageContentController::class, 'update'])->name('pages.update');

        Route::get('/blog', [AdminBlogController::class, 'index'])->name('blog');
        Route::post('/blog', [AdminBlogController::class, 'store'])->name('blog.store');
        Route::delete('/blog/{blogPost}', [AdminBlogController::class, 'destroy'])->name('blog.destroy');

        Route::post('/messages/{adminMessage}/read', [AdminDashboardController::class, 'markMessageRead'])->name('messages.read');

        Route::get('/achievements', [AdminAchievementController::class, 'index'])->name('achievements');
        Route::post('/achievements', [AdminAchievementController::class, 'store'])->name('achievements.store');
        Route::delete('/achievements/{achievement}', [AdminAchievementController::class, 'destroy'])->name('achievements.destroy');

        Route::get('/disclosure', [AdminDisclosureController::class, 'index'])->name('disclosure');
        Route::post('/disclosure/{disclosureItem}', [AdminDisclosureController::class, 'update'])->name('disclosure.update');
        Route::delete('/disclosure/{disclosureItem}/document', [AdminDisclosureController::class, 'removeDocument'])->name('disclosure.remove-document');

        Route::get('/gallery', [AdminGalleryController::class, 'index'])->name('gallery');
        Route::post('/gallery', [AdminGalleryController::class, 'store'])->name('gallery.store');
        Route::delete('/gallery/{galleryItem}', [AdminGalleryController::class, 'destroy'])->name('gallery.destroy');

        Route::get('/footer', [AdminFooterController::class, 'edit'])->name('footer');
        Route::post('/footer', [AdminFooterController::class, 'update'])->name('footer.update');

        Route::get('/popups', [AdminPopupController::class, 'index'])->name('popups');
        Route::post('/popups', [AdminPopupController::class, 'store'])->name('popups.store');
        Route::post('/popups/{eventPopup}/activate', [AdminPopupController::class, 'activate'])->name('popups.activate');
        Route::post('/popups/{eventPopup}/deactivate', [AdminPopupController::class, 'deactivate'])->name('popups.deactivate');
        Route::delete('/popups/{eventPopup}', [AdminPopupController::class, 'destroy'])->name('popups.destroy');
    });
});
