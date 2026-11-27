<?php

use App\Enums\UserRole;
use App\Models\Post;
use App\Models\Topic;
use App\Models\User;
use App\Policies\PostPolicy;
use App\Policies\TopicPolicy;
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

it('forbids a regular member from deleting another members topic or their own archived topic', function (): void {
    $author = User::factory()->create();
    $otherUser = User::factory()->create();
    $openTopic = Topic::factory()->create(['user_id' => $author->id]);
    $lockedTopic = Topic::factory()->locked()->create(['user_id' => $author->id]);

    $this->actingAs($otherUser)
        ->delete(route('topics.destroy', $openTopic))
        ->assertForbidden();

    $this->actingAs($author)
        ->delete(route('topics.destroy', $lockedTopic))
        ->assertForbidden();

    expect(Topic::query()->find($openTopic->id))->not->toBeNull()
        ->and(Topic::query()->find($lockedTopic->id))->not->toBeNull();
});

it('enforces the TopicPolicy permission matrix across roles and lock states', function (
    UserRole $role,
    bool $isAuthor,
    bool $isLocked,
    string $ability,
    bool $expected,
): void {
    $actor = User::factory()->create(['role' => $role]);
    $owner = $isAuthor ? $actor : User::factory()->create();
    $topic = Topic::factory()->create([
        'user_id' => $owner->id,
        'is_locked' => $isLocked,
    ]);

    expect((new TopicPolicy)->{$ability}($actor, $topic))->toBe($expected);
})->with([
    'member pin open' => [UserRole::User, true, false, 'pin', false],
    'moderator pin open' => [UserRole::Moderator, false, false, 'pin', true],
    'moderator pin locked' => [UserRole::Moderator, false, true, 'pin', true],
    'admin pin open' => [UserRole::Admin, false, false, 'pin', true],
    'admin pin locked' => [UserRole::Admin, false, true, 'pin', true],
    'member lock open' => [UserRole::User, true, false, 'lock', false],
    'moderator lock open' => [UserRole::Moderator, false, false, 'lock', true],
    'moderator lock locked' => [UserRole::Moderator, false, true, 'lock', false],
    'admin lock open' => [UserRole::Admin, false, false, 'lock', true],
    'member unlock locked' => [UserRole::User, true, true, 'unlock', false],
    'moderator unlock locked' => [UserRole::Moderator, false, true, 'unlock', false],
    'admin unlock locked' => [UserRole::Admin, false, true, 'unlock', true],
    'admin unlock open' => [UserRole::Admin, false, false, 'unlock', false],
    'author update open' => [UserRole::User, true, false, 'update', true],
    'author update locked' => [UserRole::User, true, true, 'update', false],
    'other update open' => [UserRole::User, false, false, 'update', false],
    'author delete open' => [UserRole::User, true, false, 'delete', true],
    'author delete locked' => [UserRole::User, true, true, 'delete', false],
    'moderator delete locked' => [UserRole::Moderator, false, true, 'delete', true],
    'member reply open' => [UserRole::User, false, false, 'reply', true],
    'member reply locked' => [UserRole::User, false, true, 'reply', false],
    'moderator reply locked' => [UserRole::Moderator, false, true, 'reply', false],
    'admin reply locked' => [UserRole::Admin, false, true, 'reply', false],
    'member vote open' => [UserRole::User, false, false, 'vote', true],
    'member vote locked' => [UserRole::User, false, true, 'vote', false],
    'admin vote locked' => [UserRole::Admin, false, true, 'vote', false],
]);

it('enforces PostPolicy lock and ownership rules across roles', function (
    UserRole $role,
    bool $isAuthor,
    bool $isLocked,
    string $ability,
    bool $expected,
): void {
    $actor = User::factory()->create(['role' => $role]);
    $owner = $isAuthor ? $actor : User::factory()->create();
    $topic = Topic::factory()->create(['is_locked' => $isLocked]);
    $post = Post::factory()->create([
        'topic_id' => $topic->id,
        'user_id' => $owner->id,
    ]);

    expect((new PostPolicy)->{$ability}($actor, $post))->toBe($expected);
})->with([
    'author update open post' => [UserRole::User, true, false, 'update', true],
    'author update locked post' => [UserRole::User, true, true, 'update', false],
    'other update open post' => [UserRole::User, false, false, 'update', false],
    'author delete open post' => [UserRole::User, true, false, 'delete', true],
    'author delete locked post' => [UserRole::User, true, true, 'delete', false],
    'moderator update locked post' => [UserRole::Moderator, false, true, 'update', true],
    'admin delete locked post' => [UserRole::Admin, false, true, 'delete', true],
    'member vote open post' => [UserRole::User, false, false, 'vote', true],
    'member vote locked post' => [UserRole::User, false, true, 'vote', false],
    'admin vote locked post' => [UserRole::Admin, false, true, 'vote', false],
]);

it('allows moderators to toggle Herzensplausch on open topics and forbids regular members', function (): void {
    $member = User::factory()->create();
    $moderator = User::factory()->moderator()->create();
    $topic = Topic::factory()->create(['is_pinned' => false, 'is_locked' => false]);

    $this->actingAs($member)
        ->patch(route('topics.pin', $topic))
        ->assertForbidden();

    expect($topic->fresh()->is_pinned)->toBeFalse();

    $this->actingAs($moderator)
        ->patch(route('topics.pin', $topic))
        ->assertRedirect(route('topics.show', $topic));

    expect($topic->fresh()->is_pinned)->toBeTrue();

    $this->actingAs($moderator)
        ->patch(route('topics.pin', $topic))
        ->assertRedirect(route('topics.show', $topic));

    expect($topic->fresh()->is_pinned)->toBeFalse();
});

it('archives a pinned topic into Erinnerungsalbum preserving is_pinned and allows only admins to unlock it', function (): void {
    $member = User::factory()->create();
    $moderator = User::factory()->moderator()->create();
    $admin = User::factory()->admin()->create();
    $topic = Topic::factory()->pinned()->create(['is_locked' => false]);

    $this->actingAs($member)
        ->patch(route('topics.lock', $topic))
        ->assertForbidden();

    $this->actingAs($moderator)
        ->patch(route('topics.lock', $topic))
        ->assertRedirect(route('topics.show', $topic));

    expect($topic->fresh())
        ->is_locked->toBeTrue()
        ->is_pinned->toBeTrue();

    // Moderators can still toggle Herzensplausch on archived topics, but cannot unlock them.
    $this->actingAs($moderator)
        ->patch(route('topics.pin', $topic))
        ->assertRedirect(route('topics.show', $topic));

    expect($topic->fresh()->is_pinned)->toBeFalse();

    $this->actingAs($moderator)
        ->patch(route('topics.unlock', $topic))
        ->assertForbidden();

    expect($topic->fresh()->is_locked)->toBeTrue();

    // Only admins can reopen an archived topic.
    $this->actingAs($admin)
        ->patch(route('topics.unlock', $topic))
        ->assertRedirect(route('topics.show', $topic));

    expect($topic->fresh()->is_locked)->toBeFalse();
});
