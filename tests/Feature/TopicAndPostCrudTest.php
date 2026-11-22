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
