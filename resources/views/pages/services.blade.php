@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ubcforge offers Forest Skills Diagnostic, Environmental Methods Coaching, Ethics Review Block, Fieldwork Lab Studio, Coast Scholar Cohort, and Chair Progress Review across Vancouver, Burnaby, Richmond, Surrey & Metro Vancouver.</p>
        <div class="grid-3">
            @foreach([
                ['forest-skills-diagnostic','Forest Skills Diagnostic','https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=80'],
                ['environmental-methods-coaching','Environmental Methods Coaching','https://images.unsplash.com/photo-1497366754035-f20096839501?auto=format&fit=crop&w=1600&q=80'],
                ['ethics-review-block','Ethics Review Block','https://images.unsplash.com/photo-1540959733332-eab4de83b42e?auto=format&fit=crop&w=1600&q=80'],
                ['fieldwork-lab-studio','Fieldwork Lab Studio','https://images.unsplash.com/photo-1576678922294-8b40e3331ce7?auto=format&fit=crop&w=1600&q=80'],
                ['coast-scholar-cohort','Coast Scholar Cohort','https://images.unsplash.com/photo-1551190822-a9333d79a840?auto=format&fit=crop&w=1600&q=80'],
                ['chair-progress-review','Chair Progress Review','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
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
