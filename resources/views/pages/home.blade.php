@extends('layouts.app')

@section('title', 'Clearhelm Dialysis Routes')
@section('meta_description', 'Tampa dialysis travel with chair boards, clinic windows, and lodging holds on one chart - not a fax trail that loses the next treatment stop.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Clearhelm<br>Dialysis Routes</h1>
        <p>Tampa dialysis travel with chair boards, clinic windows, and lodging holds on one chart - not a fax trail that loses the next treatment stop.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Coordinate dialysis travel</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse dialysis services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Clearhelm provides chair briefs, clinic-match desks, route itinerary stacks, care-pack routing, treatment lodging logistics, and travel-week support across Tampa Bay corridors.</p>
        <div class="grid-3">
            @foreach([
                ['chair-brief','Chair Brief','Treatments and clinics first.','https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1600&q=80'],
                ['clinic-match-desk','Clinic Match Desk','Chair notes before tickets.','https://images.unsplash.com/photo-1542273917363-3b1817f69a2d?auto=format&fit=crop&w=1600&q=80'],
                ['route-itinerary','Route Itinerary','Days through last treatment close.','https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Tampa travelers choose Clearhelm</h2>
        <p class="lede">A dialysis travel desk that treats chair briefs, clinic desks, and treatment lodging as one continuum travelers can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Chair boards that stick</h3>
                <p>Treatment notes and clinic windows live with the trip.</p>
            </div>
            <div class="panel">
                <h3>Clinic windows that do not drift</h3>
                <p>Chair holds sit beside lodging maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run dialysis ops</h3>
                <p>Trips, care packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Clearhelm ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>20</strong> Routes in pipeline</div>
                    <div class="metric"><strong>$610k</strong> Booking pipeline</div>
                    <div class="metric"><strong>12</strong> Open chair slots</div>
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
