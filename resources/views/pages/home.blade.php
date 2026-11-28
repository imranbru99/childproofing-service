@extends('layouts.app')

@section('title', 'Latchline Home Safety')
@section('meta_description', 'Childproofing that fits real Chicago homes — room audits, gate installs, cabinet hardware, and ERP-tracked follow-ups before crawlers reach the stairs.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Latchline<br>Home Safety</h1>
        <p>Childproofing that fits real Chicago homes — room audits, gate installs, cabinet hardware, and ERP-tracked follow-ups before crawlers reach the stairs.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a home safety audit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View childproofing services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Latchline delivers safety audits, stair gate installs, cabinet/drawer hardware, furniture anchoring, outlet/cord kits, and toddler follow-up visits across Chicagoland.</p>
        <div class="grid-3">
            @foreach([
                ['home-safety-audit','Home Safety Audit','Prioritized hazard map before you buy.','https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1600&q=80'],
                ['stair-gate-install','Stair Gate Install','Measured mounts for real openings.','https://images.unsplash.com/photo-1484101403633-562f8917211b?auto=format&fit=crop&w=1600&q=80'],
                ['furniture-anchoring','Furniture Anchoring','Tip-over prevention with wall notes.','https://images.unsplash.com/photo-1556912173-46c336c7fd55?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why parents hire Latchline</h2>
        <p class="lede">Installers who treat stair gates, cabinet locks, and outlet covers as a documented system — not a shopping bag dumped in the foyer.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Room-by-room audits</h3>
                <p>We map hazards before buying hardware so spend matches risk.</p>
            </div>
            <div class="panel">
                <h3>Hardware that sticks</h3>
                <p>Gates and locks installed with landlord-friendly options when needed.</p>
            </div>
            <div class="panel">
                <h3>ERP-run projects</h3>
                <p>Materials, appointments, and invoices stay on one job for clear follow-ups.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Latchline ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>28</strong> Active homes</div>
                    <div class="metric"><strong>$74k</strong> Pipeline</div>
                    <div class="metric"><strong>190</strong> Hardware kits</div>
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
