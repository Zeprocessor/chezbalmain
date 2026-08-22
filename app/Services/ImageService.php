<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class ImageService
{
    /**
     * Longest edge kept for a stored product image
     */
    public const MAX_WIDTH = 1400;

    public const MAX_HEIGHT = 1800;

    public const QUALITY = 82;

    /**
     * Store an uploaded image, scaled down and re-encoded as JPEG.
     *
     * Falls back to a plain store() if the image cannot be processed, so an
     * unusual file never costs the admin their upload.
     *
     * @return string Path relative to the public disk (e.g. "products/xxx.jpg")
     */
    public function storeOptimized(UploadedFile $file, string $directory = 'products'): string
    {
        $path = $directory . '/' . Str::random(40) . '.jpg';

        try {
            $encoded = Image::read($file->getRealPath())
                ->scaleDown(self::MAX_WIDTH, self::MAX_HEIGHT)
                ->toJpeg(self::QUALITY);

            Storage::disk('public')->put($path, (string) $encoded);

            return $path;
        } catch (\Throwable $e) {
            \Log::warning('Image optimisation failed, storing the original: ' . $e->getMessage());

            return $file->store($directory, 'public');
        }
    }
}
