<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('allows a guest to register in one step without an email address and logs them in', function (): void {
    $response = $this->post(route('register'), [
        'name' => 'GartenfreundHans',
        'password' => 'Birke-Tasse-Sonne-Wald-47',
        'remember' => '1',
    ]);

    $response->assertRedirect();
    $this->assertAuthenticated();

    $user = User::query()->where('name', 'GartenfreundHans')->first();
    expect($user)->not->toBeNull()
        ->and($user->email)->toBeNull()
        ->and($user->role)->toBe(UserRole::User)
        ->and(Hash::check('Birke-Tasse-Sonne-Wald-47', $user->password))->toBeTrue();
});

it('accepts nicknames with German umlauts, eszett, and digits during registration', function (): void {
    $response = $this->post(route('register'), [
        'name' => 'KräuterfeeMorgengruß42',
        'password' => 'Birke-Tasse-Sonne-Wald-47',
    ]);

    $response->assertRedirect();
    $this->assertAuthenticated();
    expect(User::query()->where('name', 'KräuterfeeMorgengruß42')->exists())->toBeTrue();
});

it('rejects nicknames containing spaces or special characters during registration', function (string $invalidName): void {
    $response = $this->post(route('register'), [
        'name' => $invalidName,
        'password' => 'Birke-Tasse-Sonne-Wald-47',
    ]);

    $response->assertSessionHasErrors('name');
    $this->assertGuest();
})->with([
    'space' => ['Gartenfreund Hans'],
    'underscore' => ['Gartenfreund_Hans'],
    'hyphen' => ['Gartenfreund-Hans'],
    'dot' => ['BrigitteS.'],
    'exclamation' => ['Hans!'],
]);

it('rejects duplicate nicknames during registration regardless of letter casing', function (): void {
    User::factory()->create(['name' => 'GartenfreundHans']);

    $response = $this->post(route('register'), [
        'name' => 'gartenfreundhans',
        'password' => 'Birke-Tasse-Sonne-Wald-47',
    ]);

    $response->assertSessionHasErrors('name');
    $this->assertGuest();
});

it('allows an existing member to log in with their nickname and log out', function (): void {
    $user = User::factory()->create([
        'name' => 'AnnaS',
        'password' => 'SonntagsKaffee2026',
    ]);

    $loginResponse = $this->post(route('login'), [
        'name' => 'annas',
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
        'name' => 'AnnaS',
        'password' => 'SonntagsKaffee2026',
    ]);

    $response = $this->post(route('login'), [
        'name' => 'AnnaS',
        'password' => 'FalschesPasswort',
    ]);

    $response->assertSessionHasErrors('name', null, 'login');
    $this->assertGuest();
});

it('rate limits failed login attempts after five tries', function (): void {
    User::factory()->create([
        'name' => 'AnnaS',
        'password' => 'SonntagsKaffee2026',
    ]);

    for ($i = 0; $i < 5; $i++) {
        $this->post(route('login'), [
            'name' => 'AnnaS',
            'password' => 'FalschesPasswort',
        ])->assertSessionHasErrors('name', null, 'login');
    }

    $blocked = $this->post(route('login'), [
        'name' => 'AnnaS',
        'password' => 'SonntagsKaffee2026',
    ]);

    $blocked->assertSessionHasErrors('name', null, 'login');
    $this->assertGuest();
});

it('rate limits repeated registration attempts from the same ip', function (): void {
    for ($i = 1; $i <= 5; $i++) {
        $this->post(route('register'), [
            'name' => "Mitglied{$i}",
            'password' => 'Birke-Tasse-Sonne-Wald-47',
        ])->assertRedirect();

        $this->post(route('logout'));
    }

    $blocked = $this->post(route('register'), [
        'name' => 'Mitglied6',
        'password' => 'Birke-Tasse-Sonne-Wald-47',
    ]);

    $blocked->assertSessionHasErrors('name');
    $this->assertGuest();
});

it('puts login form request validation errors into the login error bag', function (): void {
    $response = $this->from(route('home'))->post(route('login'), [
        'name' => '',
        'password' => '',
    ]);

    $response->assertRedirect(route('home'))
        ->assertSessionHasErrors(['name', 'password'], null, 'login');
    $this->assertGuest();
});

it('renders registration validation errors inside the registration form and not on the homepage', function (): void {
    $response = $this->followingRedirects()
        ->from(route('home'))
        ->post(route('register'), [
            'name' => 'GartenfreundHans',
            'password' => 'kurz',
        ]);

    $response->assertSuccessful()
        ->assertSee('data-auth-error-tab="register"', false)
        ->assertSee('Dein Passwort sollte mindestens 8 Zeichen lang sein.');

    $html = $response->getContent();
    $mainStart = strpos($html, '<main id="hauptinhalt"');
    $mainEnd = strpos($html, '</main>');
    $mainContent = substr($html, $mainStart, $mainEnd - $mainStart);

    expect($mainContent)->not->toContain('Dein Passwort sollte mindestens 8 Zeichen lang sein.');
});

it('renders login errors inside the login form and keeps old name scoped to login', function (): void {
    User::factory()->create([
        'name' => 'AnnaS',
        'password' => 'SonntagsKaffee2026',
    ]);

    $response = $this->followingRedirects()
        ->from(route('home'))
        ->post(route('login'), [
            'name' => 'AnnaS',
            'password' => 'FalschesPasswort',
        ]);

    $response->assertSuccessful()
        ->assertSee('data-auth-error-tab="login"', false)
        ->assertSee('Dieser Rufname oder das Passwort stimmt leider nicht.');

    $html = $response->getContent();
    $registerFormStart = strpos($html, 'id="form-register"');
    $loginFormStart = strpos($html, 'id="form-login"');
    $registerFormHtml = substr($html, $registerFormStart, $loginFormStart - $registerFormStart);
    $loginFormHtml = substr($html, $loginFormStart);

    expect($registerFormHtml)->not->toContain('Dieser Rufname oder das Passwort stimmt leider nicht.')
        ->and($registerFormHtml)->not->toContain('value="AnnaS"')
        ->and($loginFormHtml)->toContain('Dieser Rufname oder das Passwort stimmt leider nicht.')
        ->and($loginFormHtml)->toContain('value="AnnaS"');
});
