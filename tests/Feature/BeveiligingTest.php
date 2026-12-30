<?php

use App\Models\Dish;
use App\Models\RestaurantTable;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    $this->seed();
    $this->table = RestaurantTable::where('number', 1)->first();
    $this->pizza = Dish::where('name', 'Pizza Margherita')->first();
});

test('SQL-injectie in de tafelcode van de URL vindt geen tafel', function () {
    $this->getJson("/api/tables/' OR '1'='1")->assertNotFound();
    $this->getJson('/api/tables/1 OR 1=1')->assertNotFound();

    expect(RestaurantTable::count())->toBe(10);
});

test('SQL-injectie in de tafelcode van een bestelling wordt geweigerd', function () {
    $this->postJson('/api/orders', [
        'qr_token' => "' OR '1'='1",
        'items' => [['dish_id' => $this->pizza->id, 'quantity' => 1]],
    ])->assertUnprocessable()->assertJsonValidationErrors('qr_token');
});

test('SQL-injectie in het gerecht-id wordt geweigerd', function () {
    $this->postJson('/api/orders', [
        'qr_token' => $this->table->qr_token,
        'items' => [['dish_id' => '1; DROP TABLE dishes', 'quantity' => 1]],
    ])->assertUnprocessable()->assertJsonValidationErrors('items.0.dish_id');

    expect(Dish::count())->toBeGreaterThan(0);
});

test('SQL-injectie in het e-mailadres bij inloggen geeft geen toegang', function () {
    $this->postJson('/api/login', [
        'email' => "keuken@example.com' --",
        'password' => 'fout',
    ])->assertUnprocessable();

    $this->postJson('/api/login', [
        'email' => 'keuken@example.com',
        'password' => "' OR '1'='1",
    ])->assertUnprocessable()->assertJsonMissingPath('token');
});

test('HTML in een opmerking wordt als gewone tekst bewaard en als JSON teruggestuurd', function () {
    $script = '<script>alert("xss")</script>';

    $this->postJson('/api/orders', [
        'qr_token' => $this->table->qr_token,
        'items' => [['dish_id' => $this->pizza->id, 'quantity' => 1, 'note' => $script]],
    ])->assertCreated();

    Sanctum::actingAs(User::where('email', 'keuken@example.com')->first());

    $this->getJson('/api/orders')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/json')
        ->assertJsonPath('data.0.items.0.note', $script);
});

test('een te lange opmerking wordt geweigerd', function () {
    $this->postJson('/api/orders', [
        'qr_token' => $this->table->qr_token,
        'items' => [['dish_id' => $this->pizza->id, 'quantity' => 1, 'note' => str_repeat('a', 256)]],
    ])->assertUnprocessable()->assertJsonValidationErrors('items.0.note');
});

test('alleen onze eigen frontend mag de API vanuit de browser gebruiken (CORS)', function () {
    $frontendUrl = config('cors.allowed_origins')[0];

    $this->withHeaders(['Origin' => $frontendUrl])
        ->getJson('/api/menu')
        ->assertOk()
        ->assertHeader('Access-Control-Allow-Origin', $frontendUrl);

    $response = $this->withHeaders(['Origin' => 'https://nep-website.example'])->getJson('/api/menu');

    expect($response->headers->get('Access-Control-Allow-Origin'))->not->toBe('https://nep-website.example');
});

test('je kunt jezelf geen andere rol geven bij het inloggen', function () {
    $this->postJson('/api/login', [
        'email' => 'keuken@example.com',
        'password' => 'password',
        'role' => 'beheerder',
    ])->assertOk()->assertJsonPath('user.role', 'keuken');
});
