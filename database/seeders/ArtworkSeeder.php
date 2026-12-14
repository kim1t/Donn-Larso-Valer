<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Artist;
use App\Models\Artwork;
use Illuminate\Database\Seeder;

class ArtworkSeeder extends Seeder
{
    public function run(): void
    {
        $artist = Artist::where('name', 'Kimberley')->firstOrFail();

        Artwork::updateOrCreate(
            [
                'artist_id' => $artist->id,
                'mixed_media' => 'Coastal Silence',
            ],
            []
        );

        Artwork::updateOrCreate(
            [
                'artist_id' => $artist->id,
                'mixed_media' => 'Tidal Lines',
            ],
            []
        );

        Artwork::updateOrCreate(
            [
                'artist_id' => $artist->id,
                'mixed_media' => 'Quiet Shadows',
            ],
            []
        );
    }
}
