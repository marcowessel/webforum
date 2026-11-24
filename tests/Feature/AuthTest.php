<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('allows a guest to register in one step without an email address and logs them in', function (): void {
    $response = $this->post(route('register'), [
        'name' => 'Gartenfreund_Hans',
        'password' => 'Birke-Tasse-Sonne-Wald-47',
        'remember' => '1',
    ]);

    $response->assertRedirect();
    $this->assertAuthenticated();

    $user = User::query()->where('name', 'Gartenfreund_Hans')->first();
    expect($user)->not->toBeNull()
        ->and($user->email)->toBeNull()
        ->and($user->role)->toBe(UserRole::User)
        ->and(Hash::check('Birke-Tasse-Sonne-Wald-47', $user->password))->toBeTrue();
});

it('rejects duplicate nicknames during registration regardless of letter casing', function (): void {
    User::factory()->create(['name' => 'Gartenfreund_Hans']);

    $response = $this->post(route('register'), [
        'name' => 'gartenfreund_hans',
        'password' => 'Birke-Tasse-Sonne-Wald-47',
    ]);

    $response->assertSessionHasErrors('name');
    $this->assertGuest();
});

it('allows an existing member to log in with their nickname and log out', function (): void {
    $user = User::factory()->create([
        'name' => 'Anna_S',
        'password' => 'SonntagsKaffee2026',
    ]);

    $loginResponse = $this->post(route('login'), [
        'name' => 'anna_s',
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
        'name' => 'Anna_S',
        'password' => 'SonntagsKaffee2026',
    ]);

    $response = $this->post(route('login'), [
        'name' => 'Anna_S',
        'password' => 'FalschesPasswort',
    ]);

    $response->assertSessionHasErrors('name', null, 'login');
    $this->assertGuest();
});
