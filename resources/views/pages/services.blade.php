@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Plankwright installs hardwood, engineered wood, luxury vinyl plank, ceramic and porcelain tile, stair treads, and subfloor prep across the Twin Cities metro.</p>
        <div class="grid-3">
            @foreach([
                ['hardwood-install','Hardwood Install','https://images.unsplash.com/photo-1615874959471-d3dcdcbb0f0c?auto=format&fit=crop&w=1600&q=80'],
                ['engineered-wood','Engineered Wood','https://images.unsplash.com/photo-1560185007-cde436f6a4d0?auto=format&fit=crop&w=1600&q=80'],
                ['luxury-vinyl-plank','Luxury Vinyl Plank','https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=1600&q=80'],
                ['tile-flooring','Tile Flooring','https://images.unsplash.com/photo-1600607687644-c7171b42498f?auto=format&fit=crop&w=1600&q=80'],
                ['stair-treads-risers','Stair Treads & Risers','https://images.unsplash.com/photo-1600585154526-990dced4db0d?auto=format&fit=crop&w=1600&q=80'],
                ['subfloor-prep','Subfloor Prep','https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
