<?php

declare(strict_types=1);

use App\Models\Artist;
use App\Models\User;

test('an artist can be retrieved', function (): void {
    $user1 = User::factory()->create();

    Artist::create([
        'name' => 'Artist 1',
        'user_id' => $user1->id,
    ]);
    $user2 = User::factory()->create();

    Artist::create([
        'name' => 'Artist 2',
        'user_id' => $user2->id,
    ]);

    $response = $this->getJson('/api/artists');
    $response->assertOk()
        ->assertJsonPath('message', 'Artists retrieved successfully')
        ->assertJsonCount(2, 'data');
});

test('an empty list is returned when there are no artists', function (): void {
    $response = $this->getJson('/api/artists');

    $response->assertOk()
        ->assertJsonPath('message', 'Artists retrieved successfully')
        ->assertJsonCount(0, 'data');
});
