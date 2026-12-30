<?php

use App\Models\Dish;
use App\Models\RestaurantTable;

beforeEach(function () {
    $this->seed();
    $this->table = RestaurantTable::where('number', 1)->first();
    $this->pizza = Dish::where('name', 'Pizza Margherita')->first();
});

test('een lege bestelling geeft Nederlandse foutmeldingen', function () {
    $this->postJson('/api/orders', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'qr_token' => 'Tafelcode is verplicht.',
            'items' => 'Kies minimaal één gerecht.',
        ]);
});

test('een verkeerd aantal geeft een leesbare melding met de veldnaam', function () {
    $this->postJson('/api/orders', [
        'qr_token' => $this->table->qr_token,
        'items' => [['dish_id' => $this->pizza->id, 'quantity' => 0]],
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['items.0.quantity' => 'Aantal moet minimaal 1 zijn.']);
});

test('een onbekende tafel krijgt een duidelijke melding', function () {
    $this->postJson('/api/orders', [
        'qr_token' => 'nep',
        'items' => [['dish_id' => $this->pizza->id, 'quantity' => 1]],
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['qr_token' => 'Deze tafel bestaat niet. Scan de QR-code opnieuw.']);
});

test('inloggen zonder gegevens geeft Nederlandse foutmeldingen', function () {
    $this->postJson('/api/login', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'email' => 'E-mailadres is verplicht.',
            'password' => 'Wachtwoord is verplicht.',
        ]);
});
