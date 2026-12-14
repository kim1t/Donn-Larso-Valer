<?php

declare(strict_types=1);

use App\Models\Artist;
use App\Models\User;

test('an artist can be deleted', function (): void {
    $user = User::factory()->create();

    $artist = Artist::create([
        'name' => 'Artist 1',
        'user_id' => $user->id,
    ]);

    $response = $this->deleteJson('/api/artists/'.$artist->id);

    $response->assertOk()
        ->assertJsonPath('message', 'Artist deleted successfully');

    $this->assertDatabaseMissing('artists', [
        'id' => $artist->id,
    ]);
});

test('an error is returned when an artist does not exist', function (): void {
    $response = $this->deleteJson('/api/artists/21');

    $response->assertNotFound()
        ->assertJsonPath('message', 'Artist not found');
});
