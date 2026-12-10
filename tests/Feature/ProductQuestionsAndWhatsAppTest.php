<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductQuestion;
use App\Models\Setting;
use App\Models\User;
use App\Services\SettingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductQuestionsAndWhatsAppTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Admin $admin;
    protected Category $category;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'name'     => 'Jane Doe',
            'email'    => 'jane@example.com',
            'password' => bcrypt('password123'),
        ]);

        $this->admin = Admin::create([
            'name'     => 'Store Admin',
            'email'    => 'admin@example.com',
            'password' => bcrypt('password123'),
        ]);

        $this->category = Category::create([
            'name'      => 'Serums',
            'slug'      => 'serums',
            'is_active' => true,
        ]);

        $this->product = Product::create([
            'category_id' => $this->category->id,
            'name'        => 'Glow Vitamin C Serum',
            'slug'        => 'glow-vitamin-c-serum',
            'sku'         => 'GVC-100',
            'price'       => 1800.00,
            'sale_price'  => 1500.00,
            'cost_price'  => 800.00,
            'stock'       => 25,
            'is_active'   => true,
        ]);
    }

    public function test_logged_in_user_can_ask_open_question_notifying_admin_and_viewable_to_all(): void
    {
        $response = $this->actingAs($this->user)->post(route('products.questions.store', $this->product->slug), [
            'question' => 'Is this serum suitable for sensitive acne-prone skin?',
        ]);

        $response->assertRedirect(route('products.show', $this->product->slug) . '#questions');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('product_questions', [
            'product_id' => $this->product->id,
            'user_id'    => $this->user->id,
            'question'   => 'Is this serum suitable for sensitive acne-prone skin?',
            'status'     => 'visible',
        ]);

        // Admin was notified
        $this->admin->refresh();
        $notification = $this->admin->notifications()->latest()->first();
        $this->assertNotNull($notification);
        $this->assertEquals('product_question', $notification->data['type']);
        $this->assertStringContainsString('Jane Doe', $notification->data['message']);
        $this->assertStringContainsString('Glow Vitamin C Serum', $notification->data['message']);

        // Viewable for all (guest visitor)
        auth()->logout();
        $publicRes = $this->get(route('products.show', $this->product->slug));
        $publicRes->assertOk();
        $publicRes->assertSee('Questions &amp; Answers (1)', false);
        $publicRes->assertSee('Is this serum suitable for sensitive acne-prone skin?');
        $publicRes->assertSee('Jane Doe');
    }

    public function test_admin_can_answer_hide_show_and_delete_product_questions(): void
    {
        $question = ProductQuestion::create([
            'product_id' => $this->product->id,
            'user_id'    => $this->user->id,
            'question'   => 'What percentage of Vitamin C does it contain?',
            'status'     => 'visible',
        ]);

        // Admin views questions page
        $indexRes = $this->actingAs($this->admin, 'admin')->get(route('admin.questions.index'));
        $indexRes->assertOk();
        $indexRes->assertSee('What percentage of Vitamin C does it contain?');

        // Admin answers question
        $answerRes = $this->actingAs($this->admin, 'admin')->post(route('admin.questions.answer', $question), [
            'answer' => 'It contains 15% stabilized L-ascorbic acid with Vitamin E.',
        ]);
        $answerRes->assertSessionHas('success');

        $question->refresh();
        $this->assertEquals('It contains 15% stabilized L-ascorbic acid with Vitamin E.', $question->answer);
        $this->assertEquals($this->admin->id, $question->answered_by);
        $this->assertNotNull($question->answered_at);

        // User is notified of the answer
        $this->assertDatabaseHas('notifications', [
            'notifiable_id'   => $this->user->id,
            'notifiable_type' => User::class,
        ]);

        // Public product page displays the question and answer
        $publicRes = $this->get(route('products.show', $this->product->slug));
        $publicRes->assertOk();
        $publicRes->assertSee('What percentage of Vitamin C does it contain?');
        $publicRes->assertSee('It contains 15% stabilized L-ascorbic acid with Vitamin E.');

        // Admin hides question
        $hideRes = $this->actingAs($this->admin, 'admin')->post(route('admin.questions.hide', $question));
        $hideRes->assertSessionHas('success');
        $this->assertEquals('hidden', $question->fresh()->status);

        $hiddenPublicRes = $this->get(route('products.show', $this->product->slug));
        $hiddenPublicRes->assertOk();
        $hiddenPublicRes->assertDontSee('What percentage of Vitamin C does it contain?');

        // Admin re-shows question
        $showRes = $this->actingAs($this->admin, 'admin')->post(route('admin.questions.show', $question));
        $showRes->assertSessionHas('success');
        $this->assertEquals('visible', $question->fresh()->status);

        $reShownPublicRes = $this->get(route('products.show', $this->product->slug));
        $reShownPublicRes->assertSee('What percentage of Vitamin C does it contain?');

        // Admin deletes question
        $delRes = $this->actingAs($this->admin, 'admin')->delete(route('admin.questions.destroy', $question));
        $delRes->assertSessionHas('success');
        $this->assertDatabaseMissing('product_questions', ['id' => $question->id]);
    }

    public function test_admin_can_configure_whatsapp_number_and_floating_and_product_links_render(): void
    {
        // Initially without whatsapp_number configured, buttons do not render
        $homeWithout = $this->get(route('home'));
        $homeWithout->assertOk();
        $homeWithout->assertDontSee('id="floating-whatsapp-btn"', false);

        $productWithout = $this->get(route('products.show', $this->product->slug));
        $productWithout->assertOk();
        $productWithout->assertDontSee('id="product-whatsapp-ask-btn"', false);

        // Admin saves whatsapp_number in settings
        $saveRes = $this->actingAs($this->admin, 'admin')->post(route('admin.settings.update'), [
            'whatsapp_number' => '+880 1711-223344',
        ]);
        $saveRes->assertRedirect(route('admin.settings.index'));

        $this->assertEquals('+880 1711-223344', app(SettingService::class)->get('whatsapp_number'));

        // Homepage renders hero section ID and floating WhatsApp button pointing to admin WhatsApp
        $homeWith = $this->get(route('home'));
        $homeWith->assertOk();
        $homeWith->assertSee('id="hero-section"', false);
        $homeWith->assertSee('id="floating-whatsapp-btn"', false);
        $homeWith->assertSee('https://wa.me/8801711223344', false);
        $homeWith->assertSee('whatsappVisible', false);

        // Product page renders direct WhatsApp inquiry button with auto-included product link
        $productUrl = route('products.show', $this->product->slug);
        $productWith = $this->get($productUrl);
        $productWith->assertOk();
        $productWith->assertSee('id="product-whatsapp-ask-btn"', false);
        $productWith->assertSee('https://wa.me/8801711223344?text=', false);
        $productWith->assertSee(rawurlencode($productUrl), false);

        // Admin can clear whatsapp_number
        $clearRes = $this->actingAs($this->admin, 'admin')->post(route('admin.settings.update'), [
            'whatsapp_number' => '',
        ]);
        $clearRes->assertRedirect(route('admin.settings.index'));
        $this->assertNull(app(SettingService::class)->getWhatsAppUrl());
    }
}
