<?php

test('het menu geeft 4 categorieën in de goede volgorde', function () {
    $this->seed();

    $response = $this->getJson('/api/menu');

    $response->assertOk()
        ->assertJsonCount(4, 'data')
        ->assertJsonPath('data.0.name', 'Voorgerecht')
        ->assertJsonPath('data.3.name', 'Drinken');
});

test('een gerecht in het menu heeft zijn allergenen', function () {
    $this->seed();

    $response = $this->getJson('/api/menu');

    $response->assertOk()
        ->assertJsonPath('data.0.dishes.0.name', 'Tomatensoep')
        ->assertJsonPath('data.0.dishes.0.allergens', ['Gluten', 'Selderij']);
});
