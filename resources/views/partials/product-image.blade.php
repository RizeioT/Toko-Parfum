<div class="{{ $class ?? 'media' }}" style="background: color-mix(in srgb, {{ $product->category->color }} 16%, #fff)">
    @if ($product->image_url)
        <img src="{{ $product->image_url }}" alt="{{ $product->full_name }}" loading="lazy">
    @else
        @include('partials.bottle', ['color' => $product->category->color])
    @endif
</div>
