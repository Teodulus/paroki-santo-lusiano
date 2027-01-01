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

        Storage::disk('local')->putFileAs($cleanFolder, $file, $safeName);

        return [
            'original_name' => basename($file->getClientOriginalName()),
            'storage_disk' => 'local',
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

        Storage::disk('public')->putFileAs($cleanFolder, $file, $safeName);

        return [
            'storage_disk' => 'public',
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
}
