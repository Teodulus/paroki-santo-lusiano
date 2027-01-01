<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Abstraksi penyimpanan dokumen privat/publik.
 * Perbaikan F-SEC-01: ekstensi berkas ditentukan ketat dari MIME type tervalidasi,
 * bukan dari input nama ekstensi klien.
 */
class DocumentStorageService
{
    public const PRIVATE_MIME_MAP = [
        'application/pdf' => 'pdf',
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
    ];

    public const PDF_MIME_MAP = [
        'application/pdf' => 'pdf',
    ];

    public const MAX_SIZE_BYTES = 5 * 1024 * 1024; // 5 MB

    public function storePrivate(UploadedFile $file, string $folder): array
    {
        $mime = $file->getMimeType() ?? 'application/octet-stream';
        if (! isset(self::PRIVATE_MIME_MAP[$mime])) {
            throw new \InvalidArgumentException('Tipe berkas tidak diizinkan. Gunakan PDF, JPG, atau PNG.');
        }

        if ($file->getSize() > self::MAX_SIZE_BYTES) {
            throw new \InvalidArgumentException('Ukuran berkas melebihi batas maksimum 5 MB.');
        }

        $safeExt = self::PRIVATE_MIME_MAP[$mime];
        $safeName = Str::uuid()->toString().'.'.$safeExt;
        $cleanFolder = trim(str_replace(['..', '\\'], '', $folder), '/');
        $path = $cleanFolder.'/'.$safeName;

        $disk = config('filesystems.disks.supabase_private.endpoint') && env('FILESYSTEM_DISK_PRIVATE') === 'supabase_private'
            ? 'supabase_private'
            : (env('FILESYSTEM_DISK_PRIVATE', 'local'));

        Storage::disk($disk)->putFileAs($cleanFolder, $file, $safeName, 'private');

        return [
            'original_name' => basename($file->getClientOriginalName()),
            'storage_disk' => $disk,
            'storage_path' => $path,
            'mime_type' => $mime,
            'file_size' => $file->getSize(),
        ];
    }

    public function storePublicPdf(UploadedFile $file, string $folder): array
    {
        $mime = $file->getMimeType() ?? 'application/octet-stream';
        if (! isset(self::PDF_MIME_MAP[$mime])) {
            throw new \InvalidArgumentException('Warta Paroki wajib berformat PDF.');
        }

        if ($file->getSize() > self::MAX_SIZE_BYTES * 2) {
            throw new \InvalidArgumentException('Ukuran PDF melebihi batas maksimum 10 MB.');
        }

        $safeName = Str::uuid()->toString().'.'.self::PDF_MIME_MAP[$mime];
        $cleanFolder = trim(str_replace(['..', '\\'], '', $folder), '/');
        $path = $cleanFolder.'/'.$safeName;

        $disk = config('filesystems.disks.supabase_public.endpoint') && env('FILESYSTEM_DISK_PUBLIC') === 'supabase_public'
            ? 'supabase_public'
            : (env('FILESYSTEM_DISK_PUBLIC', 'public'));

        Storage::disk($disk)->putFileAs($cleanFolder, $file, $safeName, 'public');

        return [
            'storage_disk' => $disk,
            'storage_path' => $path,
            'mime_type' => $mime,
            'file_size' => $file->getSize(),
        ];
    }

    public function downloadPrivate(string $disk, string $path, string $downloadName): StreamedResponse
    {
        abort_unless(! str_contains($path, '..'), 400, 'Path berkas tidak valid.');
        abort_unless(Storage::disk($disk)->exists($path), 404, 'Berkas tidak ditemukan.');

        return Storage::disk($disk)->download($path, basename($downloadName));
    }

    /**
     * Hasilkan Signed URL sementara (short-lived) untuk bucket privat S3/Supabase Storage.
     */
    public function temporarySignedUrl(string $disk, string $path, int $ttlSeconds = 300): string
    {
        abort_unless(! str_contains($path, '..'), 400, 'Path berkas tidak valid.');
        $ttl = max(30, min($ttlSeconds, 3600));

        return Storage::disk($disk)->temporaryUrl($path, now()->addSeconds($ttl));
    }
}
