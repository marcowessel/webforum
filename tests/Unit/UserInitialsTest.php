<?php

use App\Models\Post;
use App\Models\Topic;
use App\Models\User;

it('derives two-letter avatar initials consistently for all nickname styles', function (string $name, string $expected): void {
    $user = new User(['name' => $name]);

    expect($user->initials())->toBe($expected);
})->with([
    'CamelCase two words' => ['GartenfreundHans', 'GH'],
    'CamelCase with digits' => ['HeimatfreundLavendel61', 'HL'],
    'CamelCase short suffix' => ['BrigitteS', 'BS'],
    'CamelCase with umlaut' => ['KräuterfeeMartha', 'KM'],
    'all lowercase' => ['gartenfreundhans', 'GA'],
    'all lowercase starting with umlaut' => ['äpfelchen', 'ÄP'],
    'all uppercase' => ['HANS', 'HA'],
    'leading digits then lowercase' => ['99hans', '99'],
    'leading digits then CamelCase' => ['99Hans', '9H'],
    'single character' => ['x', 'X'],
    'whitespace only fallback' => ['   ', 'SM'],
]);

it('shares DSGVO fallback author presentation between Topic and Post via HasAuthorPresentation', function (): void {
    $user = new User(['name' => 'GartenfreundHans']);

    $topicWithUser = new Topic;
    $topicWithUser->setRelation('user', $user);

    $postWithUser = new Post;
    $postWithUser->setRelation('user', $user);

    $anonymizedTopic = new Topic;
    $anonymizedTopic->setRelation('user', null);

    $anonymizedPost = new Post;
    $anonymizedPost->setRelation('user', null);

    expect($topicWithUser->authorDisplayName())->toBe('GartenfreundHans')
        ->and($topicWithUser->authorInitials())->toBe('GH')
        ->and($postWithUser->authorDisplayName())->toBe('GartenfreundHans')
        ->and($postWithUser->authorInitials())->toBe('GH')
        ->and($anonymizedTopic->authorDisplayName())->toBe('Ehemaliges Stübchen-Mitglied')
        ->and($anonymizedTopic->authorInitials())->toBe('🕊️')
        ->and($anonymizedPost->authorDisplayName())->toBe('Ehemaliges Stübchen-Mitglied')
        ->and($anonymizedPost->authorInitials())->toBe('🕊️');
});
