<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Offer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OffersAndDashboardImagesTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): Admin
    {
        return Admin::create([
            'name'     => 'Admin Tester',
            'email'    => 'admin@offers.test',
            'password' => Hash::make('secret123'),
        ]);
    }

    private function createProduct(string $name, float $price, ?float $salePrice = null): Product
    {
        $category = Category::firstOrCreate(
            ['slug' => 'skincare'],
            ['name' => 'Skincare', 'is_active' => true]
        );

        return Product::create([
            'category_id' => $category->id,
            'name'        => $name,
            'slug'        => str($name)->slug()->toString() . '-' . uniqid(),
            'sku'         => 'SKU-' . strtoupper(uniqid()),
            'price'       => $price,
            'sale_price'  => $salePrice,
            'stock'       => 15,
            'thumbnail'   => 'products/thumbnails/' . str($name)->slug()->toString() . '.jpg',
            'is_active'   => true,
        ]);
    }

    public function test_user_dashboard_and_orders_list_display_first_order_item_image(): void
    {
        $user = User::factory()->create();
        $product1 = $this->createProduct('Rose Serum', 1200);
        $product2 = $this->createProduct('Aloe Gel', 600);

        $order = Order::create([
            'order_number'     => 'ORD-IMG-1001',
            'user_id'          => $user->id,
            'status'           => 'pending',
            'subtotal'         => 1800,
            'shipping_cost'    => 0,
            'discount'         => 0,
            'total'            => 1800,
            'shipping_name'    => $user->name,
            'shipping_phone'   => '01700000000',
            'shipping_email'   => $user->email,
            'shipping_address' => '123 Glow St',
            'shipping_city'    => 'Dhaka',
        ]);

        OrderItem::create([
            'order_id'     => $order->id,
            'product_id'   => $product1->id,
            'product_name' => $product1->name,
            'product_sku'  => $product1->sku,
            'quantity'     => 1,
            'unit_price'   => 1200,
            'total'        => 1200,
        ]);

        OrderItem::create([
            'order_id'     => $order->id,
            'product_id'   => $product2->id,
            'product_name' => $product2->name,
            'product_sku'  => $product2->sku,
            'quantity'     => 1,
            'unit_price'   => 600,
            'total'        => 600,
        ]);

        $dashboard = $this->actingAs($user)->get(route('user.dashboard'));
        $dashboard->assertOk();
        $dashboard->assertSee($product1->thumbnail_url, false);
        $dashboard->assertDontSee('<img src="1800', false);
        $dashboard->assertSee('+1');

        $ordersPage = $this->actingAs($user)->get(route('user.orders'));
        $ordersPage->assertOk();
        $ordersPage->assertSee($product1->thumbnail_url, false);
        $ordersPage->assertSee($order->order_number);
    }

    public function test_admin_can_create_specific_and_all_product_offers_and_toggle_them(): void
    {
        $admin = $this->createAdmin();
        $p1 = $this->createProduct('Vitamin C Drops', 1000);
        $p2 = $this->createProduct('Night Cream', 1500);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.offers.index'))
            ->assertOk()
            ->assertSee('Offers &amp; Special Offers', false);

        // Create specific product percentage offer
        $res = $this->actingAs($admin, 'admin')->post(route('admin.offers.store'), [
            'title'          => 'Glow Flash Sale',
            'offer_type'     => 'special',
            'badge_text'     => '20% OFF',
            'description'    => 'Flash discount on Vitamin C Drops.',
            'discount_type'  => 'percentage',
            'discount_value' => 20,
            'apply_to'       => 'specific',
            'product_ids'    => [$p1->id],
            'is_active'      => '1',
        ]);

        $res->assertRedirect(route('admin.offers.index'));
        $offer = Offer::where('title', 'Glow Flash Sale')->firstOrFail();
        $this->assertTrue($offer->products->contains('id', $p1->id));
        $this->assertFalse($offer->products->contains('id', $p2->id));

        // Verify product pricing & offers page
        $p1->refresh();
        $p2->refresh();
        $this->assertEquals(800.0, $p1->current_price);
        $this->assertEquals(1500.0, $p2->current_price);

        $offersPage = $this->get(route('offers.index'));
        $offersPage->assertOk();
        $offersPage->assertSee('Vitamin C Drops');
        $offersPage->assertDontSee('Night Cream');
        $offersPage->assertSee('Glow Flash Sale');

        // Create storewide all-products offer
        $this->actingAs($admin, 'admin')->post(route('admin.offers.store'), [
            'title'          => 'Eid Special All Store',
            'offer_type'     => 'special',
            'badge_text'     => 'Eid Special',
            'discount_type'  => 'fixed',
            'discount_value' => 100,
            'apply_to'       => 'all',
            'is_active'      => '1',
        ])->assertRedirect(route('admin.offers.index'));

        $p2->refresh();
        $this->assertEquals(1400.0, $p2->current_price);

        $offersPageAfter = $this->get(route('offers.index'));
        $offersPageAfter->assertOk();
        $offersPageAfter->assertSee('Vitamin C Drops');
        $offersPageAfter->assertSee('Night Cream');

        // Toggle all-products offer inactive
        $allOffer = Offer::where('title', 'Eid Special All Store')->firstOrFail();
        $this->actingAs($admin, 'admin')
            ->post(route('admin.offers.toggle', $allOffer))
            ->assertRedirect();

        $allOffer->refresh();
        $this->assertFalse($allOffer->is_active);
        $this->get(route('offers.index'))->assertDontSee('Night Cream');
    }

    public function test_offers_page_shows_direct_sale_products_even_without_admin_offer_record(): void
    {
        $saleProduct = $this->createProduct('Discounted Toner', 900, 720);
        $regularProduct = $this->createProduct('Regular Cleanser', 500, null);

        $res = $this->get(route('offers.index'));
        $res->assertOk();
        $res->assertSee('Discounted Toner');
        $res->assertDontSee('Regular Cleanser');
        $res->assertSee('-20%');
    }
}
