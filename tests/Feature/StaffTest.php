<?php

use App\Models\Dish;
use App\Models\RestaurantTable;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    $this->seed();
    $this->keuken = User::where('email', 'keuken@example.com')->first();
    $this->beheerder = User::where('email', 'beheerder@example.com')->first();
    $this->table = RestaurantTable::where('number', 1)->first();
    $this->pizza = Dish::where('name', 'Pizza Margherita')->first();

    $this->order = $this->postJson('/api/orders', [
        'qr_token' => $this->table->qr_token,
        'items' => [['dish_id' => $this->pizza->id, 'quantity' => 2, 'note' => 'zonder ui']],
    ])->json('data');
});

test('een gast zonder login kan de bestellingen niet zien', function () {
    $this->getJson('/api/orders')->assertUnauthorized();
});

test('de keuken ziet de open bestellingen met allergenen', function () {
    Sanctum::actingAs($this->keuken);

    $this->getJson('/api/orders')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.table_number', 1)
        ->assertJsonPath('data.0.items.0.note', 'zonder ui')
        ->assertJsonPath('data.0.items.0.allergens', ['Gluten', 'Melk']);
});

test('de keuken kan de status aanpassen, maar niet naar een onbekende status', function () {
    Sanctum::actingAs($this->keuken);

    $this->patchJson("/api/orders/{$this->order['id']}", ['status' => 'in_bereiding'])
        ->assertOk()
        ->assertJsonPath('data.status', 'in_bereiding');

    $this->patchJson("/api/orders/{$this->order['id']}", ['status' => 'lekker'])
        ->assertUnprocessable();
});

test('een gast kan geen gerecht op uitverkocht zetten', function () {
    $this->patchJson("/api/dishes/{$this->pizza->id}", ['is_available' => false])
        ->assertUnauthorized();

    expect($this->pizza->fresh()->is_available)->toBeTrue();
});

test('de keuken kan een gerecht op uitverkocht zetten', function () {
    Sanctum::actingAs($this->keuken);

    $this->patchJson("/api/dishes/{$this->pizza->id}", ['is_available' => false])
        ->assertOk();

    expect($this->pizza->fresh()->is_available)->toBeFalse();
});

test('alleen de beheerder kan een QR-code downloaden', function () {
    Sanctum::actingAs($this->keuken);
    $this->get("/api/tables/{$this->table->id}/qr")->assertForbidden();

    Sanctum::actingAs($this->beheerder);
    $this->get("/api/tables/{$this->table->id}/qr")
        ->assertOk()
        ->assertHeader('Content-Type', 'image/svg+xml');
});

test('alleen de beheerder krijgt de lijst met tafels', function () {
    Sanctum::actingAs($this->keuken);
    $this->getJson('/api/tables')->assertForbidden();

    Sanctum::actingAs($this->beheerder);
    $this->getJson('/api/tables')
        ->assertOk()
        ->assertJsonCount(10, 'data')
        ->assertJsonPath('data.0.number', 1)
        ->assertJsonMissingPath('data.0.qr_token');
});