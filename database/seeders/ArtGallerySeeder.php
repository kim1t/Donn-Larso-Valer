<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\ArtGallery;
use Illuminate\Database\Seeder;

class ArtGallerySeeder extends Seeder
{
    public function run(): void
    {
        ArtGallery::updateOrCreate(
            ['name' => 'Ocean Art Gallery'],
            [
                'location' => 'Port Louis',
                'logo' => null,
            ]
        );

        ArtGallery::updateOrCreate(
            ['name' => 'Creative Space Gallery'],
            [
                'location' => 'Moka',
                'logo' => null,
            ]
        );
    }
}
