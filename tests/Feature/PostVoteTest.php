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
