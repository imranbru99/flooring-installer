@extends('layouts.app')

@section('title', 'Plankwright Floor Co')
@section('meta_description', 'Twin Cities flooring crews who acclimate product, meter moisture, and photograph every room — hardwood, LVP, and tile tracked like ops, not a scrap of paper on the van.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Plankwright<br>Floor Co</h1>
        <p>Twin Cities flooring crews who acclimate product, meter moisture, and photograph every room — hardwood, LVP, and tile tracked like ops, not a scrap of paper on the van.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a floor estimate</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse install services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Plankwright installs hardwood, engineered wood, luxury vinyl plank, ceramic and porcelain tile, stair treads, and subfloor prep across the Twin Cities metro.</p>
        <div class="grid-3">
            @foreach([
                ['hardwood-install','Hardwood Install','Nail-down hardwood with moisture logs.','https://images.unsplash.com/photo-1615874959471-d3dcdcbb0f0c?auto=format&fit=crop&w=1600&q=80'],
                ['luxury-vinyl-plank','Luxury Vinyl Plank','Click-lock and glue LVP installs.','https://images.unsplash.com/photo-1560185007-cde436f6a4d0?auto=format&fit=crop&w=1600&q=80'],
                ['tile-flooring','Tile Flooring','Ceramic and porcelain with movement joints.','https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Minneapolis chooses Plankwright</h2>
        <p class="lede">Installers who publish moisture readings, expansion gaps, and punch-list photos before final invoice.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Moisture-first</h3>
                <p>Subfloor RH and slab readings land on the job card before the first plank.</p>
            </div>
            <div class="panel">
                <h3>Room photo logs</h3>
                <p>Before/after sets live with the invoice so punch lists stay short.</p>
            </div>
            <div class="panel">
                <h3>ERP-run installs</h3>
                <p>Product SKUs, labor days, and deposits sit next to the schedule.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Plankwright ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Active installs</div>
                    <div class="metric"><strong>$186k</strong> Pipeline</div>
                    <div class="metric"><strong>41</strong> Rooms staged</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
