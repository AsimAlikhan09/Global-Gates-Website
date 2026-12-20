<?php

namespace App\Services;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Stores uploaded pictures as small WebP files: one for large areas and one for cards and phones.
 */
class ImageService
{
    /**
     * @return string the public path of the large file; the small one ends in -sm.webp
     */
    public function store(UploadedFile $file, string $folder, int $width = 1600, int $small = 800): string
    {
        $image = @imagecreatefromstring($file->getContent());

        if ($image === false) {
            throw ValidationException::withMessages(['picture' => 'This picture could not be read. Please try another file.']);
        }

        File::ensureDirectoryExists(public_path('uploads/'.$folder));
        $path = 'uploads/'.$folder.'/'.Str::uuid();

        $this->write($image, $width, public_path($path.'.webp'));
        $this->write($image, $small, public_path($path.'-sm.webp'));

        return $path.'.webp';
    }

    /**
     * Removes a picture uploaded earlier. Pictures shipped with the site are left alone.
     */
    public function delete(?string $path): void
    {
        if (Str::startsWith((string) $path, 'uploads/')) {
            File::delete([public_path($path), public_path(self::small($path))]);
        }
    }

    public static function small(string $path): string
    {
        return Str::startsWith($path, 'uploads/') ? Str::replaceLast('.webp', '-sm.webp', $path) : $path;
    }

    private function write(GdImage $image, int $width, string $path): void
    {
        $copy = imagescale($image, min($width, imagesx($image)), -1, IMG_BICUBIC);
        imagepalettetotruecolor($copy);
        imagesavealpha($copy, true);
        imagewebp($copy, $path, 72);
    }
}
