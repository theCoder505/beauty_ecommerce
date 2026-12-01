<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\HeroSlide;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class HeroCarouselAndLandingPageTest extends TestCase
{
    use RefreshDatabase;

    protected function createAdmin(): Admin
    {
        return Admin::create([
            'name' => 'Admin Test',
            'email' => 'admin@beautyecom.test',
            'password' => Hash::make('secret123'),
        ]);
    }

    public function test_landing_page_renders_hero_section_and_carousel(): void
    {
        HeroSlide::create([
            'badge_text' => '✦ Radiate Confidence Every Day',
            'title' => 'Beauty & Wellness for a Better You',
            'subtitle' => 'Discover premium health & beauty products for healthy skin, hair & body.',
            'primary_button_text' => 'Shop Now',
            'primary_button_url' => '/shop',
            'secondary_button_text' => 'Explore Categories',
            'secondary_button_url' => '#categories',
            'image' => 'hero-slides/slide-1.jpg',
            'floating_badge_text' => '100% Original Products',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Radiate Confidence Every Day');
        $response->assertSee('Beauty &amp; Wellness for a Better You', false);
        $response->assertSee('Discover premium health &amp; beauty products', false);
        $response->assertSee('Shop Now');
        $response->assertSee('Explore Categories');
        $response->assertSee('100% Original');
        $response->assertSee('Expert Approved');
        $response->assertSee('Fast Delivery');
        $response->assertSee('Easy Returns');
        $response->assertSee('Shop by Category');
        $response->assertSee('Best Sellers');
        $response->assertSee('Secure Payments');
        $response->assertSee('storage/hero-slides/slide-1.jpg');
    }

    public function test_header_renders_dynamic_site_logo_from_settings(): void
    {
        \App\Models\Setting::updateOrCreate(
            ['key' => 'site_logo'],
            ['value' => 'settings/custom-brand-logo.png', 'is_encrypted' => false, 'group' => 'general']
        );
        \Illuminate\Support\Facades\Cache::forget('app_settings');

        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertSee('storage/settings/custom-brand-logo.png');
        $response->assertDontSee('Health &amp; Beauty</span>', false);
    }

    public function test_admin_can_update_hero_image_in_settings(): void
    {
        $admin = $this->createAdmin();
        \Illuminate\Support\Facades\Storage::fake('public');

        $file = \Illuminate\Http\UploadedFile::fake()->image('custom-hero.png', 800, 800);

        $response = $this->actingAs($admin, 'admin')->post(route('admin.settings.update'), [
            'hero_image' => $file,
        ]);

        $response->assertRedirect();
        \Illuminate\Support\Facades\Cache::forget('app_settings');
        $setting = \App\Models\Setting::where('key', 'hero_image')->first();
        $this->assertNotNull($setting);
        $this->assertNotEmpty($setting->value);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($setting->value);

        // Verify storefront displays custom hero image from settings
        $homeResponse = $this->get(route('home'));
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('storage/' . $setting->value);
    }

    public function test_settings_and_hero_slides_support_avif_upload(): void
    {
        $admin = $this->createAdmin();
        \Illuminate\Support\Facades\Storage::fake('public');

        // Test AVIF site_logo upload in settings
        $logoAvif = \Illuminate\Http\UploadedFile::fake()->create('logo.avif', 500, 'image/avif');
        $heroAvif = \Illuminate\Http\UploadedFile::fake()->create('hero.avif', 1200, 'image/avif');

        $resSettings = $this->actingAs($admin, 'admin')->post(route('admin.settings.update'), [
            'site_logo' => $logoAvif,
            'hero_image' => $heroAvif,
        ]);
        $resSettings->assertSessionHasNoErrors();

        // Verify settings page displays supported accept types
        $settingsPage = $this->actingAs($admin, 'admin')->get(route('admin.settings.index'));
        $settingsPage->assertOk();
        $settingsPage->assertSee('.avif', false);

        // Test AVIF upload in hero carousel
        $slideAvif = \Illuminate\Http\UploadedFile::fake()->create('slide.avif', 800, 'image/avif');
        $resSlide = $this->actingAs($admin, 'admin')->post(route('admin.hero-slides.store'), [
            'title' => 'AVIF Hero Slide',
            'image_file' => $slideAvif,
        ]);
        $resSlide->assertSessionHasNoErrors();
        $this->assertDatabaseHas('hero_slides', ['title' => 'AVIF Hero Slide']);

        // Verify hero slides create page displays supported accept types
        $slideCreatePage = $this->actingAs($admin, 'admin')->get(route('admin.hero-slides.create'));
        $slideCreatePage->assertOk();
        $slideCreatePage->assertSee('.avif', false);
    }

    public function test_admin_can_view_hero_slides_list(): void
    {
        $admin = $this->createAdmin();

        HeroSlide::create([
            'title' => 'First Slide Title',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin, 'admin')->get(route('admin.hero-slides.index'));

        $response->assertStatus(200);
        $response->assertSee('Landing Page Hero Carousel');
        $response->assertSee('First Slide Title');
    }

    public function test_admin_can_create_new_hero_slide(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin, 'admin')->post(route('admin.hero-slides.store'), [
            'badge_text' => '✦ Natural Radiance',
            'title' => 'Pure Organic Skincare',
            'subtitle' => 'Handcrafted with organic botanicals for glowing skin.',
            'primary_button_text' => 'Shop Now',
            'primary_button_url' => '/shop',
            'secondary_button_text' => 'Explore',
            'secondary_button_url' => '#categories',
            'floating_badge_text' => '100% Vegan',
            'sort_order' => 2,
            'is_active' => 1,
        ]);

        $response->assertRedirect(route('admin.hero-slides.index'));
        $this->assertDatabaseHas('hero_slides', [
            'title' => 'Pure Organic Skincare',
            'badge_text' => '✦ Natural Radiance',
        ]);
    }

    public function test_admin_can_update_hero_slide(): void
    {
        $admin = $this->createAdmin();

        $slide = HeroSlide::create([
            'title' => 'Old Title',
            'subtitle' => 'Old Subtitle',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin, 'admin')->put(route('admin.hero-slides.update', $slide), [
            'title' => 'Updated Glorious Title',
            'subtitle' => 'Updated Subtitle Text',
            'primary_button_text' => 'Shop Collection',
            'primary_button_url' => '/shop',
            'sort_order' => 5,
            'is_active' => 1,
        ]);

        $response->assertRedirect(route('admin.hero-slides.index'));
        $this->assertDatabaseHas('hero_slides', [
            'id' => $slide->id,
            'title' => 'Updated Glorious Title',
            'sort_order' => 5,
        ]);
    }

    public function test_admin_cannot_delete_when_only_one_item_exists(): void
    {
        $admin = $this->createAdmin();

        $onlySlide = HeroSlide::create([
            'title' => 'The Sole Slide',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->assertEquals(1, HeroSlide::count());

        $response = $this->actingAs($admin, 'admin')->delete(route('admin.hero-slides.destroy', $onlySlide));

        $response->assertRedirect(route('admin.hero-slides.index'));
        $response->assertSessionHas('error');
        $this->assertEquals(1, HeroSlide::count());
        $this->assertDatabaseHas('hero_slides', ['id' => $onlySlide->id]);
    }

    public function test_admin_can_delete_when_multiple_items_exist(): void
    {
        $admin = $this->createAdmin();

        $slide1 = HeroSlide::create(['title' => 'Slide One', 'sort_order' => 1]);
        $slide2 = HeroSlide::create(['title' => 'Slide Two', 'sort_order' => 2]);

        $this->assertEquals(2, HeroSlide::count());

        $response = $this->actingAs($admin, 'admin')->delete(route('admin.hero-slides.destroy', $slide2));

        $response->assertRedirect(route('admin.hero-slides.index'));
        $response->assertSessionHas('success');
        $this->assertEquals(1, HeroSlide::count());
        $this->assertDatabaseMissing('hero_slides', ['id' => $slide2->id]);
        $this->assertDatabaseHas('hero_slides', ['id' => $slide1->id]);
    }

    public function test_admin_can_toggle_hero_slide_status(): void
    {
        $admin = $this->createAdmin();

        $slide = HeroSlide::create([
            'title' => 'Toggled Slide',
            'is_active' => true,
        ]);

        $this->actingAs($admin, 'admin')->post(route('admin.hero-slides.toggle', $slide));
        $this->assertFalse($slide->fresh()->is_active);

        $this->actingAs($admin, 'admin')->post(route('admin.hero-slides.toggle', $slide));
        $this->assertTrue($slide->fresh()->is_active);
    }

    public function test_homepage_renders_dynamic_categories_and_best_sellers(): void
    {
        $category = \App\Models\Category::create([
            'name' => 'Organic Skincare',
            'slug' => 'organic-skincare',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $product = \App\Models\Product::create([
            'category_id' => $category->id,
            'name' => 'Rosewater Hydrating Toner',
            'slug' => 'rosewater-hydrating-toner',
            'sku' => 'ROSE-01',
            'price' => 24.50,
            'stock' => 15,
            'is_active' => true,
        ]);

        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertSee('Organic Skincare');
        $response->assertSee('Rosewater Hydrating Toner');
        $response->assertSee(route('shop.category', 'organic-skincare'));
        $response->assertSee(route('products.show', 'rosewater-hydrating-toner'));
    }

    public function test_multiple_hero_slides_render_full_width_sliding_track(): void
    {
        HeroSlide::create([
            'badge_text' => 'First Slide Badge',
            'title' => 'First Slide Title',
            'subtitle' => 'First slide subtitle.',
            'image' => 'hero-slides/slide-one.jpg',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        HeroSlide::create([
            'badge_text' => 'Second Slide Badge',
            'title' => 'Second Slide Title',
            'subtitle' => 'Second slide subtitle.',
            'image' => 'hero-slides/slide-two.jpg',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertSee('First Slide Title');
        $response->assertSee('Second Slide Title');
        $response->assertSee('translate3d(-', false);
        $response->assertSee('onTransitionEnd($event)', false);
        $response->assertSee('Previous slide');
        $response->assertSee('Next slide');
    }

    public function test_admin_can_update_contact_background_image_in_settings_and_render_on_home_and_contact(): void
    {
        $admin = $this->createAdmin();
        \Illuminate\Support\Facades\Storage::fake('public');

        $file = \Illuminate\Http\UploadedFile::fake()->create('contact-bg.avif', 150, 'image/avif');

        $response = $this->actingAs($admin, 'admin')->post(route('admin.settings.update'), [
            'contact_bg_image' => $file,
        ]);

        $response->assertRedirect();
        \Illuminate\Support\Facades\Cache::forget('app_settings');
        $setting = \App\Models\Setting::where('key', 'contact_bg_image')->first();
        $this->assertNotNull($setting);
        $this->assertNotEmpty($setting->value);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($setting->value);

        // Verify both homepage contact section and dedicated contact page use the custom background image with parallax & translucent glass divs
        $homeResponse = $this->get(route('home'));
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('id="contact-section"', false);
        $homeResponse->assertSee('ad-parallax-bg', false);
        $homeResponse->assertSee('bg-black/65', false);
        $homeResponse->assertSee('bg-white/15 backdrop-blur-md', false);
        $homeResponse->assertSee('storage/' . $setting->value);

        $contactResponse = $this->get(route('contact'));
        $contactResponse->assertStatus(200);
        $contactResponse->assertSee('ad-parallax-bg', false);
        $contactResponse->assertSee('bg-black/65', false);
        $contactResponse->assertSee('bg-white/15 backdrop-blur-md', false);
        $contactResponse->assertSee('storage/' . $setting->value);
    }
}
