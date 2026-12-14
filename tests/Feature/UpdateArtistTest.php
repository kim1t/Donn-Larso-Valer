<?php

declare(strict_types=1);

use App\Models\Artist;
use App\Models\User;

test('an artist can be updated', function (): void {
    $user = User::factory()->create();

    $artist = Artist::create([
        'name' => 'Artist 1',
        'user_id' => $user->id,
    ]);

    $updatedData = [
        'name' => 'lisa',
        'description' => 'A new artist description',
    ];

    $response = $this->putJson('/api/artists/'.$artist->id, $updatedData);

    $response->assertOk()
        ->assertJsonPath('message', 'Artist updated successfully');

    // check if database record was successfully updated
    $this->assertDatabaseHas('artists', [
        'id' => $artist->id,
        'name' => 'lisa',
        'description' => 'A new artist description',
        'user_id' => $artist->user_id,
    ]);
});

test('an error is returned when an artist does not exist', function (): void {
    $response = $this->putJson('/api/artists/21', [
        'name' => 'lisa',
    ]);

    $response->assertNotFound()
        ->assertJsonPath('message', 'Artist not found');
});

test('an error is returned when the artist name is empty', function (): void {
    $user = User::factory()->create();

    $artist = Artist::create([
        'name' => 'Artist 1',
        'user_id' => $user->id,
    ]);

    $response = $this->putJson('/api/artists/'.$artist->id, [
        'name' => '',
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors('name');
});

test('an artist description can be set to null', function (): void {
    $user = User::factory()->create();

    $artist = Artist::create([
        'name' => 'Artist 1',
        'description' => 'Original description',
        'user_id' => $user->id,
    ]);

    $response = $this->putJson('/api/artists/'.$artist->id, [
        'description' => null,
    ]);

    $response->assertOk();

    $this->assertDatabaseHas('artists', [
        'id' => $artist->id,
        'description' => null,
    ]);
});
