<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Shop;
use App\Models\ShopDetail;
use App\Models\User;
use App\Models\Voucher;
use App\Support\ImageUploadHelper;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_dev_fix_passwords_route_is_removed(): void
    {
        $this->get('/dev/fix-passwords')->assertNotFound();
    }

    public function test_customer_cannot_access_admin_or_shop_routes(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)->get('/admin')->assertForbidden();
        $this->actingAs($customer)->get('/shop/dashboard')->assertForbidden();
    }

    public function test_guest_cannot_access_checkout_routes(): void
    {
        $this->postJson('/checkout/prepare', [])->assertUnauthorized();
        $this->post('/checkout/process', [])->assertRedirect(route('login'));
    }

    public function test_client_cannot_tamper_shipping_fee_or_student_verification(): void
    {
        $category = Category::create(['name' => 'Do an', 'slug' => 'do-an', 'is_active' => true]);
        $owner = User::factory()->create(['role' => 'shop']);
        $customer = User::factory()->create(['role' => 'customer', 'is_student_verified' => false]);

        $shop = Shop::create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'name' => 'Security Shop',
            'slug' => 'security-shop',
            'status' => 'active',
        ]);
        ShopDetail::create(['shop_id' => $shop->id, 'phone' => '0900000001', 'address' => '1 Main St']);

        $product = Product::create([
            'shop_id' => $shop->id,
            'name' => 'Com tam',
            'price' => 50000,
            'is_available' => true,
        ]);

        $studentVoucher = Voucher::create([
            'shop_id' => $shop->id,
            'code' => 'STUDENT',
            'type' => 'fixed',
            'value' => 10000,
            'min_order_amount' => 40000,
            'max_uses' => 10,
            'used_count' => 0,
            'is_active' => true,
            'starts_at' => now()->subDay(),
            'expires_at' => now()->addDay(),
            'conditions' => ['requires_student_verification' => true],
        ]);

        // Spoofing context.is_student_verified = true must be ignored
        $this->actingAs($customer)->postJson('/vouchers/preview', [
            'shop_id' => $shop->id,
            'voucher_code' => $studentVoucher->code,
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
            'context' => ['is_student_verified' => true],
        ])->assertStatus(422);

        // Spoofing shipping_fee = 0 on order creation must be ignored (server uses 15000)
        $this->actingAs($customer)->postJson('/orders', [
            'shop_id' => $shop->id,
            'delivery_address' => '123 Test St',
            'customer_phone' => '0912345678',
            'shipping_fee' => 0,
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ])
            ->assertCreated()
            ->assertJsonPath('data.order.shipping_fee', 15000)
            ->assertJsonPath('data.order.total', 65000);
    }

    public function test_invalid_base64_image_is_rejected(): void
    {
        $this->expectException(ValidationException::class);

        $fakePayload = 'data:image/png;base64,' . base64_encode('<?php echo "not an image"; ?>');
        ImageUploadHelper::saveBase64Image($fakePayload, 'shops/logos', 'logo_data');
    }
}
