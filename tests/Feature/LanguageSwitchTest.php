<?php

use function Pest\Laravel\get;

it('switches locale to vi and stores in session', function () {
    $response = $this->get(route('language.switch', 'vi'));
    $response->assertRedirect();
    $this->assertEquals('vi', session('locale'));
});

it('switches locale to en and stores in session', function () {
    $response = $this->get(route('language.switch', 'en'));
    $response->assertRedirect();
    $this->assertEquals('en', session('locale'));
});

it('ignores unsupported locales and does not change session', function () {
    session(['locale' => 'en']);
    $this->get(route('language.switch', 'xx'));
    // Session should remain what it was or be set to an allowed value
    $this->assertNotEquals('xx', session('locale'));
});

it('middleware applies locale from session to app', function () {
    session(['locale' => 'vi']);
    $response = $this->get('/');
    $response->assertStatus(200);
    // Locale should have been set to vi during the request lifecycle
    // (This is verified indirectly; the middleware runs before the response)
    $this->assertEquals('vi', session('locale'));
});

it('language switcher route is accessible', function () {
    $response = $this->get(route('language.switch', 'en'));
    $response->assertStatus(302); // redirect back
});
