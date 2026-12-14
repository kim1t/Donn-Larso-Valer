<?php

declare(strict_types=1);

use App\Models\Artist;
use App\Models\User;

test('an artist can be retrieved by Id', function (): void {
    $user1 = User::factory()->create();

    $artist = Artist::create([
        'name' => 'Artist 1',
        'user_id' => $user1->id,
    ]);

    $response = $this->getJson('/api/artists/'.$artist->id);
    $response->assertOk()
        ->assertJsonPath('message', 'Artist retrieved successfully')
        ->assertJsonPath('data.id', $artist->id)
        ->assertJsonPath('data.name', 'Artist 1');
});

test('An error is returned when an artist does not exist', function (): void {
    $response = $this->getJson('/api/artists/21');

    $response->assertNotFound()
        ->assertJsonPath('message', 'Artist not found');
});
