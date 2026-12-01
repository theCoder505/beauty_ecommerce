<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdvertisementTest extends TestCase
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

    public function test_admin_can_view_advertisements_page(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin, 'admin')->get(route('admin.advertisements.index'));

        $response->assertStatus(200);
        $response->assertSee('Homepage Advertisements');
        $response->assertSee('Advertisement 1');
        $response->assertSee('Advertisement 2');
        $response->assertSee('Advertisement 3');
        $response->assertSee('Before &quot;Best Sellers&quot;', false);
        $response->assertSee('After &quot;Best Sellers&quot;', false);
        $response->assertSee('After &quot;Explore Our Collection&quot;', false);
        $response->assertSee('handleFileChange($event)', false);
        $response->assertSee('Banner Image Preview');
    }

    public function test_admin_can_update_advertisements_with_images_and_urls(): void
    {
        $admin = $this->createAdmin();
        Storage::fake('public');

        $img1 = UploadedFile::fake()->image('banner-top.jpg', 1920, 450);
        $img2 = UploadedFile::fake()->image('banner-mid.png', 1920, 450);
        $img3 = UploadedFile::fake()->create('banner-bot.avif', 120, 'image/avif');

        $response = $this->actingAs($admin, 'admin')->post(route('admin.advertisements.update'), [
            'home_ad_1_image' => $img1,
            'home_ad_1_url'   => '/shop?category=skincare',
            'home_ad_1_text'  => 'Our Special Deals',
            'home_ad_1_active'=> '1',
            'home_ad_2_image' => $img2,
            'home_ad_2_url'   => '/shop?sale=1',
            'home_ad_2_text'  => 'Flash Beauty Sale',
            'home_ad_2_active'=> '1',
            'home_ad_3_image' => $img3,
            'home_ad_3_url'   => 'https://example.com/promo',
            'home_ad_3_text'  => 'Glow Collection Promo',
            'home_ad_3_active'=> '1',
        ]);

        $response->assertRedirect(route('admin.advertisements.index'));
        $response->assertSessionHas('success');

        Cache::forget('app_settings');

        $ad1 = Setting::where('key', 'home_ad_1_image')->first();
        $ad2 = Setting::where('key', 'home_ad_2_image')->first();
        $ad3 = Setting::where('key', 'home_ad_3_image')->first();

        $this->assertNotNull($ad1);
        $this->assertNotNull($ad2);
        $this->assertNotNull($ad3);

        Storage::disk('public')->assertExists($ad1->value);
        Storage::disk('public')->assertExists($ad2->value);
        Storage::disk('public')->assertExists($ad3->value);

        // Verify storefront renders the 3 parallax image advertisements, custom bar text, height bounds, and links
        $homeResponse = $this->get(route('home'));
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('storage/' . $ad1->value);
        $homeResponse->assertSee('storage/' . $ad2->value);
        $homeResponse->assertSee('storage/' . $ad3->value);
        $homeResponse->assertSee('/shop?category=skincare');
        $homeResponse->assertSee('/shop?sale=1');
        $homeResponse->assertSee('https://example.com/promo');
        $homeResponse->assertSee('Our Special Deals');
        $homeResponse->assertSee('Flash Beauty Sale');
        $homeResponse->assertSee('Glow Collection Promo');
        $homeResponse->assertSee('ad-parallax-bg');
        $homeResponse->assertSee('max-h-[calc(100vh-4rem)]', false);
        $homeResponse->assertSee('sm:max-h-[calc(100vh-5rem)]', false);
    }

    public function test_homepage_advertisements_show_default_text_when_unset(): void
    {
        $homeResponse = $this->get(route('home'));
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('Our Special Deals');
        $homeResponse->assertSee('ad-parallax-bg');
        $homeResponse->assertSee('bg-black/50');
    }

    public function test_admin_can_remove_custom_advertisement_image(): void
    {
        $admin = $this->createAdmin();
        Storage::fake('public');

        $file = UploadedFile::fake()->image('banner1.jpg', 1920, 450);
        $path = $file->store('advertisements', 'public');

        Setting::updateOrCreate(
            ['key' => 'home_ad_1_image'],
            ['value' => $path, 'is_encrypted' => false, 'group' => 'advertisements']
        );
        Cache::forget('app_settings');

        Storage::disk('public')->assertExists($path);

        $response = $this->actingAs($admin, 'admin')->post(route('admin.advertisements.update'), [
            'remove_home_ad_1_image' => '1',
            'home_ad_1_url'          => '/shop',
            'home_ad_1_active'       => '1',
        ]);

        $response->assertRedirect(route('admin.advertisements.index'));
        Storage::disk('public')->assertMissing($path);

        $this->assertEquals('', Setting::where('key', 'home_ad_1_image')->first()?->value);
    }

    public function test_advertisement_can_be_toggled_inactive(): void
    {
        $admin = $this->createAdmin();
        Storage::fake('public');

        $file = UploadedFile::fake()->image('banner1.jpg', 1920, 450);
        $path = $file->store('advertisements', 'public');

        Setting::updateOrCreate(
            ['key' => 'home_ad_1_image'],
            ['value' => $path, 'is_encrypted' => false, 'group' => 'advertisements']
        );
        Setting::updateOrCreate(
            ['key' => 'home_ad_1_active'],
            ['value' => '1', 'is_encrypted' => false, 'group' => 'advertisements']
        );
        Cache::forget('app_settings');

        // Check active storefront
        $this->get(route('home'))->assertSee('storage/' . $path);

        // Turn off active (uncheck)
        $this->actingAs($admin, 'admin')->post(route('admin.advertisements.update'), [
            // home_ad_1_active omitted = inactive
            'home_ad_1_url' => '/shop',
        ]);
        Cache::forget('app_settings');

        $this->assertEquals('0', Setting::where('key', 'home_ad_1_active')->first()?->value);

        // Check storefront no longer renders ad 1
        $this->get(route('home'))->assertDontSee('storage/' . $path);
    }
}
