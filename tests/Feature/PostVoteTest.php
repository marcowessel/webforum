<?php

use App\Models\Post;
use App\Models\Topic;
use App\Models\User;

it('toggles, switches, and removes appreciation votes on replies accurately', function (): void {
    $user = User::factory()->create();
    $post = Post::factory()->create(['score' => 0, 'helpful_count' => 0]);

    $this->actingAs($user)
        ->post(route('posts.vote', $post), ['value' => 1])
        ->assertRedirect();

    expect($post->fresh()->score)->toBe(1)
        ->and($post->fresh()->helpful_count)->toBe(1);

    $this->actingAs($user)
        ->post(route('posts.vote', $post), ['value' => -1])
        ->assertRedirect();

    expect($post->fresh()->score)->toBe(-1)
        ->and($post->fresh()->helpful_count)->toBe(0);

    $this->actingAs($user)
        ->post(route('posts.vote', $post), ['value' => -1])
        ->assertRedirect();

    expect($post->fresh()->score)->toBe(0)
        ->and($post->fresh()->helpful_count)->toBe(0);
});

it('toggles appreciation votes on opening topic posts accurately', function (): void {
    $user = User::factory()->create();
    $topic = Topic::factory()->create(['score' => 10]);

    $this->actingAs($user)
        ->post(route('topics.vote', $topic), ['value' => 1])
        ->assertRedirect();

    expect($topic->fresh()->score)->toBe(11);

    $this->actingAs($user)
        ->post(route('topics.vote', $topic), ['value' => -1])
        ->assertRedirect();

    expect($topic->fresh()->score)->toBe(9);

    $this->actingAs($user)
        ->post(route('topics.vote', $topic), ['value' => -1])
        ->assertRedirect();

    expect($topic->fresh()->score)->toBe(10);
});

it('rejects invalid vote values and redirects guests attempting to vote', function (): void {
    $user = User::factory()->create();
    $topic = Topic::factory()->create(['score' => 5]);
    $post = Post::factory()->create(['topic_id' => $topic->id, 'score' => 2, 'helpful_count' => 2]);

    $this->post(route('topics.vote', $topic), ['value' => 1])->assertRedirect();
    $this->post(route('posts.vote', $post), ['value' => 1])->assertRedirect();

    $this->actingAs($user)
        ->post(route('topics.vote', $topic), ['value' => 5])
        ->assertSessionHasErrors('value');

    $this->actingAs($user)
        ->post(route('posts.vote', $post), ['value' => 0])
        ->assertSessionHasErrors('value');

    expect($topic->fresh()->score)->toBe(5)
        ->and($post->fresh()->score)->toBe(2);
});

it('forbids voting on archived topics and replies in the Erinnerungsalbum', function (): void {
    $member = User::factory()->create();
    $admin = User::factory()->admin()->create();
    $topic = Topic::factory()->locked()->create(['score' => 10]);
    $post = Post::factory()->create(['topic_id' => $topic->id, 'score' => 4, 'helpful_count' => 4]);

    $this->actingAs($member)
        ->post(route('topics.vote', $topic), ['value' => 1])
        ->assertForbidden();

    $this->actingAs($admin)
        ->post(route('posts.vote', $post), ['value' => -1])
        ->assertForbidden();

    expect($topic->fresh()->score)->toBe(10)
        ->and($post->fresh()->score)->toBe(4);
});

it('redirects back to page 2 when voting on a reply located on page 2', function (): void {
    $user = User::factory()->create();
    $topic = Topic::factory()->create();

    Post::factory()->count(Post::PER_PAGE)->create([
        'topic_id' => $topic->id,
        'created_at' => now()->subMinutes(5),
    ]);

    $pageTwoPost = Post::factory()->create([
        'topic_id' => $topic->id,
        'created_at' => now(),
    ]);

    $this->actingAs($user)
        ->post(route('posts.vote', $pageTwoPost), ['value' => 1])
        ->assertRedirect(route('topics.show', ['topic' => $topic, 'page' => 2]).'#post-'.$pageTwoPost->id);
});
