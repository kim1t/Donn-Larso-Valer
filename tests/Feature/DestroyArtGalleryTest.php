<?php

declare(strict_types=1);

use App\Models\ArtGallery;

test('an art gallery can be deleted', function (): void {
    $gallery = ArtGallery::create([
        'name' => 'Gallery 6',
        'location' => 'Port Louis',
    ]);
    $response = $this->deleteJson('/api/art-galleries/'.$gallery->id);
    $response->assertOk()
        ->assertJsonPath('message', 'Art gallery deleted successfully');

    $this->assertDatabaseMissing('art_galleries', [
        'id' => $gallery->id,
    ]);
});

test('an art gallery that does not exist, cannot be deleted', function (): void {
    $response = $this->deleteJson('/api/art-galleries/21');

    $response->assertNotFound()
        ->assertJsonPath('message', 'Art gallery not found');
});
