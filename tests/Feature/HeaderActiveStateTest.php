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
        $res->assertSee('x-show="activeSection === \'offers\'"', false);
        // Header background seamless with hero section on homepage
        $res->assertSee('bg-transparent text-white', false);
        $res->assertSee('-mt-16 sm:-mt-20 pt-16 sm:pt-20', false);
        $res->assertSee(':class="(scrolled || mobileOpen || mobileSearchOpen)', false);
        $res->assertSee('aria-label="Mobile navigation bar"', false);
    }

    public function test_shop_page_shows_active_in_header(): void
    {
        $res = $this->get(route('shop.index'));
        $res->assertOk();
        $res->assertSee('Shop</span>', false);
        $res->assertSee('bg-white rounded-full', false);
        // Other pages use the scrolled homepage pink gradient header
        $res->assertSee('bg-linear-to-r from-[#fa7e8c] via-[#e1276f] to-[#7d0b48] shadow-md backdrop-blur-md text-white', false);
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
}
