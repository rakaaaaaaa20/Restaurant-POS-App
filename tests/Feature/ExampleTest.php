<?php

test('root redirects to login when not authenticated', function () {
    $response = $this->get('/');
    $response->assertRedirect('/login');
});

test('dashboard accessible when authenticated', function () {
    $user = \App\Models\User::factory()->create();
    $response = $this->actingAs($user)->get('/dashboard');
    $response->assertStatus(200);
});