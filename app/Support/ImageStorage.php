<?php

namespace App\Support;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class ImageStorage
{
    public static function disk(): Filesystem
    {
        return Storage::disk(config('filesystems.default'));
    }

    public static function store(UploadedFile $file, string $directory): string
    {
        $path = self::disk()->putFile($directory, $file);

        if ($path === false) {
            throw new RuntimeException('Gagal menyimpan gambar. Silakan coba lagi.');
        }

        return $path;
    }

    public static function delete(?string $path): void
    {
        if (! self::isStoredPath($path)) {
            return;
        }

        $disk = self::disk();

        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }

    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (self::isExternal($path)) {
            return $path;
        }

        return self::disk()->url($path);
    }

    private static function isStoredPath(?string $path): bool
    {
        return filled($path) && ! self::isExternal($path);
    }

    private static function isExternal(string $path): bool
    {
        return Str::startsWith($path, ['http://', 'https://', '//']);
    }
}
