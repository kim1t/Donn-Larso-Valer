<?php

declare(strict_types=1);

test('an art gallery can be saved', function (): void {
    $galleryData = [
        'name' => 'Modern Art Gallery',
        'location' => '123 Main St, Cityville',
        'logo' => 'https://example.com/logo.png',
    ];
    // simulates a frontend sending a POST request to your API
    $this->postJson('/api/art-galleries', $galleryData)
    // Checks whether Laravel returned HTTP status 201
        ->assertCreated()
        ->assertJsonPath('message', 'Art gallery created successfully');

    $this->assertDatabaseHas('art_galleries', [
        'name' => 'Modern Art Gallery',
        'location' => '123 Main St, Cityville',
        'logo' => 'https://example.com/logo.png',
    ]);

});
test('an art gallery cannot be saved without name', function (): void {
    $galleryData = [
        'name' => '',
        'location' => '123 Main St, Cityville',
        'logo' => 'https://example.com/logo.png',
    ];
    // simulates a frontend sending a POST request to your API
    $this->postJson('/api/art-galleries', $galleryData)
        ->assertUnprocessable()
        ->assertJsonValidationErrors('name');

    $this->assertDatabaseCount('art_galleries', 0);

});
test('an art gallery can be saved without a logo', function (): void {
    $galleryData = [
        'name' => 'Modern Art Gallery',
        'location' => '123 Main St, Cityville',
    ];

    $this->postJson('/api/art-galleries', $galleryData)
        ->assertCreated()
        ->assertJsonPath('message', 'Art gallery created successfully');

    $this->assertDatabaseHas('art_galleries', [
        'name' => 'Modern Art Gallery',
        'location' => '123 Main St, Cityville',
        'logo' => null,
    ]);
    $this->assertDatabaseCount('art_galleries', 1);
});
test('an art gallery can be saved without a location', function (): void {
    $galleryData = [
        'name' => 'Modern Art Gallery',
        'logo' => 'https://example.com/logo.png',
    ];

    $this->postJson('/api/art-galleries', $galleryData)
        ->assertCreated()
        ->assertJsonPath('message', 'Art gallery created successfully');

    $this->assertDatabaseHas('art_galleries', [
        'name' => 'Modern Art Gallery',
        'location' => null,
        'logo' => 'https://example.com/logo.png',
    ]);
    $this->assertDatabaseCount('art_galleries', 1);
});
