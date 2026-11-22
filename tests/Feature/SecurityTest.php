<?php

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

    $response = $this->get(route('topics.show', $topic));

    $response->assertSuccessful()
        ->assertDontSee($xssPayload, escape: false)
        ->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', escape: false);
});
