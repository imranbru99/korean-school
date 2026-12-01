@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Hangullane offers Hangul Skills Diagnostic, CSAT Math Coaching, Korean Literature Block, Teheran-ro Homework Lab, Heritage Learner Cohort, and Director Progress Review across Seoul, Gangnam, Jongno, Mapo & Greater Seoul.</p>
        <div class="grid-3">
            @foreach([
                ['hangul-skills-diagnostic','Hangul Skills Diagnostic','https://images.unsplash.com/photo-1524177904796-058fe73fb303?auto=format&fit=crop&w=1600&q=80'],
                ['csat-math-coaching','CSAT Math Coaching','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['korean-literature-block','Korean Literature Block','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['teheran-ro-homework-lab','Teheran-ro Homework Lab','https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80'],
                ['heritage-learner-cohort','Heritage Learner Cohort','https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1600&q=80'],
                ['director-progress-review','Director Progress Review','https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80'],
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
