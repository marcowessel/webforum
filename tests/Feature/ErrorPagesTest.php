<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpKernel\Exception\HttpException;

uses(RefreshDatabase::class);

it('renders the custom PlauderStuebchen 404 page with fallback overview button on direct access', function (): void {
    $response = $this->get('/tische/045930');

    $response->assertNotFound()
        ->assertSee('Das PlauderStübchen')
        ->assertSee('Dieser Platz ist leider leer')
        ->assertSee('Zur Übersicht aller Plaudertische')
        ->assertDontSee('Wieder zurück')
        ->assertSee('Fehler-Code: 404');
});

it('shows a single back link to the previous internal page when coming from within the forum', function (): void {
    $previousUrl = route('home').'/tische/plauderecke';

    $response = $this->from($previousUrl)->get('/tische/045930');

    $response->assertNotFound()
        ->assertSee('Wieder zurück')
        ->assertSee($previousUrl)
        ->assertDontSee('Zur Übersicht aller Plaudertische');
});

it('shows a single back link using session previous URL after manual address-bar navigation', function (): void {
    $category = Category::factory()->create(['slug' => 'schatzkaestchen-der-erinnerungen']);
    $tableUrl = route('tables.show', $category);

    $this->get($tableUrl)->assertSuccessful();

    $response = $this->get('/tische/schatzkaestchen-der-erinnerungen/jsdf');

    $response->assertNotFound()
        ->assertSee('Wieder zurück')
        ->assertSee($tableUrl)
        ->assertDontSee('Zur Übersicht aller Plaudertische');
});

it('ignores external referers and falls back to the overview button', function (): void {
    $response = $this->from('https://example.org/extern')->get('/tische/045930');

    $response->assertNotFound()
        ->assertSee('Zur Übersicht aller Plaudertische')
        ->assertDontSee('Wieder zurück')
        ->assertDontSee('https://example.org/extern');
});

it('preserves authenticated user state in header on unknown fallback URLs', function (): void {
    $user = User::factory()->create(['name' => 'GartenfreundHans']);

    $response = $this->actingAs($user)->get('/eine-unbekannte-seite-im-stuebchen');

    $response->assertNotFound()
        ->assertSee('Dieser Platz ist leider leer')
        ->assertSee('GartenfreundHans')
        ->assertSee('Für heute verabschieden');
});

it('renders the custom 403 page when authorization fails', function (): void {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $category = Category::factory()->create();
    $topic = Topic::factory()->for($category)->for($owner)->create();
    $post = Post::factory()->for($topic)->for($owner)->create();

    $response = $this->actingAs($otherUser)->patch(route('posts.update', $post), [
        'body' => 'Unbefugte Änderung eines fremden Beitrags.',
    ]);

    $response->assertForbidden()
        ->assertSee('Das PlauderStübchen')
        ->assertSee('Hierfür fehlt dir gerade der Schlüssel')
        ->assertSee('Fehler-Code: 403');
});

it('shows technical debug details only when app debug mode is enabled', function (): void {
    config(['app.debug' => true]);

    $debugResponse = $this->get('/tische/unbekannt-debug');

    $debugResponse->assertNotFound()
        ->assertSee('Technische Angaben (nur im Entwicklermodus sichtbar)');

    config(['app.debug' => false]);

    $prodResponse = $this->get('/tische/unbekannt-prod');

    $prodResponse->assertNotFound()
        ->assertDontSee('Technische Angaben (nur im Entwicklermodus sichtbar)');
});

it('renders 419, 429, 500, and 503 error views cleanly without requiring database access on 5xx pages', function (string $view, string $expectedHeading, string $expectedAction, bool $isMinimal): void {
    $statusCode = (int) str_replace('errors.', '', $view);
    $html = view($view, ['exception' => new HttpException($statusCode)])->render();

    expect($html)
        ->toContain('Das PlauderStübchen')
        ->toContain($expectedHeading)
        ->toContain($expectedAction)
        ->toContain("Fehler-Code: {$statusCode}");

    if ($isMinimal) {
        expect($html)->not->toContain('Ins Stübchen eintreten');
    }
})->with([
    '419 session expired' => ['errors.419', 'Deine kleine Pause war etwas zu lang', 'Seite neu laden', false],
    '429 rate limited' => ['errors.429', 'Kurze Verschnaufpause im Stübchen', 'Gleich noch einmal probieren', false],
    '500 server error' => ['errors.500', 'Im Stübchen hakt es gerade kurz', 'Zur Übersicht aller Plaudertische', true],
    '503 maintenance' => ['errors.503', 'Wir räumen gerade kurz auf', 'Erneut prüfen', true],
]);
