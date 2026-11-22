<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('allows a guest to register in one step and logs them in', function (): void {
    $response = $this->post(route('register'), [
        'name' => 'Gartenfreund_Hans',
        'email' => 'hans@beispiel.test',
        'password' => 'ApfelkuchenMitSahne',
        'remember' => '1',
    ]);

    $response->assertRedirect();
    $this->assertAuthenticated();

    $user = User::query()->where('email', 'hans@beispiel.test')->first();
    expect($user)->not->toBeNull()
        ->and($user->name)->toBe('Gartenfreund_Hans')
        ->and($user->role)->toBe(UserRole::User)
        ->and(Hash::check('ApfelkuchenMitSahne', $user->password))->toBeTrue();
});

it('rejects duplicate email addresses during registration', function (): void {
    User::factory()->create(['email' => 'bereits@beispiel.test']);

    $response = $this->post(route('register'), [
        'name' => 'Neues_Mitglied',
        'email' => 'bereits@beispiel.test',
        'password' => 'ApfelkuchenMitSahne',
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});

it('allows an existing member to log in and log out', function (): void {
    $user = User::factory()->create([
        'email' => 'anna@beispiel.test',
        'password' => 'SonntagsKaffee2026',
    ]);

    $loginResponse = $this->post(route('login'), [
        'email' => 'anna@beispiel.test',
        'password' => 'SonntagsKaffee2026',
    ]);

    $loginResponse->assertRedirect();
    $this->assertAuthenticatedAs($user);

    $logoutResponse = $this->post(route('logout'));
    $logoutResponse->assertRedirect(route('home'));
    $this->assertGuest();
});

it('rejects invalid login credentials', function (): void {
    User::factory()->create([
        'email' => 'anna@beispiel.test',
        'password' => 'SonntagsKaffee2026',
    ]);

    $response = $this->post(route('login'), [
        'email' => 'anna@beispiel.test',
        'password' => 'FalschesGeheimwort',
    ]);

    $response->assertSessionHasErrors('email', null, 'login');
    $this->assertGuest();
});
