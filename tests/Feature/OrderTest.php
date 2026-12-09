<?php

use App\Models\Dish;
use App\Models\Order;
use App\Models\RestaurantTable;

beforeEach(function () {
    $this->seed();
    $this->table = RestaurantTable::where('number', 1)->first();
    $this->pizza = Dish::where('name', 'Pizza Margherita')->first();
    $this->cola = Dish::where('name', 'Cola')->first();
});

test('een gast kan bestellen en de prijs komt uit de database', function () {
    $response = $this->postJson('/api/orders', [
        'qr_token' => $this->table->qr_token,
        'items' => [
            ['dish_id' => $this->pizza->id, 'quantity' => 2, 'note' => 'zonder ui', 'unit_price' => 0.01],
            ['dish_id' => $this->cola->id, 'quantity' => 1],
        ],
    ]);

    $response->assertCreated()
        ->assertJsonPath('data.table_number', 1)
        ->assertJsonPath('data.status', 'nieuw');

    expect((float) $response->json('data.total_price'))->toBe(28.0);
    expect(Order::first()->orderItems)->toHaveCount(2);
});

test('een negatief aantal wordt geweigerd', function () {
    $this->postJson('/api/orders', [
        'qr_token' => $this->table->qr_token,
        'items' => [['dish_id' => $this->pizza->id, 'quantity' => -5]],
    ])->assertUnprocessable()->assertJsonValidationErrors('items.0.quantity');
});

test('een onbekende tafel kan niet bestellen', function () {
    $this->postJson('/api/orders', [
        'qr_token' => 'nep',
        'items' => [['dish_id' => $this->pizza->id, 'quantity' => 1]],
    ])->assertUnprocessable()->assertJsonValidationErrors('qr_token');
});

test('een uitverkocht gerecht kan niet besteld worden en er komt geen halve bestelling', function () {
    $this->cola->update(['is_available' => false]);

    $this->postJson('/api/orders', [
        'qr_token' => $this->table->qr_token,
        'items' => [
            ['dish_id' => $this->pizza->id, 'quantity' => 1],
            ['dish_id' => $this->cola->id, 'quantity' => 1],
        ],
    ])->assertUnprocessable();

    expect(Order::count())->toBe(0);
});