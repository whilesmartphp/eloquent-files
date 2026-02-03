<?php

namespace Whilesmart\Files\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Whilesmart\Files\Models\File;

class FileFactory extends Factory
{
    protected $model = File::class;

    public function definition(): array
    {
        $filename = 'upload_'.uniqid().'_'.time().'.jpg';

        return [
            'filename' => $filename,
            'original_name' => fake()->word().'.jpg',
            'path' => 'uploads/1/'.$filename,
            'disk' => 'public',
            'mime_type' => 'image/jpeg',
            'size' => fake()->numberBetween(10000, 500000),
            'metadata' => [
                'width' => fake()->numberBetween(100, 1920),
                'height' => fake()->numberBetween(100, 1080),
            ],
        ];
    }
}
