<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Conversation;
use Illuminate\Database\Seeder;

class ConversationSeeder extends Seeder
{
    public function run(): void
    {
        Conversation::updateOrCreate(
            ['name' => 'Kimberley and Ocean Art Gallery'],
            []
        );
    }
}
