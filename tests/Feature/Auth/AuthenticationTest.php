<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('login screen can be rendered', function () {
    $response = $this->get('/login');
    $response->assertStatus(200);
});

test('users can authenticate using the login screen', function () {
    User::create([
        'name'     => 'Test User',
        'username' => 'testuser',
        'password' => Hash::make('password'),
        'role'     => 'kasir'
    ]);

    $response = $this->post('/login', [
        'username' => 'testuser',
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect('/dashboard');
});

test('users can not authenticate with invalid password', function () {
    User::create([
        'name'     => 'Test User2',
        'username' => 'testuser2',
        'password' => Hash::make('password'),
        'role'     => 'kasir'
    ]);

    $this->post('/login', [
        'username' => 'testuser2',
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::create([
        'name'     => 'Test User3',
        'username' => 'testuser3',
        'password' => Hash::make('password'),
        'role'     => 'kasir'
    ]);

    $response = $this->actingAs($user)->get('/logout');

    $this->assertGuest();
    $response->assertRedirect('/login');
});