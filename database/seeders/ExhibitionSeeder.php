<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\ArtGallery;
use App\Models\Exhibition;
use Illuminate\Database\Seeder;

class ExhibitionSeeder extends Seeder
{
    public function run(): void
    {
        $gallery = ArtGallery::where(
            'name',
            'Ocean Art Gallery'
        )->firstOrFail();

        Exhibition::updateOrCreate(
            [
                'title' => 'Coastal Inspirations',
                'art_gallery_id' => $gallery->id,
            ],
            [
                'start_date' => '2026-12-01',
                'end_date' => '2026-12-15',
                'capacity' => 50,
                'theme' => 'Coastal Art',
            ]
        );
    }
}
