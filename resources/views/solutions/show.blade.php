@extends('layouts.app')

@section('title', $solution['title'])
@section('meta_description', $solution['description'])

@section('content')

    <div class="breadcrumb">
        <div class="wrap">
            <a href="{{ route('home') }}">Home</a> /
            <a href="{{ route('solutions.index') }}">Solutions</a> /
            {{ $solution['title'] }}
        </div>
    </div>

    <section class="hero" style="padding: 60px 0;">
        <div class="wrap">
            <div class="eyebrow">Solution</div>
            <h1>{{ $solution['title'] }}</h1>
            <p class="lede">{{ $solution['description'] }}</p>
            <div class="hero-actions">
                <a href="{{ route('contact.index') }}" class="btn btn-primary">Request a Demo</a>
                <a href="{{ route('services.index') }}" class="btn btn-on-dark">View Related Services</a>
            </div>
        </div>
    </section>

    <section class="on-panel">
        <div class="wrap">
            <div class="section-head">
                <div class="eyebrow">Other Solutions</div>
                <h2>Explore more</h2>
            </div>
            <div class="grid-3">
                @foreach($solutions as $slug => $item)
                    @continue($item['title'] === $solution['title'])
                    <div class="card">
                        <h3>{{ $item['title'] }}</h3>
                        <p>{{ $item['description'] }}</p>
                        <a href="{{ route('solutions.show', $slug) }}" class="card-link">Learn More &rarr;</a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="cta-band">
        <div class="wrap">
            <h2>Let&rsquo;s Build Your Digital Solution</h2>
            <a href="{{ route('contact.index') }}" class="btn btn-primary">Contact Us</a>
        </div>
    </section>

@endsection
