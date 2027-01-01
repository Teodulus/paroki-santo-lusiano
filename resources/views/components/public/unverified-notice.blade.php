@props([
    'label' => 'DATA MENUNGGU KONFIRMASI',
    'message' => 'Informasi resmi pada bagian ini belum diverifikasi dan tidak boleh dianggap sebagai ketetapan final sebelum disahkan oleh pihak Paroki Santo Lusiano.',
])

<div class="psl-unverified-banner" role="note">
    <div class="fw-bold mb-1">
        <i class="bi bi-exclamation-circle-fill me-1" style="color: var(--psl-amber);"></i>
        {{ $label }}
    </div>
    <div class="small mb-0">{{ $message }}</div>
</div>
