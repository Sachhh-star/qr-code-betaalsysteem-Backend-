<?php

use App\Models\Dish;
use App\Models\Payment;
use App\Models\RestaurantTable;

beforeEach(function () {
    $this->seed();
    $this->table = RestaurantTable::where('number', 1)->first();
    $this->otherTable = RestaurantTable::where('number', 2)->first();
    $soep = Dish::where('name', 'Tomatensoep')->first();

    $this->order = $this->postJson('/api/orders', [
        'qr_token' => $this->table->qr_token,
        'items' => [['dish_id' => $soep->id, 'quantity' => 1]],
    ])->json('data');
});

test('een gast van een andere tafel kan deze bestelling niet betalen', function () {
    $this->postJson("/api/orders/{$this->order['id']}/checkout", [
        'qr_token' => $this->otherTable->qr_token,
    ])->assertForbidden();
});

test('een betaalde bestelling kan niet nog een keer betaald worden', function () {
    Payment::create([
        'order_id' => $this->order['id'],
        'provider' => 'stripe',
        'provider_payment_id' => 'cs_test_nep',
        'amount' => 6.50,
        'status' => 'betaald',
    ]);

    $this->postJson("/api/orders/{$this->order['id']}/checkout", [
        'qr_token' => $this->table->qr_token,
    ])->assertUnprocessable();
});

test('verify met een onbekende session_id geeft 404', function () {
    $this->getJson('/api/payments/verify?session_id=bestaat_niet')->assertNotFound();
});

test('verify van een betaalde betaling geeft betaald zonder Stripe te vragen', function () {
    Payment::create([
        'order_id' => $this->order['id'],
        'provider' => 'stripe',
        'provider_payment_id' => 'cs_test_nep',
        'amount' => 6.50,
        'status' => 'betaald',
    ]);

    $this->getJson('/api/payments/verify?session_id=cs_test_nep')
        ->assertOk()
        ->assertJsonPath('data.status', 'betaald');
});