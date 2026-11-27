<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\Topic;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Illuminate\Support\Facades\DB;

it('displays all 12 Plaudertische on the home page for guests', function (): void {
    $this->seed(CategorySeeder::class);

    $response = $this->get(route('home'));

    $response->assertSuccessful()
        ->assertSee('Plauderecke & Alltagspläuschchen')
        ->assertSee('Weltgeschehen & Politik am Runden Tisch')
        ->assertSee('An welchen Plaudertisch möchtest du dich heute setzen?');
});

it('separates pinned, active, and archived topics across table sections', function (): void {
    $category = Category::factory()->create(['slug' => 'test-tisch']);

    $pinned = Topic::factory()->pinned()->create([
        'category_id' => $category->id,
        'title' => 'Angehefteter Herzensplausch',
    ]);

    $active = Topic::factory()->create([
        'category_id' => $category->id,
        'title' => 'Laufender Alltagsplausch',
    ]);

    $archived = Topic::factory()->locked()->create([
        'category_id' => $category->id,
        'title' => 'Archivierte Erinnerung',
    ]);

    $this->get(route('tables.show', ['category' => $category, 'bereich' => 'aktuell']))
        ->assertSuccessful()
        ->assertSee($active->title)
        ->assertDontSee($pinned->title);

    $this->get(route('tables.show', ['category' => $category, 'bereich' => 'herzen']))
        ->assertSuccessful()
        ->assertSee($pinned->title)
        ->assertDontSee($active->title);

    $this->get(route('tables.show', ['category' => $category, 'bereich' => 'album']))
        ->assertSuccessful()
        ->assertSee($archived->title);
});

it('displays an archived Herzensplausch in both herzen and album sections with both badges', function (): void {
    $category = Category::factory()->create(['slug' => 'erinnerungs-tisch']);

    $pinnedArchived = Topic::factory()->pinned()->locked()->create([
        'category_id' => $category->id,
        'title' => 'Archivierter Herzensplausch',
    ]);

    $this->get(route('tables.show', ['category' => $category, 'bereich' => 'herzen']))
        ->assertSuccessful()
        ->assertSee($pinnedArchived->title)
        ->assertSee('💛 Herzensplausch')
        ->assertSee('📚 Im Erinnerungsalbum');

    $this->get(route('tables.show', ['category' => $category, 'bereich' => 'album']))
        ->assertSuccessful()
        ->assertSee($pinnedArchived->title)
        ->assertSee('💛 Herzensplausch')
        ->assertSee('📚 Im Erinnerungsalbum');
});

it('renders anonymized author name when user_id is null (DSGVO nullOnDelete)', function (): void {
    $topic = Topic::factory()->create(['user_id' => null]);
    Post::factory()->create(['topic_id' => $topic->id, 'user_id' => null]);

    $response = $this->get(route('topics.show', $topic));

    $response->assertSuccessful()
        ->assertSee('Ehemaliges Stübchen-Mitglied')
        ->assertSee('DSGVO-Anonymisiert');
});

it('searches topics across all tables by keyword and shows short table tags and sort options', function (): void {
    $category = Category::factory()->create([
        'sort_order' => 4,
        'name' => 'Rezeptbüchlein & Küchenduft',
        'tag' => 'Kochen & Backen',
    ]);
    $matching = Topic::factory()->create([
        'category_id' => $category->id,
        'title' => 'Omas gedeckter Apfelkuchen',
    ]);
    $other = Topic::factory()->create(['title' => 'Gartenarbeit im Herbst']);

    $response = $this->get(route('search', ['q' => 'Apfelkuchen']));

    $response->assertSuccessful()
        ->assertSee('Plausch suchen:')
        ->assertSee('1 Treffer für „Apfelkuchen“')
        ->assertSee('Gefundene Plauschrunden an allen 12 Plaudertischen')
        ->assertSee('#4')
        ->assertSee('Kochen & Backen')
        ->assertDontSee('Rezeptbüchlein & Küchenduft')
        ->assertSee('☕ Nach Wertschätzung')
        ->assertSee('🪑 Nach Gegenstimmen')
        ->assertSee($matching->title)
        ->assertDontSee($other->title);
});

it('displays the short table tag instead of the full table name in thread view', function (): void {
    $category = Category::factory()->create([
        'sort_order' => 8,
        'name' => 'Tierische Weggefährten (Pfötchen & Gefieder)',
        'tag' => 'Tierfreunde',
    ]);
    $topic = Topic::factory()->create(['category_id' => $category->id]);

    $this->get(route('topics.show', $topic))
        ->assertSuccessful()
        ->assertSee('#8')
        ->assertSee('Tierfreunde')
        ->assertDontSee('Tierische Weggefährten (Pfötchen & Gefieder)');
});

