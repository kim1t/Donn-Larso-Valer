<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('exhibitions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('art_gallery_id')
                ->constrained('art_galleries')
                ->cascadeOnDelete();

            $table->string('title');
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('capacity');
            $table->string('theme')->nullable();

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exhibitions');
    }
};
