<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * Copies the design's logo, icons and photos to the public disk so they can be replaced from the panel.
 */
class DefaultImageSeeder extends Seeder
{
    public function run(): void
    {
        foreach (File::files(resource_path('images/defaults')) as $file) {
            Storage::disk('public')->put('defaults/'.$file->getFilename(), $file->getContents());
        }
    }
}
