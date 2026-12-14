<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Media;
use Illuminate\Database\Seeder;

class MediaSeeder extends Seeder
{
    public function run(): void
    {
        Media::updateOrCreate(
            ['media_name' => 'Oil Painting'],
            ['media_type' => 'Image']
        );

        Media::updateOrCreate(
            ['media_name' => 'Watercolour'],
            ['media_type' => 'Image']
        );

        Media::updateOrCreate(
            ['media_name' => 'Digital Artwork'],
            ['media_type' => 'Image']
        );
    }
}
