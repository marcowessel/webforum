<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('redirects guests when trying to create a topic or post', function (): void {
    $category = Category::factory()->create();
    $topic = Topic::factory()->create(['category_id' => $category->id]);

    $this->post(route('topics.store', $category), [
        'title' => 'Test Titel',
        'body' => 'Test Inhalt lang genug.',
    ])->assertRedirect();

    $this->post(route('posts.store', $topic), [
        'body' => 'Antworttext',
    ])->assertRedirect();

    expect(Topic::query()->count())->toBe(1)
        ->and(Post::query()->count())->toBe(0);
});

it('allows an authenticated member to create a topic and reply to it', function (): void {
    $user = User::factory()->create();
    $category = Category::factory()->create();

    $topicResponse = $this->actingAs($user)->post(route('topics.store', $category), [
        'title' => 'Mein erster Gartenplausch',
        'body' => 'Welche Tomatensorte schmeckt euch am besten?',
    ]);

    $topic = Topic::query()->where('title', 'Mein erster Gartenplausch')->firstOrFail();
    $topicResponse->assertRedirect(route('topics.show', $topic));

    $postResponse = $this->actingAs($user)->post(route('posts.store', $topic), [
        'body' => 'Ich mag Ochsenherz-Tomaten sehr gerne.',
    ]);

    $post = Post::query()->where('topic_id', $topic->id)->firstOrFail();
    $postResponse->assertRedirect(route('topics.show', $topic).'#post-'.$post->id);
});

it('allows an author to update and delete their own reply', function (): void {
    $user = User::factory()->create();
    $topic = Topic::factory()->create();
    $post = Post::factory()->create([
        'topic_id' => $topic->id,
        'user_id' => $user->id,
        'body' => 'Alter Text',
    ]);

    $this->actingAs($user)->patch(route('posts.update', $post), [
        'body' => 'Ausgebesserter Text',
    ])->assertRedirect();

    expect($post->fresh()->body)->toBe('Ausgebesserter Text');

    $this->actingAs($user)->delete(route('posts.destroy', $post))
        ->assertRedirect(route('topics.show', $topic));

    expect(Post::query()->find($post->id))->toBeNull();
});

it('forbids regular members from replying to an archived topic', function (): void {
    $user = User::factory()->create();
    $topic = Topic::factory()->locked()->create();

    $this->actingAs($user)->post(route('posts.store', $topic), [
        'body' => 'Versuch einer Antwort im Archiv.',
    ])->assertForbidden();

    expect(Post::query()->count())->toBe(0);
});

it('allows an author to update their own topic title and body without breaking its slug', function (): void {
    $user = User::factory()->create();
    $topic = Topic::factory()->create([
        'user_id' => $user->id,
        'title' => 'Alter Plauschtitel',
        'slug' => 'alter-plauschtitel-abc123',
        'body' => 'Ursprünglicher Eröffnungstext.',
    ]);

    $this->actingAs($user)
        ->patch(route('topics.update', $topic), [
            'title' => 'Ausgebesserter Plauschtitel',
            'body' => 'Überarbeiteter Eröffnungstext für die Runde.',
        ])
        ->assertRedirect(route('topics.show', $topic));

    expect($topic->fresh())
        ->title->toBe('Ausgebesserter Plauschtitel')
        ->body->toBe('Überarbeiteter Eröffnungstext für die Runde.')
        ->slug->toBe('alter-plauschtitel-abc123');
});

it('forbids regular members from updating their own archived topic', function (): void {
    $user = User::factory()->create();
    $topic = Topic::factory()->locked()->create([
        'user_id' => $user->id,
        'title' => 'Archivtitel',
        'body' => 'Archivtext lang genug.',
    ]);

    $this->actingAs($user)
        ->patch(route('topics.update', $topic), [
            'title' => 'Verbotene Änderung',
            'body' => 'Darf im Erinnerungsalbum nicht geändert werden.',
        ])
        ->assertForbidden();

    expect($topic->fresh()->title)->toBe('Archivtitel');
});

it('rate limits creating too many topics in quick succession', function (): void {
    $user = User::factory()->create();
    $category = Category::factory()->create();

    for ($i = 1; $i <= 5; $i++) {
        $this->actingAs($user)->post(route('topics.store', $category), [
            'title' => "Plausch Nummer {$i}",
            'body' => 'Ausreichend langer Einleitungstext für die Runde.',
        ])->assertRedirect();
    }

    $this->actingAs($user)->post(route('topics.store', $category), [
        'title' => 'Sechster Plausch zu schnell',
        'body' => 'Ausreichend langer Einleitungstext für die Runde.',
    ])->assertSessionHasErrors('title');

    expect(Topic::query()->count())->toBe(5);
});

