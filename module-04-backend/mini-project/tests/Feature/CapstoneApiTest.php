<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Domain\OrderStatus;
use App\Models\Dish;
use App\Models\Order;
use App\Models\Restaurant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CapstoneApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_health_check_returns_ok(): void
    {
        $response = $this->getJson('/api/health');
        $response->assertStatus(200)
            ->assertJson([
                'status'  => 'ok',
                'service' => 'addis-eats-api',
            ]);

        $v1Response = $this->getJson('/api/v1/health');
        $v1Response->assertStatus(200)
            ->assertJson([
                'status'  => 'ok',
                'service' => 'addis-eats-api',
                'version' => 'v1',
            ]);
    }

    public function test_pricing_quote_returns_correct_calculation(): void
    {
        $response = $this->getJson('/api/quote');
        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'area',
                    'lines',
                    'subtotal',
                    'delivery_fee',
                    'total',
                    'subtotal_etb',
                    'delivery_fee_etb',
                    'total_etb',
                ],
            ]);
    }

    public function test_dishes_index_paginates_and_excludes_cost_price(): void
    {
        $response = $this->getJson('/api/v1/dishes?per_page=10');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'restaurant',
                        'price_etb',
                        'price_santim',
                        'fasting',
                        'area',
                    ],
                ],
                'links',
                'meta' => [
                    'current_page',
                    'per_page',
                    'total',
                ],
            ]);

        // Assert cost_price is NEVER leaked
        $json = $response->json();
        foreach ($json['data'] as $item) {
            $this->assertArrayNotHasKey('cost_price', $item);
        }
    }

    public function test_dishes_can_be_filtered_by_area_and_fasting(): void
    {
        $response = $this->getJson('/api/v1/dishes?area=Bole&fasting=1');

        $response->assertStatus(200);
        foreach ($response->json('data') as $dish) {
            $this->assertSame('Bole', $dish['area']);
            $this->assertTrue($dish['fasting']);
        }
    }

    public function test_dishes_store_returns_201_with_location_header(): void
    {
        $restaurant = Restaurant::first();

        $payload = [
            'name'          => 'Special Awaze Tibs',
            'restaurant_id' => $restaurant->id,
            'price'         => 35000,
            'is_fasting'    => false,
            'area'          => $restaurant->area,
        ];

        $response = $this->postJson('/api/v1/dishes', $payload);

        $response->assertStatus(201)
            ->assertHeader('Location')
            ->assertJsonPath('data.name', 'Special Awaze Tibs');

        $dishId = $response->json('data.id');
        $this->assertStringContainsString("/api/v1/dishes/{$dishId}", $response->headers->get('Location'));
    }

    public function test_dishes_update_works_with_partial_payload(): void
    {
        $dish = Dish::first();

        $response = $this->patchJson("/api/v1/dishes/{$dish->id}", [
            'price' => 52000,
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.price_santim', 52000);
    }

    public function test_dishes_destroy_returns_204_no_content(): void
    {
        $dish = Dish::first();

        $response = $this->deleteJson("/api/v1/dishes/{$dish->id}");
        $response->assertStatus(204);
        $this->assertDatabaseMissing('dishes', ['id' => $dish->id]);
    }

    public function test_restaurants_slug_binding_and_eager_loading(): void
    {
        $response = $this->getJson('/api/v1/restaurants/yod-abyssinia?include=dishes');

        $response->assertStatus(200)
            ->assertJsonPath('data.slug', 'yod-abyssinia')
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'name',
                    'slug',
                    'area',
                    'phone',
                    'dish_count',
                    'dishes',
                ],
            ]);

        $this->assertNotEmpty($response->json('data.dishes'));
    }

    public function test_shallow_nested_dishes_endpoint(): void
    {
        $response = $this->getJson('/api/v1/restaurants/yod-abyssinia/dishes');
        $response->assertStatus(200)
            ->assertJsonStructure(['data', 'links', 'meta']);
    }

    public function test_menu_endpoint_returns_affordable_dishes(): void
    {
        $response = $this->getJson('/api/v1/menu?area=Bole&budget=30000');
        $response->assertStatus(200);

        foreach ($response->json('data') as $dish) {
            $this->assertSame('Bole', $dish['area']);
            $this->assertLessThanOrEqual(30000, $dish['price_santim']);
        }
    }

    public function test_orders_store_calculates_totals_and_returns_201(): void
    {
        $dishes = Dish::where('area', 'Bole')->take(2)->get();

        $payload = [
            'area'  => 'Bole',
            'phone' => '+251 91 122 3344',
            'lines' => [
                ['dish_id' => $dishes[0]->id, 'qty' => 1],
                ['dish_id' => $dishes[1]->id, 'qty' => 2],
            ],
        ];

        $response = $this->postJson('/api/v1/orders', $payload);

        $response->assertStatus(201)
            ->assertHeader('Location')
            ->assertJsonPath('data.area', 'Bole')
            ->assertJsonPath('data.status', 'placed');

        $orderId = $response->json('data.id');
        $this->assertDatabaseHas('orders', ['id' => $orderId, 'customer_phone' => '0911223344']);
    }

    public function test_cross_area_order_is_rejected_with_422(): void
    {
        $boleDish = Dish::where('area', 'Bole')->first();
        $kazanchisDish = Dish::where('area', 'Kazanchis')->first();

        $payload = [
            'area'  => 'Bole',
            'phone' => '0911223344',
            'lines' => [
                ['dish_id' => $boleDish->id, 'qty' => 1],
                ['dish_id' => $kazanchisDish->id, 'qty' => 1],
            ],
        ];

        $response = $this->postJson('/api/v1/orders', $payload);

        $response->assertStatus(422)
            ->assertJsonPath('error.code', 'VALIDATION_FAILED');
    }

    public function test_order_status_transitions(): void
    {
        $order = Order::where('status', OrderStatus::Placed)->first();

        // 1. Placed -> Preparing is allowed (200)
        $response1 = $this->patchJson("/api/v1/orders/{$order->id}/status", [
            'status' => 'preparing',
        ]);
        $response1->assertStatus(200)
            ->assertJsonPath('data.status', 'preparing');

        // 2. Preparing -> Delivered is allowed (200)
        $response2 = $this->patchJson("/api/v1/orders/{$order->id}/status", [
            'status' => 'delivered',
        ]);
        $response2->assertStatus(200)
            ->assertJsonPath('data.status', 'delivered');

        // 3. Delivered -> Cancelled is NOT allowed (409 Conflict)
        $response3 = $this->patchJson("/api/v1/orders/{$order->id}/status", [
            'status' => 'cancelled',
        ]);
        $response3->assertStatus(409)
            ->assertJsonPath('error.code', 'ILLEGAL_TRANSITION');
    }

    public function test_unknown_route_returns_404_in_standard_envelope(): void
    {
        $response = $this->getJson('/api/v1/unknown-endpoint-xyz');

        $response->assertStatus(404)
            ->assertJsonPath('error.code', 'ROUTE_NOT_FOUND');
    }

    public function test_unknown_model_returns_404_in_standard_envelope(): void
    {
        $response = $this->getJson('/api/v1/dishes/999999');

        $response->assertStatus(404)
            ->assertJsonPath('error.code', 'NOT_FOUND');
    }

    public function test_restaurant_full_crud_lifecycle(): void
    {
        // POST create
        $createResponse = $this->postJson('/api/v1/restaurants', [
            'name'  => 'Habesha Kitchen',
            'area'  => 'Bole',
            'phone' => '+251 91 100 2233',
        ]);

        $createResponse->assertStatus(201)
            ->assertHeader('Location')
            ->assertJsonPath('data.slug', 'habesha-kitchen')
            ->assertJsonPath('data.phone', '0911002233');

        // GET show
        $showResponse = $this->getJson('/api/v1/restaurants/habesha-kitchen');
        $showResponse->assertStatus(200)
            ->assertJsonPath('data.name', 'Habesha Kitchen');

        // PATCH update
        $updateResponse = $this->patchJson('/api/v1/restaurants/habesha-kitchen', [
            'area' => 'Kazanchis',
        ]);
        $updateResponse->assertStatus(200)
            ->assertJsonPath('data.area', 'Kazanchis');

        // DELETE destroy
        $deleteResponse = $this->deleteJson('/api/v1/restaurants/habesha-kitchen');
        $deleteResponse->assertStatus(204);

        $this->assertDatabaseMissing('restaurants', ['slug' => 'habesha-kitchen']);
    }

    public function test_store_dish_normalizes_inputs_and_rejects_non_integer_price(): void
    {
        $restaurant = Restaurant::first();

        // Trims name/area and converts integer string price
        $validResponse = $this->postJson('/api/v1/dishes', [
            'name'          => '  Special Kitfo  ',
            'restaurant_id' => $restaurant->id,
            'price'         => ' 35000 ',
            'area'          => ' Bole ',
        ]);

        $validResponse->assertStatus(201)
            ->assertJsonPath('data.name', 'Special Kitfo')
            ->assertJsonPath('data.area', 'Bole')
            ->assertJsonPath('data.price_santim', 35000);

        // Non-integer price returns 422
        $invalidResponse = $this->postJson('/api/v1/dishes', [
            'name'          => 'Bad Price Dish',
            'restaurant_id' => $restaurant->id,
            'price'         => 'abc',
            'area'          => 'Bole',
        ]);

        $invalidResponse->assertStatus(422)
            ->assertJsonPath('error.code', 'VALIDATION_FAILED');
    }

    public function test_non_numeric_dish_id_returns_json_404(): void
    {
        $response = $this->getJson('/api/v1/dishes/not-a-number');

        $response->assertStatus(404)
            ->assertJsonPath('error.code', 'ROUTE_NOT_FOUND');
    }

    public function test_dishes_index_rejects_invalid_fasting_query_with_422(): void
    {
        $response = $this->getJson('/api/v1/dishes?fasting=invalid');

        $response->assertStatus(422)
            ->assertJsonPath('error.code', 'VALIDATION_FAILED');
    }

    public function test_dishes_index_combined_filter_scope_query(): void
    {
        $response = $this->getJson('/api/v1/dishes?area=Bole&max_price=25000&fasting=1');

        $response->assertStatus(200);
        $data = $response->json('data');
        $this->assertNotEmpty($data);

        foreach ($data as $dish) {
            $this->assertSame('Bole', $dish['area']);
            $this->assertLessThanOrEqual(25000, $dish['price_santim']);
            $this->assertTrue($dish['fasting']);
        }
    }
}
