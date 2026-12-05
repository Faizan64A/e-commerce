<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MediaDisk
{
    public static function name(): string
    {
        $disk = config('filesystems.disks.r2', []);

        return filled($disk['key'] ?? null)
            && filled($disk['bucket'] ?? null)
            && filled($disk['endpoint'] ?? null)
            ? 'r2'
            : 'public';
    }

    public static function store(UploadedFile $file, string $directory): string
    {
        $disk = self::name();
        $path = $file->store($directory, $disk);

        return Storage::disk($disk)->url($path);
    }
}
