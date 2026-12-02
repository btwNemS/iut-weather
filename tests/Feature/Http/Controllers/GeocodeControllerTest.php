<?php

use App\Models\User;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

test('it reports missing OpenWeather configuration', function () {
    Http::preventStrayRequests();
    config(['services.openweather.key' => null]);

    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/dashboard')
        ->post('/geocode', ['place' => 'Dijon']);

    $response
        ->assertRedirect('/dashboard')
        ->assertSessionHasErrors([
            'place' => 'OpenWeather API key is not configured.',
        ]);
});

test('it reports OpenWeather errors separately from places with no results', function () {
    Http::preventStrayRequests();
    config(['services.openweather.key' => 'test-key']);
    Http::fake([
        'api.openweathermap.org/geo/1.0/direct*' => Http::response([
            'message' => 'Invalid API key',
        ], 401),
    ]);

    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/dashboard')
        ->post('/geocode', ['place' => 'Dijon']);

    $response
        ->assertRedirect('/dashboard')
        ->assertSessionHasErrors([
            'place' => 'OpenWeather geocoding failed (HTTP 401).',
        ]);

    Http::assertSent(fn (Request $request) => $request->url() === 'https://api.openweathermap.org/geo/1.0/direct?q=Dijon&limit=1&appid=test-key');
});

test('it reports a place as not found when geocoding succeeds with no results', function () {
    Http::preventStrayRequests();
    config(['services.openweather.key' => 'test-key']);
    Http::fake([
        'api.openweathermap.org/geo/1.0/direct*' => Http::response([]),
    ]);

    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/dashboard')
        ->post('/geocode', ['place' => 'Dijon']);

    $response
        ->assertRedirect('/dashboard')
        ->assertSessionHasErrors([
            'place' => 'Place not found',
        ]);
});
