<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Conversation;
use App\Models\ExhibitionArtwork;
use App\Models\Message;
use Illuminate\Database\Seeder;

class MessageSeeder extends Seeder
{
    public function run(): void
    {
        $conversation = Conversation::where(
            'name',
            'Kimberley and Ocean Art Gallery'
        )->firstOrFail();

        $offer = ExhibitionArtwork::first();

        Message::updateOrCreate(
            [
                'conversation_id' => $conversation->id,
                'message' => 'Hello! I would like to discuss my artwork for the upcoming exhibition.',
            ],
            [
                'offer_id' => $offer?->id,
            ]
        );
    }
}
