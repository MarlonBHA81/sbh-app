<?php

// CB-1: per-user API responses must never be storable by a browser, service
// worker or CDN, and must declare what they vary on.
test('authenticated API responses forbid caching and vary on the caller', function () {
    $user = userWithProfile();

    $response = $this->actingAs($user)->getJson('/api/v1/me')->assertOk();

    expect($response->headers->get('Cache-Control'))->toContain('no-store')->toContain('private');

    $vary = strtolower(implode(',', $response->headers->all('vary')));
    expect($vary)->toContain('cookie')->toContain('authorization')->toContain('x-profile-id');
});

test('feed and notification responses are not cacheable', function () {
    $user = userWithProfile();

    foreach (['/api/v1/notifications', '/api/v1/feeds/following'] as $uri) {
        $response = $this->actingAs($user)->getJson($uri)->assertOk();

        expect($response->headers->get('Cache-Control'))->toContain('no-store');
    }
});

test('an unauthenticated rejection is never shared-cacheable', function () {
    // Rejected by the auth middleware before ours runs; it carries no user
    // data, and Laravel marks it private.
    $response = $this->getJson('/api/v1/me')->assertUnauthorized();

    expect($response->headers->get('Cache-Control'))->toContain('private');
});
