<?php

declare(strict_types=1);

use App\Models\ArtGallery;

test('An art gallery can be retrieved by Id', function (): void {
    $gallery = ArtGallery::create([
        'name' => 'Gallery 6',
        'location' => 'Port Louis',
    ]);
    $response = $this->getJson('/api/art-galleries/'.$gallery->id);

    $response->assertOk()
        ->assertJsonPath('message', 'Art gallery retrieved successfully')
        ->assertJsonPath('data.id', $gallery->id)
        ->assertJsonPath('data.name', $gallery->name);

});

test('An error is returned when an art gallery does not exist', function (): void {
    $response = $this->getJson('/api/art-galleries/21');

    $response->assertNotFound()
        ->assertJsonPath('message', 'Art gallery not found');
});
