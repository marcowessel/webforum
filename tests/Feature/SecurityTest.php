<?php

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('escapes HTML and script tags in topic and post content to prevent XSS', function (): void {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $xssPayload = '<script>alert("xss")</script>';

    $this->actingAs($user)->post(route('topics.store', $category), [
        'title' => 'Sicherer Titel '.$xssPayload,
        'body' => 'Sicherer Text '.$xssPayload,
    ])->assertRedirect();

    $topic = Topic::query()->latest('id')->firstOrFail();

    $this->actingAs($user)->post(route('posts.store', $topic), [
        'body' => 'Sichere Antwort '.$xssPayload,
    ])->assertRedirect();

    $response = $this->get(route('topics.show', $topic));

    $response->assertSuccessful()
        ->assertDontSee($xssPayload, escape: false)
        ->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', escape: false);
});

it('ignores unexpected role elevation fields during registration', function (): void {
    $this->post(route('register'), [
        'name' => 'NeuesMitglied',
        'password' => 'Birke-Tasse-Sonne-Wald-47',
        'role' => 'admin',
    ])->assertRedirect();

    $user = User::query()->where('name', 'NeuesMitglied')->firstOrFail();

    expect($user->role)->toBe(UserRole::User)
        ->and($user->isStaff())->toBeFalse()
        ->and($user->isAdmin())->toBeFalse();
});

it('regenerates the session identifier on login to prevent session fixation', function (): void {
    $user = User::factory()->create([
        'name' => 'SessionMitglied',
        'password' => 'SonntagsKaffee2026',
    ]);

    $this->get(route('home'))->assertSuccessful();
    $sessionIdBefore = session()->getId();

    $this->post(route('login'), [
        'name' => 'SessionMitglied',
        'password' => 'SonntagsKaffee2026',
    ])->assertRedirect();

    expect(session()->getId())->not->toBe($sessionIdBefore)
        ->and(auth()->id())->toBe($user->id);
});

it('safely ignores manipulated sort query parameters on table and search routes', function (): void {
    $category = Category::factory()->create();
    $topic = Topic::factory()->create([
        'category_id' => $category->id,
        'title' => 'Apfelkuchen Rezept',
    ]);

    $this->get(route('tables.show', ['category' => $category, 'sort' => 'score; DROP TABLE topics;--']))
        ->assertSuccessful()
        ->assertSee($topic->title);

    $this->get(route('search', ['q' => 'Apfelkuchen', 'sort' => '1=1 OR score']))
        ->assertSuccessful()
        ->assertSee($topic->title);
});
