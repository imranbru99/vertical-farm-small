@extends('layouts.app')

@section('title', 'Tierlight Farms')
@section('meta_description', 'Small-footprint vertical racks growing Chicago leafy greens and herbs — tier schedules, LED recipes, and kitchen drops tracked in one ERP.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Tierlight<br>Farms</h1>
        <p>Small-footprint vertical racks growing Chicago leafy greens and herbs — tier schedules, LED recipes, and kitchen drops tracked in one ERP.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a kitchen sample</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View rack programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Tierlight runs multi-tier leafy greens, herb racks, chef samples, neighborhood drops, rack commissioning, and LED recipe tuning across Chicago.</p>
        <div class="grid-3">
            @foreach([
                ['leafy-rack','Leafy Greens Rack Cycle','Multi-tier salad greens on LED recipes.','https://images.unsplash.com/photo-1605812860427-4024433a70fd?auto=format&fit=crop&w=1600&q=80'],
                ['herb-tier','Herb Tier Cycle','Dedicated herb tiers for garnish programs.','https://images.unsplash.com/photo-1574943320219-553eb213f72d?auto=format&fit=crop&w=1600&q=80'],
                ['neighborhood-drop','Neighborhood Drop','Fixed kitchen windows across near-west Chicago.','https://images.unsplash.com/photo-1461354464878-ad924f0bd850?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why neighborhood kitchens choose Tierlight</h2>
        <p class="lede">Short delivery routes, rack-level harvest plans, and SKUs that fit small walk-ins — not warehouse cases meant for stadium kitchens.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Tier-aware planning</h3>
                <p>We schedule upper and lower racks separately so light recipes match crop needs.</p>
            </div>
            <div class="panel">
                <h3>Neighborhood drops</h3>
                <p>Near-west routes keep greens close to service, not stuck on expressways.</p>
            </div>
            <div class="panel">
                <h3>ERP for small farms</h3>
                <p>LED hours, tray counts, and invoices share one record your staff can trust.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Tierlight ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>64</strong> Active trays</div>
                    <div class="metric"><strong>$78k</strong> Pipeline</div>
                    <div class="metric"><strong>26</strong> Kitchen accounts</div>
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
