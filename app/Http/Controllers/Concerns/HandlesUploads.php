<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

trait HandlesUploads
{
    private const ALLOWED_EXTENSIONS = [
        'jpg', 'jpeg', 'png', 'webp', 'gif',
        'pdf', 'doc', 'docx', 'xls', 'xlsx', 'zip',
    ];

    private const BLOCKED_MIME_PREFIXES = [
        'text/html', 'application/xhtml', 'image/svg',
        'application/x-httpd-php', 'text/x-php', 'application/x-php',
        'application/javascript', 'text/javascript', 'application/x-sh',
    ];

    protected function uploadPublicFile(UploadedFile $file, string $folder, ?string $oldPath = null): array
    {
        $safeFolder = preg_replace('/[^a-zA-Z0-9_\-]/', '', trim($folder, '/')) ?: 'files';
        $targetDir = public_path('uploads/' . $safeFolder);
        if (! File::exists($targetDir)) {
            File::makeDirectory($targetDir, 0755, true);
        }

        $mime = strtolower((string) ($file->getMimeType() ?: $file->getClientMimeType() ?: 'application/octet-stream'));
        foreach (self::BLOCKED_MIME_PREFIXES as $blocked) {
            if (str_starts_with($mime, $blocked)) {
                throw ValidationException::withMessages([
                    'file' => 'Format file tidak diizinkan demi keamanan sistem.',
                ]);
            }
        }

        $guessed = strtolower((string) ($file->guessExtension() ?: ''));
        $clientExt = strtolower((string) $file->getClientOriginalExtension());

        // Prefer server-side guessed extension; allow specific Office/ZIP extensions only if valid container MIME
        $extension = match (true) {
            in_array($guessed, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'pdf'], true) => $guessed === 'jpeg' ? 'jpg' : $guessed,
            $guessed === 'zip' && in_array($clientExt, ['docx', 'xlsx', 'zip'], true) => $clientExt,
            in_array($clientExt, ['doc', 'docx', 'xls', 'xlsx', 'zip'], true) && str_contains($mime, 'officedocument') => $clientExt,
            in_array($clientExt, ['doc', 'xls'], true) && in_array($mime, ['application/msword', 'application/vnd.ms-excel', 'application/vnd.ms-office'], true) => $clientExt,
            default => in_array($guessed, self::ALLOWED_EXTENSIONS, true) ? $guessed : '',
        };

        if ($extension === '' || ! in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
            throw ValidationException::withMessages([
                'file' => 'Ekstensi atau konten file tidak sesuai format yang diizinkan.',
            ]);
        }

        $clientOriginalName = $file->getClientOriginalName() ?: 'berkas';
        $baseName = Str::slug(pathinfo($clientOriginalName, PATHINFO_FILENAME)) ?: 'file';
        $fileName = substr($baseName, 0, 50) . '-' . Str::lower(Str::random(8)) . '.' . $extension;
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

        $this->deletePublicUpload($oldPath);

        if (app()->bound('request') && request()->hasSession()) {
            $uploaded = request()->session()->get('uploaded_files', []);
            $uploaded[] = [
                'name' => e(basename($clientOriginalName)),
                'extension' => strtoupper($extension),
                'size' => $formattedSize,
                'folder' => $safeFolder,
            ];
            request()->session()->flash('uploaded_files', $uploaded);
        }

        return [
            'path' => 'uploads/' . $safeFolder . '/' . $fileName,
            'extension' => strtoupper($extension),
            'size' => $formattedSize,
        ];
    }

    protected function deletePublicUpload(?string $path): void
    {
        if (! $path || ! str_starts_with($path, 'uploads/') || str_contains($path, '..')) {
            return;
        }

        $uploadsRoot = realpath(public_path('uploads'));
        $fullPath = realpath(public_path($path));
        if ($uploadsRoot && $fullPath && str_starts_with($fullPath, $uploadsRoot . DIRECTORY_SEPARATOR) && is_file($fullPath)) {
            @File::delete($fullPath);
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
