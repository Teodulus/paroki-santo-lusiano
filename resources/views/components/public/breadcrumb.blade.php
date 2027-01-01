@props(['items' => []])

@if (! empty($items))
<nav aria-label="Breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0 small fw-semibold">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
        @foreach ($items as $item)
            @if (! empty($item['url']) && ! $loop->last)
                <li class="breadcrumb-item"><a href="{{ $item['url'] }}">{{ $item['label'] }}</a></li>
            @else
                <li class="breadcrumb-item active" aria-current="page">{{ $item['label'] }}</li>
            @endif
        @endforeach
    </ol>
</nav>
@endif
