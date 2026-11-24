<?php

use App\Models\Post;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('forbids a regular member from editing or deleting another members post', function (): void {
    $author = User::factory()->create();
    $otherUser = User::factory()->create();
    $post = Post::factory()->create(['user_id' => $author->id, 'body' => 'Original']);

    $this->actingAs($otherUser)
        ->patch(route('posts.update', $post), ['body' => 'Geändert'])
        ->assertForbidden();

    $this->actingAs($otherUser)
        ->delete(route('posts.destroy', $post))
        ->assertForbidden();

    expect($post->fresh()->body)->toBe('Original');
});

it('forbids a regular member from editing another members topic', function (): void {
    $author = User::factory()->create();
    $otherUser = User::factory()->create();
    $topic = Topic::factory()->create([
        'user_id' => $author->id,
        'title' => 'Originaltitel',
        'body' => 'Originaler Eröffnungstext.',
    ]);

    $this->actingAs($otherUser)
        ->patch(route('topics.update', $topic), [
            'title' => 'Fremdänderung',
            'body' => 'Fremder Text lang genug.',
        ])
        ->assertForbidden();

    expect($topic->fresh()->title)->toBe('Originaltitel');
});

it('allows a moderator to edit or delete any post and topic', function (): void {
    $author = User::factory()->create();
    $moderator = User::factory()->moderator()->create();
    $topic = Topic::factory()->create(['user_id' => $author->id]);
    $post = Post::factory()->create(['topic_id' => $topic->id, 'user_id' => $author->id]);

    $this->actingAs($moderator)
        ->patch(route('posts.update', $post), ['body' => 'Moderiert angepasst'])
        ->assertRedirect();

    expect($post->fresh()->body)->toBe('Moderiert angepasst');

    $this->actingAs($moderator)
        ->delete(route('posts.destroy', $post))
        ->assertRedirect();

    expect(Post::query()->find($post->id))->toBeNull();

    $this->actingAs($moderator)
        ->patch(route('topics.update', $topic), [
            'title' => 'Moderierter Plauschtitel',
            'body' => 'Moderierter Eröffnungstext.',
        ])
        ->assertRedirect();

    expect($topic->fresh()->title)->toBe('Moderierter Plauschtitel');

    $this->actingAs($moderator)
        ->delete(route('topics.destroy', $topic))
        ->assertRedirect();

    expect(Topic::query()->find($topic->id))->toBeNull();
});
