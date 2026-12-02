@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Contentforge offers Content Portfolio Diagnostic, Editorial Calendar Coaching, Narrative Structure Block, Pierrepont Content Lab, Creator Studio Cohort, and Editor-in-Chief Progress Review across Brooklyn, Williamsburg, Park Slope, Dumbo & Greater NYC.</p>
        <div class="grid-3">
            @foreach([
                ['content-portfolio-diagnostic','Content Portfolio Diagnostic','https://images.unsplash.com/photo-1499750310107-5fef28fdae35?auto=format&fit=crop&w=1600&q=80'],
                ['editorial-calendar-coaching','Editorial Calendar Coaching','https://images.unsplash.com/photo-1432886521188-91d06b5ea593?auto=format&fit=crop&w=1600&q=80'],
                ['narrative-structure-block','Narrative Structure Block','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['pierrepont-content-lab','Pierrepont Content Lab','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
                ['creator-studio-cohort','Creator Studio Cohort','https://images.unsplash.com/photo-1503676151724-2577492512d9?auto=format&fit=crop&w=1600&q=80'],
                ['editor-in-chief-progress-review','Editor-in-Chief Progress Review','https://images.unsplash.com/photo-1542744173-05336fcc7ed4?auto=format&fit=crop&w=1600&q=80'],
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
