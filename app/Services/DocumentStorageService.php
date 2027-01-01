<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Abstraksi penyimpanan dokumen privat/publik.
 * - Secara lokal Tahap 5 menggunakan disk `local` (storage/app/private) dan `public`.
 * - Saat project Supabase tersedia, disk dapat diarahkan ke Supabase S3/Storage API
 *   dengan signed URL berumur pendek tanpa mengubah logika bisnis controller.
 */
class DocumentStorageService
{
    public const PRIVATE_MIMES = ['application/pdf', 'image/jpeg', 'image/png'];
    public const PDF_MIMES = ['application/pdf'];
    public const MAX_SIZE_BYTES = 5 * 1024 * 1024; // 5 MB

    public function storePrivate(UploadedFile $file, string $folder): array
    {
        $mime = $file->getMimeType() ?? 'application/octet-stream';
        if (! in_array($mime, self::PRIVATE_MIMES, true)) {
            throw new \InvalidArgumentException('Tipe berkas tidak diizinkan. Gunakan PDF, JPG, atau PNG.');
        }

        if ($file->getSize() > self::MAX_SIZE_BYTES) {
            throw new \InvalidArgumentException('Ukuran berkas melebihi batas maksimum 5 MB.');
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'bin');
        $safeName = Str::uuid()->toString().'.'.$ext;
        $path = trim($folder, '/').'/'.$safeName;

        Storage::disk('local')->putFileAs(trim($folder, '/'), $file, $safeName);

        return [
            'original_name' => $file->getClientOriginalName(),
            'storage_disk' => 'local',
            'storage_path' => $path,
            'mime_type' => $mime,
            'file_size' => $file->getSize(),
        ];
    }

    public function storePublicPdf(UploadedFile $file, string $folder): array
    {
        $mime = $file->getMimeType() ?? 'application/octet-stream';
        if (! in_array($mime, self::PDF_MIMES, true)) {
            throw new \InvalidArgumentException('Warta Paroki wajib berformat PDF.');
        }

        if ($file->getSize() > self::MAX_SIZE_BYTES * 2) {
            throw new \InvalidArgumentException('Ukuran PDF melebihi batas maksimum 10 MB.');
        }

        $safeName = Str::uuid()->toString().'.pdf';
        $path = trim($folder, '/').'/'.$safeName;

        Storage::disk('public')->putFileAs(trim($folder, '/'), $file, $safeName);

        return [
            'storage_disk' => 'public',
            'storage_path' => $path,
            'mime_type' => $mime,
            'file_size' => $file->getSize(),
        ];
    }

    public function downloadPrivate(string $disk, string $path, string $downloadName): StreamedResponse
    {
        abort_unless(Storage::disk($disk)->exists($path), 404, 'Berkas tidak ditemukan.');

        return Storage::disk($disk)->download($path, $downloadName);
    }
}
