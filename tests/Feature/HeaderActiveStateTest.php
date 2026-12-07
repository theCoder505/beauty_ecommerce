<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HeaderActiveStateTest extends TestCase
{
    use RefreshDatabase;
    public function test_home_page_shows_active_in_header(): void
    {
        $res = $this->get(route('home'));
        $res->assertOk();
        $res->assertSee('Home</span>', false);
        $res->assertSee('x-show="activeSection === \'home\'"', false);
        $res->assertSee('x-show="activeSection === \'categories\'"', false);
        $res->assertDontSee('x-show="activeSection === \'offers\'"', false);
        $res->assertSee(route('offers.index'), false);
        // Header background seamless with hero section on homepage
        $res->assertSee('bg-transparent text-white', false);
        $res->assertSee('sticky top-0 z-40', false);
        $res->assertSee('display: contents;', false);
        $res->assertSee('-mt-16 sm:-mt-20 pt-16 sm:pt-20', false);
        $res->assertSee(':class="(scrolled || mobileOpen || mobileSearchOpen)', false);
        $res->assertSee('aria-label="Mobile navigation bar"', false);
        $res->assertSee('fixed bottom-0 left-0 right-0 inset-x-0 z-50 md:hidden', false);

        // Mobile bottom bar must sit outside </header> so sticky header styles never trap position: fixed
        $content = $res->getContent();
        $this->assertGreaterThan(
            strpos($content, '</header>'),
            strpos($content, 'aria-label="Mobile navigation bar"')
        );
    }

    public function test_shop_page_shows_active_in_header(): void
    {
        $res = $this->get(route('shop.index'));
        $res->assertOk();
        $res->assertSee('Shop</span>', false);
        $res->assertSee('bg-white rounded-full', false);
        // Other pages use the scrolled homepage pink gradient header without backdrop-filter containing blocks
        $res->assertSee('bg-linear-to-r from-[#fa7e8c] via-[#e1276f] to-[#7d0b48] shadow-md text-white', false);
        $res->assertDontSee(':class="(scrolled || mobileOpen || mobileSearchOpen)', false);
    }

    public function test_blog_page_shows_active_in_header(): void
    {
        $res = $this->get(route('blog.index'));
        $res->assertOk();
        $res->assertSee('Blog</span>', false);
    }

    public function test_contact_page_shows_active_in_header(): void
    {
        $res = $this->get(route('contact'));
        $res->assertOk();
        $res->assertSee('Contact</span>', false);
    }

    public function test_offers_page_shows_active_in_header(): void
    {
        $res = $this->get(route('offers.index'));
        $res->assertOk();
        $res->assertSee('Offers</span>', false);
        $res->assertSee('Offers &amp; Special Deals', false);
    }
}
