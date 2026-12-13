<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Promo;
use App\Models\User;
use App\Services\OrderPayment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function createApplication()
    {
        $app = parent::createApplication();
        $app['config']->set('database.default', 'sqlite');
        $app['config']->set('database.connections.sqlite.database', ':memory:');

        return $app;
    }

    private function product(array $attributes = []): Product
    {
        $category = Category::firstOrCreate(['slug' => 'uji'], ['name' => 'Uji']);

        return Product::create($attributes + [
            'category_id' => $category->id,
            'name' => 'Produk Uji',
            'slug' => 'produk-uji',
            'price' => 250,
            'weight_gram' => 10,
            'stock' => 60,
            'min_order' => 10,
            'description' => 'Kemasan contoh',
            'is_active' => true,
        ]);
    }

    private function shipping(): void
    {
        $this->post('/checkout/shipping', [
            'recipient_name' => 'Pembeli Uji',
            'email' => 'pembeli@example.test',
            'phone' => '081234567890',
            'address' => 'Jalan Uji',
            'city' => 'Tangerang',
            'province' => 'Banten',
            'postal_code' => '15710',
            'shipping_method' => 'jne',
        ])->assertRedirect('/checkout/notes');
    }

    private function add(Product $product, int $quantity = 10, ?int $variantId = null)
    {
        return $this->postJson('/cart/add', [
            'product_id' => $product->id,
            'quantity' => $quantity,
            'variant_id' => $variantId,
        ]);
    }

    private function promo(array $attributes = []): Promo
    {
        return Promo::create($attributes + [
            'code' => 'URPLASTIC',
            'description' => 'Diskon demo',
            'discount_type' => 'percent',
            'discount_value' => 5,
        ]);
    }

    private function checkout(string $method = 'qris', ?string $code = null): Order
    {
        $this->shipping();
        $this->post('/checkout/notes', ['promo_code' => $code])->assertRedirect('/checkout/payment');
        $this->get('/checkout/payment')->assertOk();
        $this->post('/checkout/payment', ['payment_method' => $method])->assertRedirect();

        return Order::latest('id')->firstOrFail();
    }

    public function test_empty_cart_is_rejected_after_shipping(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $this->add($this->product())->assertOk();
        $this->shipping();
        $this->post('/checkout/notes')->assertRedirect('/checkout/payment');
        $this->deleteJson('/cart/'.$user->carts()->firstOrFail()->id)->assertOk();

        $this->get('/checkout/payment')->assertRedirect('/cart');
        $this->withSession(['checkout.shipping' => ['recipient_name' => 'Pembeli Uji']])
            ->post('/checkout/payment', ['payment_method' => 'qris'])->assertRedirect('/cart');
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_quantity_respects_minimum_product_stock_and_variant_stock(): void
    {
        $this->actingAs($user = User::factory()->create());
        $product = $this->product(['stock' => 25]);
        $red = $product->variants()->create(['color_name' => 'Merah', 'stock' => 15]);
        $blue = $product->variants()->create(['color_name' => 'Biru', 'stock' => 20]);

        $this->add($product, 9, $red->id)->assertUnprocessable();
        $this->add($product, 16, $red->id)->assertUnprocessable();
        $this->add($product, 15, $red->id)->assertOk();
        $this->add($product, 11, $blue->id)->assertUnprocessable();
        $this->add($product, 10, $blue->id)->assertOk();

        $cart = $user->carts()->where('variant_id', $red->id)->firstOrFail();
        $this->patchJson('/cart/'.$cart->id, ['quantity' => 9])->assertUnprocessable();
        $this->patchJson('/cart/'.$cart->id, ['quantity' => 16])->assertUnprocessable();
        $this->assertSame(15, $cart->fresh()->quantity);

        $this->shipping();
        $this->post('/checkout/notes')->assertRedirect('/checkout/payment');
        $blue->update(['stock' => 9]);
        $this->post('/checkout/payment', ['payment_method' => 'qris'])->assertRedirect('/cart');
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('carts', 2);
    }

    public function test_cancelling_va_releases_stock_and_promo_once(): void
    {
        $this->actingAs(User::factory()->create());
        $product = $this->product(['sold_count' => 5]);
        $variant = $product->variants()->create(['color_name' => 'Merah', 'stock' => 20]);
        $promo = $this->promo(['usage_limit' => 1]);
        $this->add($product, 10, $variant->id)->assertOk();
        $order = $this->checkout('bca_va', $promo->code);
        $this->get('/payment/va/'.$order->id)->assertOk()->assertSee('id="cancelPaymentForm"', false);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 50, 'sold_count' => 5]);
        $this->assertDatabaseHas('product_variants', ['id' => $variant->id, 'stock' => 10]);
        $this->assertDatabaseHas('promos', ['id' => $promo->id, 'used_count' => 1]);

        $this->post('/payment/cancel/'.$order->id)->assertRedirect('/orders');
        $this->post('/payment/cancel/'.$order->id)->assertRedirect('/orders');
        $this->post('/payment/simulate/'.$order->id)->assertRedirect('/orders');
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'order_status' => 'cancelled', 'payment_status' => 'failed']);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 60, 'sold_count' => 5]);
        $this->assertDatabaseHas('product_variants', ['id' => $variant->id, 'stock' => 20]);
        $this->assertDatabaseHas('promos', ['id' => $promo->id, 'used_count' => 0]);
    }

    public function test_removing_promo_restores_total_even_with_old_session_amount(): void
    {
        $this->actingAs(User::factory()->create());
        $this->add($this->product())->assertOk();
        $this->promo();
        $this->shipping();
        $this->postJson('/promo/check', ['code' => 'urplastic'])->assertOk()->assertJson(['discount' => 125]);
        $this->post('/checkout/notes', ['promo_code' => 'urplastic'])->assertRedirect('/checkout/payment');
        $this->get('/checkout/payment')->assertOk()->assertSee('Rp 12.375');
        $this->withSession(['checkout.discount_amount' => 125])->post('/checkout/notes', [
            'promo_code' => '',
            'discount_amount' => 125,
        ])->assertRedirect('/checkout/payment');
        $this->get('/checkout/payment')->assertOk()->assertSee('Rp 12.500')->assertDontSee('Rp 12.375');
        $this->post('/checkout/payment', ['payment_method' => 'qris'])->assertRedirect();
        $this->assertDatabaseHas('orders', ['promo_code' => null, 'discount_amount' => 0, 'total' => 12500]);
    }

    public function test_promo_is_rechecked_when_order_is_created(): void
    {
        $this->actingAs(User::factory()->create());
        $this->add($this->product())->assertOk();
        $promo = $this->promo();
        $this->shipping();
        $this->post('/checkout/notes', ['promo_code' => $promo->code])->assertRedirect('/checkout/payment');
        $this->get('/checkout/payment')->assertOk();
        $promo->update(['is_active' => false]);
        $this->post('/checkout/payment', ['payment_method' => 'qris'])->assertRedirect('/checkout/notes');
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('carts', 1);
    }

    public function test_payment_deadline_persists_on_reload_and_blocks_expired_payment(): void
    {
        $this->actingAs(User::factory()->create());
        $product = $this->product();
        $this->add($product)->assertOk();
        $order = $this->checkout();
        $path = '/payment/qris/'.$order->id;
        $this->get($path)->assertOk()->assertSee('id="cancelPaymentForm"', false)->assertSee('data-expiry-url=', false);
        $this->travel(9)->minutes();
        $this->get($path)->assertOk();
        $this->assertEquals($order->payment_expires_at, $order->fresh()->payment_expires_at);
        $this->travel(2)->minutes();
        $this->get($path)->assertRedirect('/orders');
        $this->assertAuthenticated();
        $this->post('/payment/simulate/'.$order->id)->assertRedirect('/orders');
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'order_status' => 'cancelled', 'payment_status' => 'expired']);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 60, 'sold_count' => 0]);
    }

    public function test_background_expiration_releases_stock_with_payment_page_closed(): void
    {
        $this->actingAs(User::factory()->create());
        $product = $this->product();
        $this->add($product)->assertOk();
        $order = $this->checkout('bca_va');
        $this->travel(11)->minutes();
        app(OrderPayment::class)->expireDueOrders();
        app(OrderPayment::class)->expireDueOrders();
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'payment_status' => 'expired']);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 60]);
    }

    public function test_reviews_require_paid_and_delivered_order_and_remain_single(): void
    {
        $customer = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($customer);
        $product = $this->product();
        $this->add($product)->assertOk();
        $order = $this->checkout();
        $reviewPage = '/reviews/create?order_id='.$order->id;
        $review = ['order_id' => $order->id, 'product_id' => $product->id, 'rating' => 5, 'comment' => 'Bagus'];
        $this->get('/orders')->assertOk()->assertDontSee($reviewPage, false);
        $this->get($reviewPage)->assertNotFound();
        $this->post('/reviews', $review)->assertNotFound();

        $this->post('/payment/simulate/'.$order->id)->assertRedirect('/payment/success/'.$order->id);
        $this->post('/payment/simulate/'.$order->id)->assertRedirect('/payment/success/'.$order->id);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 50, 'sold_count' => 10]);
        $this->get($reviewPage)->assertNotFound();
        $this->actingAs($admin)->patch('/admin/orders/'.$order->id.'/status', ['order_status' => 'delivered']);
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'order_status' => 'delivered']);
        $this->actingAs($customer)->get('/orders')->assertOk()->assertSee($reviewPage, false);
        $this->get($reviewPage)->assertOk();
        $this->post('/reviews', $review)->assertRedirect('/orders');
        $this->post('/reviews', $review)->assertNotFound();
        $this->get('/orders')->assertOk()->assertDontSee($reviewPage, false);
        $this->assertDatabaseCount('reviews', 1);
    }

    public function test_broadcast_state_and_deletion_are_personal(): void
    {
        $first = User::factory()->create();
        $second = User::factory()->create();
        $message = Notification::create(['title' => 'Promo Uji', 'message' => 'Diskon demo', 'type' => 'promotions']);
        $this->actingAs($first)->get('/notifications')->assertOk()->assertSee($message->title);
        $this->patchJson('/notifications/'.$message->id.'/read')->assertOk();
        $this->patchJson('/notifications/'.$message->id.'/star')->assertOk()->assertJson(['is_starred' => true]);
        $this->patchJson('/notifications/'.$message->id.'/archive')->assertOk();
        $this->get('/notifications')->assertOk()->assertDontSee($message->title);
        $this->get('/notifications?type=archived')->assertOk()->assertSee($message->title);
        $this->deleteJson('/notifications/'.$message->id)->assertOk();
        $this->get('/notifications?type=archived')->assertOk()->assertDontSee($message->title);

        $this->actingAs($second)->get('/notifications')->assertOk()->assertSee($message->title)->assertViewHas('inboxCount', 1);
        $this->get('/notifications?type=starred')->assertOk()->assertDontSee($message->title);
    }

    public function test_seeded_placeholder_exists_and_is_used_in_product_detail(): void
    {
        $product = $this->product();
        $path = ProductImage::PLACEHOLDER_PATH;
        $product->images()->create(['image_path' => $path, 'is_primary' => true]);
        $this->assertFileExists(public_path($path));
        $this->assertSame('image/png', getimagesize(public_path($path))['mime']);
        $this->get('/products/'.$product->slug)->assertOk()->assertSee($path);
    }
}
