@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Scaffold offers Skills Baseline Intake, Executive Function Coaching, IEP-Aligned Tutoring, Study Skills Lab, Small-Group Support Cohort, Team Progress Review across Ann Arbor, Ypsilanti, Saline, Chelsea & Washtenaw County.</p>
        <div class="grid-3">
            @foreach([
                ['skills-baseline-intake','Skills Baseline Intake','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['executive-function-coaching','Executive Function Coaching','https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1600&q=80'],
                ['iep-aligned-tutoring','IEP-Aligned Tutoring','https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80'],
                ['study-skills-lab','Study Skills Lab','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
                ['small-group-support-cohort','Small-Group Support Cohort','https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80'],
                ['team-progress-review','Team Progress Review','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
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
