@extends('layouts.app')
@section('title', 'Estate Cleanout Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Oakmere clears estates, probate properties, and downsizing moves across Portland, Beaverton, Lake Oswego, and the Willamette Valley.</p>
        <div class="grid-3">
            @foreach([
                ['full-estate-cleanout','Full Estate Cleanout','https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1200&q=80'],
                ['probate-property-clearing','Probate Property Clearing','https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1200&q=80'],
                ['senior-downsizing','Senior Downsizing','https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1200&q=80'],
                ['donation-auction-coordination','Donation & Auction Coordination','https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=1200&q=80'],
                ['light-demo-debris-haul','Light Demo & Debris Haul','https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1200&q=80'],
                ['sensitive-soft-cleanout','Sensitive Soft Cleanout','https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?auto=format&fit=crop&w=1200&q=80'],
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
