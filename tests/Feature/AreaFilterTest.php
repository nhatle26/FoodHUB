<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\CustomerAddress;
use App\Models\Shop;
use App\Models\ShopDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AreaFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_filter_shops_by_saved_profile_area(): void
    {
        $category = Category::create(['name' => 'Tra sua', 'slug' => 'tra-sua', 'is_active' => true]);
        $owner1 = User::factory()->create(['role' => 'shop']);
        $owner2 = User::factory()->create(['role' => 'shop']);
        $customer = User::factory()->create(['role' => 'customer']);

        CustomerAddress::create([
            'user_id' => $customer->id,
            'phone_number' => '0911111111',
            'address_line' => '34 Lý Tự Trọng, Quận 1, TP.HCM',
            'is_default' => true,
        ]);

        $shopQ1 = Shop::create([
            'user_id' => $owner1->id,
            'category_id' => $category->id,
            'name' => 'Quan Q1',
            'slug' => 'quan-q1',
            'status' => 'active',
        ]);
        ShopDetail::create(['shop_id' => $shopQ1->id, 'phone' => '0901111111', 'address' => '12 Lê Lợi, Quận 1, TP.HCM']);

        $shopQ5 = Shop::create([
            'user_id' => $owner2->id,
            'category_id' => $category->id,
            'name' => 'Quan Q5',
            'slug' => 'quan-q5',
            'status' => 'active',
        ]);
        ShopDetail::create(['shop_id' => $shopQ5->id, 'phone' => '0902222222', 'address' => '45 Nguyễn Trãi, Quận 5, TP.HCM']);

        $response = $this->actingAs($customer)->get('/?my_area=1');

        $response->assertOk()
            ->assertSee('Quan Q1')
            ->assertDontSee('Quan Q5');
    }
}
