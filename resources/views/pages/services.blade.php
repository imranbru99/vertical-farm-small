@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Tierlight runs multi-tier leafy greens, herb racks, chef samples, neighborhood drops, rack commissioning, and LED recipe tuning across Chicago.</p>
        <div class="grid-3">
            @foreach([
                ['leafy-rack','Leafy Greens Rack Cycle','https://images.unsplash.com/photo-1605812860427-4024433a70fd?auto=format&fit=crop&w=1600&q=80'],
                ['herb-tier','Herb Tier Cycle','https://images.unsplash.com/photo-1574943320219-553eb213f72d?auto=format&fit=crop&w=1600&q=80'],
                ['kitchen-sample','Kitchen Sample','https://images.unsplash.com/photo-1461354464878-ad924f0bd850?auto=format&fit=crop&w=1600&q=80'],
                ['neighborhood-drop','Neighborhood Drop','https://images.unsplash.com/photo-1523348835320-1e3e5b4c4b0f?auto=format&fit=crop&w=1600&q=80'],
                ['rack-commission','Rack Commissioning','https://images.unsplash.com/photo-1592982537447-7440770cbfc9?auto=format&fit=crop&w=1600&q=80'],
                ['led-recipe','LED Recipe Tune','https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1600&q=80'],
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
