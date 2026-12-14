<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Artwork;
use App\Models\Exhibition;
use Illuminate\Database\Seeder;

class ExhibitionArtworkSeeder extends Seeder
{
    public function run(): void
    {
        $exhibition = Exhibition::where(
            'title',
            'Coastal Inspirations'
        )->firstOrFail();

        $artworks = Artwork::whereIn('mixed_media', [
            'Coastal Silence',
            'Tidal Lines',
            'Quiet Shadows',
        ])->get();

        foreach ($artworks as $artwork) {
            $exhibition->artworks()->syncWithoutDetaching([
                $artwork->id,
            ]);
        }
    }
}
