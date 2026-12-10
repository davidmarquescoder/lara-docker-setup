<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait UploadFile
{
    protected function uploadFile(
        ?UploadedFile $file,
        string $subPath,
    ): string|null {
        if ($file) {
            $filePath = $file->store(path: 'uploads/' . $subPath, options: 'public');
            $filePath = "/storage/$filePath";

            return config('app.url') . $filePath;
        }

        return null;
    }

    protected function deleteFile(string $path = ''): void
    {
        $relativePath = parse_url($path, PHP_URL_PATH);
        $filePath     = ltrim($relativePath, '/storage');

        if (Storage::disk('public')->exists($filePath)) {
            Storage::disk('public')->delete($filePath);
        }
    }
}
