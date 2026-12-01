@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Brushvale offers Studio Admissions, Fine Arts Degree Tracks, Critique Studio Access, Gallery Placement Desk, Campus Housing & Registrar, and continuing studio education pathways across Santa Fe, Albuquerque, Taos, Los Alamos & Northern New Mexico.</p>
        <div class="grid-3">
            @foreach([
                ['studio-admissions','Studio Admissions','https://images.unsplash.com/photo-1460661419841-afba85d2040a?auto=format&fit=crop&w=1600&q=80'],
                ['fine-arts-degree-tracks','Fine Arts Degree Tracks','https://images.unsplash.com/photo-1579783961688-7dbe397881f6?auto=format&fit=crop&w=1600&q=80'],
                ['critique-studio-access','Critique Studio Access','https://images.unsplash.com/photo-1541961017774-22349e4a81e2?auto=format&fit=crop&w=1600&q=80'],
                ['gallery-placement-desk','Gallery Placement Desk','https://images.unsplash.com/photo-1513364777864-46f556772df4?auto=format&fit=crop&w=1600&q=80'],
                ['campus-housing-registrar','Campus Housing & Registrar','https://images.unsplash.com/photo-1464145433975-27cb8ecc21b3?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-studio-education','Continuing Studio Education','https://images.unsplash.com/photo-1547891654-61520bdd5049?auto=format&fit=crop&w=1600&q=80'],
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
