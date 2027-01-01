@props(['title', 'subtitle' => null, 'badge' => null, 'badgeClass' => 'psl-bg-gold', 'breadcrumbs' => []])

<section class="py-4 py-md-5 border-bottom" style="background-color: var(--psl-surface); border-color: var(--psl-charcoal) !important;">
    <div class="container">
        <x-public.breadcrumb :items="$breadcrumbs" />
        @if ($badge)
            <span class="psl-badge {{ $badgeClass }} mb-2">{{ $badge }}</span>
        @endif
        <h1 class="display-5 mb-2">{{ $title }}</h1>
        @if ($subtitle)
            <p class="lead psl-text-muted mb-0" style="max-width: 72ch;">{{ $subtitle }}</p>
        @endif
    </div>
</section>
