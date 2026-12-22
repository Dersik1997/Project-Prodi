<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

trait HandlesUploads
{
    protected function uploadPublicFile(UploadedFile $file, string $folder, ?string $oldPath = null): array
    {
        $targetDir = public_path('uploads/' . trim($folder, '/'));
        if (! File::exists($targetDir)) {
            File::makeDirectory($targetDir, 0755, true);
        }

        $clientOriginalName = $file->getClientOriginalName() ?: 'berkas';
        $originalExtension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'bin');
        $baseName = Str::slug(pathinfo($clientOriginalName, PATHINFO_FILENAME)) ?: 'file';
        $fileName = substr($baseName, 0, 50) . '-' . Str::lower(Str::random(6)) . '.' . $originalExtension;
        $sizeBytes = $file->getSize() ?: 0;
        $formattedSize = $this->formatBytes($sizeBytes);

        $destination = $targetDir . DIRECTORY_SEPARATOR . $fileName;
        try {
            $file->move($targetDir, $fileName);
        } catch (\Symfony\Component\HttpFoundation\File\Exception\FileException $e) {
            $sourcePath = $file->getRealPath() ?: $file->getPathname();
            $moved = ($sourcePath && @move_uploaded_file($sourcePath, $destination))
                || ($sourcePath && @copy($sourcePath, $destination));
            if (! $moved) {
                throw $e;
            }
            if ($sourcePath && is_file($sourcePath)) {
                @unlink($sourcePath);
            }
        }

        if ($oldPath && str_starts_with($oldPath, 'uploads/')) {
            $oldFullPath = public_path($oldPath);
            if (File::exists($oldFullPath)) {
                @File::delete($oldFullPath);
            }
        }

        if (app()->bound('request') && request()->hasSession()) {
            $uploaded = request()->session()->get('uploaded_files', []);
            $uploaded[] = [
                'name' => $clientOriginalName,
                'extension' => strtoupper($originalExtension),
                'size' => $formattedSize,
                'folder' => trim($folder, '/'),
            ];
            request()->session()->flash('uploaded_files', $uploaded);
        }

        return [
            'path' => 'uploads/' . trim($folder, '/') . '/' . $fileName,
            'extension' => strtoupper($originalExtension),
            'size' => $formattedSize,
        ];
    }

    protected function deletePublicUpload(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/')) {
            $fullPath = public_path($path);
            if (File::exists($fullPath)) {
                @File::delete($fullPath);
            }
        }
    }

    protected function parseLines(?string $input): array
    {
        if (! $input) {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', trim($input)) ?: [];

        return array_values(array_filter(array_map('trim', $lines), fn ($line) => $line !== ''));
    }

    protected function uniqueSlug(string $modelClass, string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'item';
        $slug = $base;
        $counter = 2;

        while (
            $modelClass::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 0) . ' KB';
        }

        return max($bytes, 1) . ' B';
    }
}