it('rate limits creating too many posts in one minute', function (): void {
    $user = User::factory()->create();
    $topic = Topic::factory()->create();

    for ($i = 1; $i <= 10; $i++) {
        $this->actingAs($user)->post(route('posts.store', $topic), [
            'body' => "Wortmeldung Nummer {$i}",
        ])->assertRedirect();
    }

    $this->actingAs($user)->post(route('posts.store', $topic), [
        'body' => 'Elfte Wortmeldung zu schnell',
    ])->assertSessionHasErrors('body');

    expect(Post::query()->count())->toBe(10);
});

it('renders reply validation errors inside the reply box instead of opening the new topic modal', function (): void {
    $user = User::factory()->create();
    $topic = Topic::factory()->create();

    $response = $this->actingAs($user)
        ->followingRedirects()
        ->from(route('topics.show', $topic))
        ->post(route('posts.store', $topic), [
            'form_context' => 'reply',
            'body' => 'a',
        ]);

    $response->assertSuccessful()
        ->assertSee('Deine Wortmeldung sollte mindestens 3 Zeichen lang sein.')
        ->assertSee('data-scroll-to-error="true"', false);

    $html = $response->getContent();
    $modalStart = strpos($html, 'id="new-topic-modal"');
    $modalTagEnd = strpos($html, '>', $modalStart);
    $modalOpenTag = substr($html, $modalStart, $modalTagEnd - $modalStart);

    expect($modalOpenTag)->toContain('data-open-on-load="false"')
        ->and($modalOpenTag)->not->toContain('is-open');
});

it('renders new topic validation errors inside the new topic modal', function (): void {
    $user = User::factory()->create();
    $category = Category::factory()->create();

    $response = $this->actingAs($user)
        ->followingRedirects()
        ->from(route('tables.show', $category))
        ->post(route('topics.store', $category), [
            'form_context' => 'new_topic',
            'title' => 'Hi',
            'body' => 'Kurz',
        ]);

    $response->assertSuccessful()
        ->assertSee('Die Überschrift sollte mindestens 5 Zeichen lang sein.')
        ->assertSee('Dein Beitrag sollte mindestens 10 Zeichen lang sein.')
        ->assertSee('data-open-on-load="true"', false);
});

it('allows an author to delete their own open topic and redirects to its table', function (): void {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $topic = Topic::factory()->create([
        'category_id' => $category->id,
        'user_id' => $user->id,
    ]);

    $this->actingAs($user)
        ->delete(route('topics.destroy', $topic))
        ->assertRedirect(route('tables.show', $category));

    expect(Topic::query()->find($topic->id))->toBeNull();
});

it('allows an authenticated member to create a topic via the global modal route', function (): void {
    $user = User::factory()->create();
    $category = Category::factory()->create();

    $response = $this->actingAs($user)->post(route('topics.store.global'), [
        'category_id' => $category->id,
        'title' => 'Global gestarteter Plausch',
        'body' => 'Einleitungstext über das globale Modal auf der Startseite.',
    ]);

    $topic = Topic::query()->where('title', 'Global gestarteter Plausch')->firstOrFail();

    $response->assertRedirect(route('topics.show', $topic));
    expect($topic->category_id)->toBe($category->id)
        ->and($topic->user_id)->toBe($user->id);
});

it('redirects to the correct pagination page when creating or updating a reply beyond page 1', function (): void {
    $user = User::factory()->create();
    $topic = Topic::factory()->create();

    Post::factory()->count(Post::PER_PAGE)->create([
        'topic_id' => $topic->id,
        'created_at' => now()->subMinutes(5),
    ]);

    $storeResponse = $this->actingAs($user)->post(route('posts.store', $topic), [
        'body' => 'Sechzehnte Wortmeldung auf Seite 2.',
    ]);

    $newPost = Post::query()->where('body', 'Sechzehnte Wortmeldung auf Seite 2.')->firstOrFail();

    $storeResponse->assertRedirect(route('topics.show', ['topic' => $topic, 'page' => 2]).'#post-'.$newPost->id);

    $updateResponse = $this->actingAs($user)->patch(route('posts.update', $newPost), [
        'body' => 'Ausgebesserte sechzehnte Wortmeldung auf Seite 2.',
    ]);

    $updateResponse->assertRedirect(route('topics.show', ['topic' => $topic, 'page' => 2]).'#post-'.$newPost->id);
});
