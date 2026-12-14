<?php

declare(strict_types=1);

use App\Models\ArtGallery;

test('all art galleries can be retrieved', function (): void {
    $gallery1 = ArtGallery::create([
        'name' => 'Gallery 1',
        'location' => 'New York',
    ]);
    $gallery2 = ArtGallery::create([
        'name' => 'Gallery 2',
        'location' => 'Los Angeles',
    ]);
    $gallery3 = ArtGallery::create([
        'name' => 'Gallery 3',
        'location' => 'New York',
    ]);

    $response = $this->getJson('/api/art-galleries');
    $response->assertOk()
        ->assertJsonPath('message', 'Art galleries retrieved successfully')
        ->assertJsonCount(3, 'data');
});

test('an empty list is returned when there are no art galleries', function (): void {
    $response = $this->getJson('/api/art-galleries');

    $response->assertOk()
        ->assertJsonPath('message', 'Art galleries retrieved successfully')
        ->assertJsonCount(0, 'data');
});
