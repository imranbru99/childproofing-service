@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Latchline delivers safety audits, stair gate installs, cabinet/drawer hardware, furniture anchoring, outlet/cord kits, and toddler follow-up visits across Chicagoland.</p>
        <div class="grid-3">
            @foreach([
                ['home-safety-audit','Home Safety Audit','https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1600&q=80'],
                ['stair-gate-install','Stair Gate Install','https://images.unsplash.com/photo-1484101403633-562f8917211b?auto=format&fit=crop&w=1600&q=80'],
                ['cabinet-hardware','Cabinet Hardware','https://images.unsplash.com/photo-1556912173-46c336c7fd55?auto=format&fit=crop&w=1600&q=80'],
                ['furniture-anchoring','Furniture Anchoring','https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=80'],
                ['outlet-cord-kit','Outlet & Cord Kit','https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1600&q=80'],
                ['toddler-follow-up','Toddler Follow-Up','https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1600&q=80'],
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
