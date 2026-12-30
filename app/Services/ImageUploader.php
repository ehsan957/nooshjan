<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use RuntimeException;

class ImageUploader
{
    private ImageManager $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver);
    }

    /**
     * Store an optimized JPEG copy of the upload on the public disk.
     * $size = [maxWidth, maxHeight] (keeps aspect ratio) or null for original size.
     */
    public function store(UploadedFile $file, string $dir, ?array $size = null, int $quality = 82): string
    {
        if (! str_starts_with((string) $file->getMimeType(), 'image/')) {
            throw new RuntimeException('فایل انتخاب‌شده تصویر نیست.');
        }

        $image = $this->manager->read($file->getRealPath())->orient();

        if ($size) {
            $image = $image->scaleDown($size[0], $size[1]);
        }

        $path = trim($dir, '/').'/'.now()->format('Y/m').'/'.bin2hex(random_bytes(8)).'.jpg';

        Storage::disk('public')->put($path, (string) $image->toJpeg($quality), ['mimetype' => 'image/jpeg']);

        return $path;
    }

    /** Square cover crop (avatars, logos). */
    public function storeCover(UploadedFile $file, string $dir, int $size = 600, int $quality = 82): string
    {
        $image = $this->manager->read($file->getRealPath())->orient()->cover($size, $size);
        $path = trim($dir, '/').'/'.now()->format('Y/m').'/'.bin2hex(random_bytes(8)).'.jpg';

        Storage::disk('public')->put($path, (string) $image->toJpeg($quality));

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
