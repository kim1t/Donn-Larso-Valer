<?php

declare(strict_types=1);

use App\Models\Artist;
use App\Models\Artwork;
use App\Models\User;

test('all artworks can be retrieved', function (): void {
    $user = User::factory()->create();

    $artist = Artist::create([
        'name' => 'Artist 1',
        'user_id' => $user->id,
    ]);

    Artwork::create([
        'mixed_media' => 'Oil painting',
        'artist_id' => $artist->id,
    ]);

    Artwork::create([
        'mixed_media' => 'Digital art',
        'artist_id' => $artist->id,
    ]);

    $this->assertDatabaseCount('artworks', 2);
});
