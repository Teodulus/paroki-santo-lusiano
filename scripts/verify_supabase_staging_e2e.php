<?php

/**
 * Skrip Verifikasi End-to-End Supabase Storage Staging (S3-Compatible)
 *
 * Cara menjalankan setelah variabel environment diset (JANGAN simpan secret di Git):
 *   SUPABASE_STORAGE_ENDPOINT="https://gskobjbxjhwzlxuotnkl.supabase.co/storage/v1/s3" \
 *   SUPABASE_STORAGE_REGION="ap-southeast-1" \
 *   SUPABASE_STORAGE_BUCKET_PRIVATE="sacrament-documents" \
 *   SUPABASE_STORAGE_BUCKET_PUBLIC="warta-public" \
 *   SUPABASE_STORAGE_KEY="<KEY>" \
 *   SUPABASE_STORAGE_SECRET="<SECRET>" \
 *   php scripts/verify_supabase_staging_e2e.php
 */

use App\Services\DocumentStorageService;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$required = [
    'SUPABASE_STORAGE_ENDPOINT',
    'SUPABASE_STORAGE_KEY',
    'SUPABASE_STORAGE_SECRET',
];

$missing = [];
foreach ($required as $envKey) {
    if (empty(env($envKey))) {
        $missing[] = $envKey;
    }
}

if (! empty($missing)) {
    fwrite(STDERR, 'SKIPPED: Variabel environment belum lengkap: '.implode(', ', $missing).PHP_EOL);
    fwrite(STDERR, 'Atur kredensial S3 staging pada environment server/lokal (bukan di Git/chat) lalu jalankan ulang.'.PHP_EOL);
    exit(2);
}

$endpoint = rtrim((string) env('SUPABASE_STORAGE_ENDPOINT'), '/');
$projectBase = preg_replace('#/storage/v1/s3$#', '', $endpoint);
$privateBucket = (string) env('SUPABASE_STORAGE_BUCKET_PRIVATE', 'sacrament-documents');
$publicBucket = (string) env('SUPABASE_STORAGE_BUCKET_PUBLIC', 'warta-public');
$testId = Str::uuid()->toString();
$privatePath = "e2e-test/{$testId}.pdf";
$publicPath = "e2e-test/{$testId}.pdf";

// Minimal valid PDF payload
$pdfContent = "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF\n";
$expectedHash = hash('sha256', $pdfContent);

$results = [];
$svc = app(DocumentStorageService::class);

$record = function (string $name, bool $pass, string $detail) use (&$results) {
    $results[] = ['name' => $name, 'pass' => $pass, 'detail' => $detail];
    echo ($pass ? '[PASS] ' : '[FAIL] ').$name.' — '.$detail.PHP_EOL;
};

try {
    // 1. Upload PDF ke bucket privat
    $okPrivPut = Storage::disk('supabase_private')->put($privatePath, $pdfContent, 'private');
    $record('Upload PDF ke supabase_private', (bool) $okPrivPut, $privatePath);

    // 2. Download PDF dari bucket privat & verifikasi SHA-256
    $downloaded = Storage::disk('supabase_private')->get($privatePath);
    $hashMatch = is_string($downloaded) && hash_equals($expectedHash, hash('sha256', $downloaded));
    $record('Download & verifikasi SHA-256 (supabase_private)', $hashMatch, $hashMatch ? 'hash cocok' : 'hash tidak cocok');

    // 3. Pastikan bucket privat TIDAK dapat diakses publik tanpa signature
    $unauthUrl = "{$projectBase}/storage/v1/object/public/{$privateBucket}/{$privatePath}";
    $unauthResp = Http::timeout(15)->get($unauthUrl);
    $record(
        'Bucket privat menolak akses publik tanpa token',
        in_array($unauthResp->status(), [400, 401, 403, 404], true),
        'HTTP '.$unauthResp->status()
    );

    // 4. Generate Signed URL pendek (30 detik) & pastikan dapat diakses (HTTP 200)
    $signedUrl = $svc->temporarySignedUrl('supabase_private', $privatePath, 30);
    $signedResp = Http::timeout(15)->get($signedUrl);
    $record(
        'Signed URL aktif sebelum kedaluwarsa (TTL 30s)',
        $signedResp->status() === 200 && hash_equals($expectedHash, hash('sha256', $signedResp->body())),
        'HTTP '.$signedResp->status()
    );

    // 5. Upload PDF ke bucket publik & pastikan dapat diakses sesuai kebijakan
    $okPubPut = Storage::disk('supabase_public')->put($publicPath, $pdfContent, 'public');
    $record('Upload PDF ke supabase_public', (bool) $okPubPut, $publicPath);

    $publicUrl = "{$projectBase}/storage/v1/object/public/{$publicBucket}/{$publicPath}";
    $pubResp = Http::timeout(15)->get($publicUrl);
    $record('Bucket publik dapat diakses (HTTP 200)', $pubResp->status() === 200, 'HTTP '.$pubResp->status());

    // 6. Tunggu hingga Signed URL kedaluwarsa lalu verifikasi ditolak
    echo 'Menunggu 35 detik untuk uji kedaluwarsa Signed URL...'.PHP_EOL;
    sleep(35);
    $expiredResp = Http::timeout(15)->get($signedUrl);
    $record(
        'Signed URL ditolak setelah kedaluwarsa',
        in_array($expiredResp->status(), [400, 401, 403], true),
        'HTTP '.$expiredResp->status()
    );
} finally {
    // 7. Bersihkan objek uji pada kedua bucket
    try {
        Storage::disk('supabase_private')->delete($privatePath);
    } catch (Throwable $e) {
        echo '[WARN] Gagal hapus objek uji privat: '.$e->getMessage().PHP_EOL;
    }
    try {
        Storage::disk('supabase_public')->delete($publicPath);
    } catch (Throwable $e) {
        echo '[WARN] Gagal hapus objek uji publik: '.$e->getMessage().PHP_EOL;
    }
}

$failed = array_filter($results, fn (array $r) => ! $r['pass']);
echo PHP_EOL.'Ringkasan: '.(count($results) - count($failed)).'/'.count($results).' lulus.'.PHP_EOL;
exit(count($failed) === 0 ? 0 : 1);