it('sorts search results using the same sort options as table views while preserving the query', function (): void {
    $negativeScoreMiddle = Topic::factory()->create([
        'title' => 'Kuchen ohne Zucker',
        'score' => -3,
        'created_at' => now()->subDay(),
    ]);
    $zeroScoreNewest = Topic::factory()->create([
        'title' => 'Kuchen am Sonntag',
        'score' => 0,
        'created_at' => now()->subHour(),
    ]);
    $highScoreOldest = Topic::factory()->create([
        'title' => 'Kuchen aus Omas Backbuch',
        'score' => 12,
        'created_at' => now()->subDays(3),
        'last_activity_at' => now()->subHours(8)->subMinutes(5),
    ]);

    $this->get(route('search', ['q' => 'Kuchen', 'sort' => 'recommended']))
        ->assertSuccessful()
        ->assertSee('☕ 12 Kaffeetassen')
        ->assertSee('☕ 0 Kaffeetassen')
        ->assertDontSee('gehobene Kaffeetassen')
        ->assertDontSee('gehobene Kaffeetasse')
        ->assertSee('vor <strong class="text-amberwarm font-extrabold">8</strong> Stunden', false)
        ->assertSeeInOrder([$highScoreOldest->title, $zeroScoreNewest->title, $negativeScoreMiddle->title]);

    $this->get(route('search', ['q' => 'Kuchen', 'sort' => 'newest']))
        ->assertSuccessful()
        ->assertSeeInOrder([$zeroScoreNewest->title, $negativeScoreMiddle->title, $highScoreOldest->title]);

    $this->get(route('search', ['q' => 'Kuchen', 'sort' => 'oldest']))
        ->assertSuccessful()
        ->assertSeeInOrder([$highScoreOldest->title, $negativeScoreMiddle->title, $zeroScoreNewest->title]);

    $this->get(route('search', ['q' => 'Kuchen', 'sort' => 'controversial']))
        ->assertSuccessful()
        ->assertSeeInOrder([$negativeScoreMiddle->title, $zeroScoreNewest->title, $highScoreOldest->title]);
});

it('paginates table topics after 8 entries and highlights page numbers', function (): void {
    $category = Category::factory()->create();

    foreach (range(1, 9) as $number) {
        Topic::factory()->create([
            'category_id' => $category->id,
            'title' => "Tischplausch Nummer {$number}",
            'score' => 100 - ($number * 10),
        ]);
    }

    $this->get(route('tables.show', ['category' => $category, 'bereich' => 'aktuell']))
        ->assertSuccessful()
        ->assertSee('Tischplausch Nummer 1')
        ->assertSee('Tischplausch Nummer 8')
        ->assertDontSee('Tischplausch Nummer 9')
        ->assertSeeInOrder(['Seite', '1', 'von', '2'])
        ->assertSee('text-amberwarm', false)
        ->assertSee('Nächste Seite');

    $this->get(route('tables.show', ['category' => $category, 'bereich' => 'aktuell', 'aktuell_page' => 2]))
        ->assertSuccessful()
        ->assertSee('Tischplausch Nummer 9')
        ->assertDontSee('Tischplausch Nummer 1')
        ->assertSeeInOrder(['Seite', '2', 'von', '2'])
        ->assertSee('Vorherige Seite');
});

it('paginates search results after 8 entries while preserving query and sort', function (): void {
    foreach (range(1, 9) as $number) {
        Topic::factory()->create([
            'title' => "Suchplausch Apfelstrudel {$number}",
            'score' => 100 - ($number * 10),
        ]);
    }

    $this->get(route('search', ['q' => 'Apfelstrudel', 'sort' => 'recommended']))
        ->assertSuccessful()
        ->assertSee('9 Treffer für „Apfelstrudel“')
        ->assertSee('Suchplausch Apfelstrudel 1')
        ->assertSee('Suchplausch Apfelstrudel 8')
        ->assertDontSee('Suchplausch Apfelstrudel 9')
        ->assertSeeInOrder(['Seite', '1', 'von', '2']);

    $this->get(route('search', ['q' => 'Apfelstrudel', 'sort' => 'recommended', 'page' => 2]))
        ->assertSuccessful()
        ->assertSee('Suchplausch Apfelstrudel 9')
        ->assertDontSee('Suchplausch Apfelstrudel 1')
        ->assertSeeInOrder(['Seite', '2', 'von', '2']);
});

it('avoids N+1 topic queries when rendering a thread with multiple replies owned by the member', function (): void {
    $member = User::factory()->create();
    $topic = Topic::factory()->create();

    Post::factory()->count(8)->create([
        'topic_id' => $topic->id,
        'user_id' => $member->id,
    ]);

    DB::flushQueryLog();
    DB::enableQueryLog();

    $this->actingAs($member)
        ->get(route('topics.show', $topic))
        ->assertSuccessful();

    $topicQueries = collect(DB::getQueryLog())
        ->filter(static fn (array $entry): bool => str_contains(strtolower($entry['query']), 'from "topics"'))
        ->count();

    DB::disableQueryLog();

    expect($topicQueries)->toBe(1);
});
