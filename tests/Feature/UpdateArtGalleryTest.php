<?php

declare(strict_types=1);

use App\Models\ArtGallery;

test('an art gallery can be updated', function (): void {
    $gallery = ArtGallery::create([
        'name' => 'Gallery 6',
        'location' => 'Port Louis',
    ]);
    $updatedData = [
        'name' => 'Caudan Arts Center',
        'location' => 'Port Louis',
    ];

    $response = $this->putJson('/api/art-galleries/'.$gallery->id, $updatedData);

    $response->assertOk()
        ->assertJsonPath('message', 'Art gallery updated successfully');

    // check if database record was successfully updated
    $this->assertDatabaseHas('art_galleries', [
        'id' => $gallery->id,
        'name' => 'Caudan Arts Center',
        'location' => 'Port Louis',
    ]);
});

test('an error is returned when an art gallery does not exist', function (): void {
    $updatedData = [
        'name' => 'Caudan Arts Center',
        'location' => 'Port Louis',
    ];
    $response = $this->putJson('/api/art-galleries/21', $updatedData);

    $response->assertNotFound()
        ->assertJsonPath('message', 'Art gallery not found');
});

test('an art gallery cannot be updated without a name', function (): void {
    $gallery = ArtGallery::create([
        'name' => 'Gallery Test',
        'location' => 'Port Louis',
    ]);

    $updatedData = [
        'name' => '',
        'location' => 'Port Louis',
    ];
    $response = $this->putJson('/api/art-galleries/'.$gallery->id, $updatedData);

    $response->assertUnprocessable();
    $response->assertJsonValidationErrors(['name']);
});

test('an art gallery can be updated without a location', function (): void {
    $gallery = ArtGallery::create([
        'name' => 'Gallery Test',
        'location' => 'Port Louis',
    ]);

    $updatedData = [
        'name' => 'Gallery Test Remake',

    ];
    $response = $this->putJson('/api/art-galleries/'.$gallery->id, $updatedData);

    $response->assertOk()
        ->assertJsonPath('message', 'Art gallery updated successfully');

    // check if database record was successfully updated
    $this->assertDatabaseHas('art_galleries', [
        'id' => $gallery->id,
        'name' => 'Gallery Test Remake',
        'location' => 'Port Louis',
    ]);
});

test('an art gallery location can be set to null', function (): void {
    $gallery = ArtGallery::create([
        'name' => 'Gallery Test',
        'location' => 'Port Louis',
    ]);

    $updatedData = [
        'location' => null,
    ];
    $response = $this->putJson('/api/art-galleries/'.$gallery->id, $updatedData);

    $response->assertOk()
        ->assertJsonPath('message', 'Art gallery updated successfully');

    // check if database record was successfully updated
    $this->assertDatabaseHas('art_galleries', [
        'id' => $gallery->id,
        'name' => 'Gallery Test',
        'location' => null,
    ]);
});
