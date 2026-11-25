@extends('layouts.app')

@section('title', 'Oakmere Estate Cleanouts')
@section('meta_description', 'Compassionate full-home estate cleanouts, probate clearing, and senior downsizing across Portland, Beaverton, Lake Oswego, and the Willamette Valley.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Oakmere<br>Estate Cleanouts</h1>
        <p>Respectful whole-home clearing for families, trustees, and realtors — sort, donate, recycle, and haul so properties are ready for sale or peace of mind.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a walkthrough</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View cleanout services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Cleanout services</h2>
        <p class="lede">Purpose-built crews for estates, probate timelines, and downsizing — never a rushed “junk pile” approach when heirlooms and paperwork still need attention.</p>
        <div class="grid-3">
            @foreach([
                ['full-estate-cleanout','Full Estate Cleanout','Room-by-room clearing with keep, donate, and haul lanes.','https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1200&q=80'],
                ['probate-property-clearing','Probate Property Clearing','Documented clears that help trustees and attorneys meet deadlines.','https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1200&q=80'],
                ['senior-downsizing','Senior Downsizing','Patient sorting for moves to smaller homes and care communities.','https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1200&q=80'],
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
        <h2>Why Oakmere</h2>
        <p class="lede">Portland-metro teams that treat estates as someone’s story — not just cubic yards — while still moving trucks on schedule.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Sort-first crews</h3>
                <p>We stage keep, donate, recycle, and haul piles with your point person before anything leaves the driveway.</p>
            </div>
            <div class="panel">
                <h3>Timeline-aware</h3>
                <p>Probate, listing photos, and move-in dates drive our sequencing — not a one-size dump-and-go plan.</p>
            </div>
            <div class="panel">
                <h3>ERP-run jobs</h3>
                <p>Quotes, crew days, donation receipts, and invoices live in one operations stack — fewer dropped handoffs.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Oakmere ERP used to schedule crews, track supplies, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>18</strong> Active jobs</div>
                    <div class="metric"><strong>$96k</strong> Pipeline</div>
                    <div class="metric"><strong>14</strong> Walkthroughs</div>
                </div>
                <div class="bars">
                    <span style="height:42%"></span><span style="height:68%"></span><span style="height:55%"></span>
                    <span style="height:80%"></span><span style="height:62%"></span><span style="height:90%"></span>
                    <span style="height:70%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Jobs & scheduling</li>
                    <li>Supplies & truck inventory</li>
                    <li>Invoices & payments</li>
                    <li>AI content + troubleshooting</li>
                </ul>
                <a class="btn btn-primary" style="margin-top:1rem" href="/admin">Open admin ERP</a>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the field</h2>
        <p class="lede">Guides for families, trustees, and listing agents in the Portland metro.</p>
        <div class="grid-3">
            @forelse($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @empty
                <div class="panel"><p>Blog posts will appear after seeding.</p></div>
            @endforelse
        </div>
    </div>
</section>
@endsection
