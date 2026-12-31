<?php

namespace Tests\Feature;

use App\Mail\OrderConfirmationMail;
use App\Models\Post;
use App\Models\Product;
use App\Models\ShippingZone;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class NaturDermPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_main_pages_render_successfully(): void
    {
        $routes = [
            '/',
            '/boutique',
            '/categorie-visage',
            '/categorie-corps',
            '/categorie-box',
            '/categorie-box-visage',
            '/categorie-box-corps',
            '/categorie-box-imperfection',
            '/categorie-box-hydratation',
            '/categorie-box-eclat',
            '/sur-mesure',
            '/ingredients',
            '/a-propos',
            '/contact',
            '/blog',
            '/panier',
            '/mon-compte',
            '/produit/beurre-de-cacao-brut',
            '/produit/lait-veloute-cacao-amande-naturderm',
            '/produit/box-anti-imperfec-avance',
            '/blog/le-beurre-de-cacao-comment-et-pourquoi-lutiliser',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200, "Failed asserting that {$uri} returned 200");
        }

        $this->assertEquals(54, Product::count());
        $this->assertEquals(9, ShippingZone::count());
        $this->assertEquals(77, Post::count());
    }

    public function test_cart_coupon_and_checkout_workflow(): void
    {
        Mail::fake();

        $product = Product::where('slug', 'savon-illuminateur-papaye')->firstOrFail();
        $zone = ShippingZone::where('code', 'zone_1')->firstOrFail();

        $this->post('/panier/ajouter', [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertRedirect();

        $this->get('/panier')
            ->assertStatus(200)
            ->assertSee('Savon Illuminateur Papaye')
            ->assertSee('6 000 CFA');

        $this->post('/panier/code-promo', [
            'coupon_code' => 'BIENVENUE10',
        ])->assertRedirect();

        $response = $this->post('/commander', [
            'first_name' => 'Awa',
            'last_name' => 'Diop',
            'phone' => '+221 77 000 11 22',
            'email' => 'awa@example.com',
            'country' => 'Sénégal',
            'city' => 'Dakar',
            'address_1' => 'Sacré-Cœur 3',
            'shipping_zone_id' => $zone->id,
            'payment_method' => 'cod',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'email' => 'awa@example.com',
            'subtotal' => 6000,
            'discount_amount' => 600,
            'shipping_cost' => 2000,
            'total' => 7400,
        ]);

        Mail::assertSent(OrderConfirmationMail::class, function (OrderConfirmationMail $mail) {
            return $mail->hasTo('awa@example.com')
                && $mail->hasCc('naturderm2024@gmail.com')
                && $mail->hasCc('aevilsone@yahoo.fr');
        });
    }
}

