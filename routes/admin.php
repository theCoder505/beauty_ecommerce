<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin;

// Admin Auth
Route::middleware('admin.guest')->group(function () {
    Route::get('/login', [Admin\AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [Admin\AuthController::class, 'login'])->name('login.post');
});

Route::middleware('admin')->group(function () {
    Route::post('/logout', [Admin\AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', fn () => redirect()->route('admin.dashboard'));

    // Profile
    Route::get('/profile', [Admin\ProfileController::class, 'show'])->name('profile');
    Route::post('/profile', [Admin\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/change-password/otp', [Admin\ProfileController::class, 'sendChangeOtp'])->name('profile.send-otp');
    Route::post('/profile/change-password/verify', [Admin\ProfileController::class, 'verifyAndChange'])->name('profile.verify-change');
    Route::post('/profile/change-email/otp', [Admin\ProfileController::class, 'sendChangeEmailOtp'])->name('profile.send-email-otp');
    Route::post('/profile/change-email/verify', [Admin\ProfileController::class, 'verifyAndChangeEmail'])->name('profile.verify-email');
    Route::post('/profile/resend-otp', [Admin\ProfileController::class, 'resendOtp'])->name('profile.resend-otp');

    // Hero Carousel
    Route::resource('hero-slides', Admin\HeroSlideController::class);
    Route::post('/hero-slides/{hero_slide}/toggle', [Admin\HeroSlideController::class, 'toggle'])->name('hero-slides.toggle');

    // Homepage Advertisements
    Route::get('advertisements', [Admin\AdvertisementController::class, 'index'])->name('advertisements.index');
    Route::post('advertisements', [Admin\AdvertisementController::class, 'update'])->name('advertisements.update');

    // Categories
    Route::resource('categories', Admin\CategoryController::class);

    // Products
    Route::resource('products', Admin\ProductController::class);
    Route::patch('/products/{product}/stock', [Admin\ProductController::class, 'updateStock'])->name('products.update-stock');
    Route::delete('/products/{product}/images/{image}', [Admin\ProductController::class, 'deleteImage'])->name('products.delete-image');

    // Orders
    Route::get('/orders', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/status', [Admin\OrderController::class, 'changeStatus'])->name('orders.change-status');
    Route::post('/orders/{order}/cancel-notice', [Admin\OrderController::class, 'cancelWithNotice'])->name('orders.cancel-notice');
    Route::post('/orders/{order}/payment/verify', [Admin\OrderController::class, 'verifyPayment'])->name('orders.verify-payment');
    Route::post('/orders/{order}/payment/reject', [Admin\OrderController::class, 'rejectPayment'])->name('orders.reject-payment');

    // Returns & Refunds (Req 3)
    Route::get('/returns-refunds', [Admin\ReturnRefundController::class, 'index'])->name('returns.index');
    Route::post('/returns-refunds/{order}/approve', [Admin\ReturnRefundController::class, 'approve'])->name('returns.approve');
    Route::post('/returns-refunds/{order}/reject', [Admin\ReturnRefundController::class, 'reject'])->name('returns.reject');

    // Profit & Loss Report (Req 4)
    Route::get('/reports/profit-loss', [Admin\ReportController::class, 'profitLoss'])->name('reports.profit-loss');
    Route::get('/reports/profit-loss/export', [Admin\ReportController::class, 'exportProfitLoss'])->name('reports.profit-loss.export');

    // Daily Costs & Inventory Costs with P&L
    Route::get('/daily-costs', [Admin\DailyCostController::class, 'index'])->name('daily-costs.index');
    Route::post('/daily-costs', [Admin\DailyCostController::class, 'store'])->name('daily-costs.store');
    Route::put('/daily-costs/{daily_cost}', [Admin\DailyCostController::class, 'update'])->name('daily-costs.update');
    Route::delete('/daily-costs/{daily_cost}', [Admin\DailyCostController::class, 'destroy'])->name('daily-costs.destroy');
    Route::get('/daily-costs/export', [Admin\DailyCostController::class, 'export'])->name('daily-costs.export');

    // Promo Codes / Coupons
    Route::resource('promo-codes', Admin\PromoCodeController::class);
    Route::post('/promo-codes/{promo_code}/toggle', [Admin\PromoCodeController::class, 'toggle'])->name('promo-codes.toggle');

    // Offers & Special Offers
    Route::resource('offers', Admin\OfferController::class)->except(['show']);
    Route::post('/offers/{offer}/toggle', [Admin\OfferController::class, 'toggle'])->name('offers.toggle');

    // Reviews
    Route::get('/reviews', [Admin\ReviewController::class, 'index'])->name('reviews.index');
    Route::post('/reviews/{review}/approve', [Admin\ReviewController::class, 'approve'])->name('reviews.approve');
    Route::post('/reviews/{review}/hide', [Admin\ReviewController::class, 'hide'])->name('reviews.hide');
    Route::delete('/reviews/{review}', [Admin\ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Product Questions (Q&A)
    Route::get('/questions', [Admin\ProductQuestionController::class, 'index'])->name('questions.index');
    Route::post('/questions/{question}/answer', [Admin\ProductQuestionController::class, 'answer'])->name('questions.answer');
    Route::post('/questions/{question}/hide', [Admin\ProductQuestionController::class, 'hide'])->name('questions.hide');
    Route::post('/questions/{question}/show', [Admin\ProductQuestionController::class, 'show'])->name('questions.show');
    Route::delete('/questions/{question}', [Admin\ProductQuestionController::class, 'destroy'])->name('questions.destroy');

    // Blog
    Route::resource('blog-categories', Admin\BlogCategoryController::class);
    Route::resource('blog-posts', Admin\BlogPostController::class);
    Route::get('/blog-comments', [Admin\BlogCommentController::class, 'index'])->name('blog-comments.index');
    Route::post('/blog-comments/bulk-delete', [Admin\BlogCommentController::class, 'bulkDelete'])->name('blog-comments.bulk-delete');
    Route::post('/blog-comments/{comment}/approve', [Admin\BlogCommentController::class, 'approve'])->name('blog-comments.approve');
    Route::post('/blog-comments/{comment}/hide', [Admin\BlogCommentController::class, 'hide'])->name('blog-comments.hide');
    Route::delete('/blog-comments/{comment}', [Admin\BlogCommentController::class, 'destroy'])->name('blog-comments.destroy');

    // Settings
    Route::get('/settings', [Admin\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [Admin\SettingController::class, 'update'])->name('settings.update');

    // RichTextEditor Media Upload
    Route::post('/editor/upload-image', [Admin\EditorImageUploadController::class, 'upload'])->name('editor.upload-image');

    // Terms & Conditions and Privacy Policy Dedicated Admin Pages
    Route::get('/terms-and-conditions', [Admin\LegalPageController::class, 'editTerms'])->name('terms.edit');
    Route::post('/terms-and-conditions', [Admin\LegalPageController::class, 'updateTerms'])->name('terms.update');
    Route::get('/privacy-policy', [Admin\LegalPageController::class, 'editPrivacy'])->name('privacy.edit');
    Route::post('/privacy-policy', [Admin\LegalPageController::class, 'updatePrivacy'])->name('privacy.update');

    // Newsletter subscribers
    Route::get('/subscribers', [Admin\SubscriberController::class, 'index'])->name('subscribers.index');
    Route::post('/subscribers/bulk-delete', [Admin\SubscriberController::class, 'bulkDelete'])->name('subscribers.bulk-delete');
    Route::delete('/subscribers/{subscriber}', [Admin\SubscriberController::class, 'destroy'])->name('subscribers.destroy');

    // Visitor activity logs
    Route::delete('/visitor-logs/{visit}', [Admin\DashboardController::class, 'destroyVisitorLog'])->name('visitor-logs.destroy');
    Route::post('/visitor-logs/bulk-delete', [Admin\DashboardController::class, 'bulkDeleteVisitorLogs'])->name('visitor-logs.bulk-delete');

    // Users Management
    Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [Admin\UserController::class, 'show'])->name('users.show');
    Route::post('/users/{user}/toggle-block', [Admin\UserController::class, 'toggleBlock'])->name('users.toggle-block');
    Route::delete('/users/{user}', [Admin\UserController::class, 'destroy'])->name('users.destroy');

    // FAQs Management
    Route::get('/faqs', [Admin\FaqController::class, 'index'])->name('faqs.index');
    Route::post('/faqs', [Admin\FaqController::class, 'store'])->name('faqs.store');
    Route::put('/faqs/{faq}', [Admin\FaqController::class, 'update'])->name('faqs.update');
    Route::post('/faqs/{faq}/toggle', [Admin\FaqController::class, 'toggle'])->name('faqs.toggle');
    Route::delete('/faqs/{faq}', [Admin\FaqController::class, 'destroy'])->name('faqs.destroy');

    // Contact Inquiries Management
    Route::get('/contact-messages', [Admin\ContactMessageController::class, 'index'])->name('contact-messages.index');
    Route::get('/contact-messages/{contact_message}', [Admin\ContactMessageController::class, 'show'])->name('contact-messages.show');
    Route::post('/contact-messages/{contact_message}/reply', [Admin\ContactMessageController::class, 'reply'])->name('contact-messages.reply');
    Route::delete('/contact-messages/{contact_message}', [Admin\ContactMessageController::class, 'destroy'])->name('contact-messages.destroy');

    // Notifications
    Route::get('/notifications/feed', [Admin\NotificationController::class, 'feed'])->name('notifications.feed');
    Route::get('/notifications', [Admin\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/mark-all-read', [Admin\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::post('/notifications/{id}/read', [Admin\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::delete('/notifications/clear', [Admin\NotificationController::class, 'clear'])->name('notifications.clear');
    Route::delete('/notifications/{id}', [Admin\NotificationController::class, 'destroy'])->name('notifications.destroy');
});

