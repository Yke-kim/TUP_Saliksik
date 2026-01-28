@php
    $lastIndex = count($items) - 1;
    $currentTitle = $items[$lastIndex]['label'] ?? '';
@endphp

<div class="breadcrumb-bar-wrapper" role="navigation" aria-label="Breadcrumb">
    <div class="breadcrumb-left">
        <div class="breadcrumb-left-inner">
            <span class="breadcrumb-title-text">{{ $currentTitle }}</span>
        </div>
    </div>
    <div class="breadcrumb-right">
        <nav class="breadcrumb-path" aria-label="breadcrumb-path">
            @foreach ($items as $i => $item)
                @if ($item['url'] && $i !== $lastIndex)
                    <a href="{{ $item['url'] }}" class="breadcrumb-link">{{ $item['label'] }}</a>
                @else
                    <span class="breadcrumb-current" aria-current="page">{{ $item['label'] }}</span>
                @endif

                @if ($i !== $lastIndex)
                    <span class="breadcrumb-sep" aria-hidden="true">·</span>
                @endif
            @endforeach
        </nav>
    </div>
</div>
