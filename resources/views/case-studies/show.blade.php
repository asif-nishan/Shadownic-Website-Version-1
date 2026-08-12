@extends('layouts.app')

@section('title', $title)
@section('meta_description', $challenge)

@section('content')

    <div class="breadcrumb">
        <div class="wrap">
            <a href="{{ route('home') }}">Home</a> /
            <a href="{{ route('portfolio.index') }}">Portfolio</a> /
            {{ $title }}
        </div>
    </div>

    <section class="tight">
        <div class="wrap article-head">
            <div class="eyebrow">Case Study</div>
            <h1>{{ $title }}</h1>
            <div class="meta-row">
                <span>Client Industry: {{ $client_industry }}</span>
            </div>
        </div>
    </section>

    <section style="padding-top:0;">
        <div class="wrap article-body">
            <h2>Business Challenge</h2>
            <p>{{ $challenge }}</p>

            <h2>Implemented Solution</h2>
            <p>{{ $solution }}</p>

            <h2>Technology Used</h2>
            <div class="tag-list">
                @foreach($technology as $tech)
                    <span class="tag">{{ $tech }}</span>
                @endforeach
            </div>

            <h2 style="margin-top:1.6em;">Results</h2>
            <ul class="check-list">
                @foreach($results as $result)
                    <li>{{ $result }}</li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="cta-band">
        <div class="wrap">
            <h2>Want results like this for your business?</h2>
            <a href="{{ route('contact.index') }}" class="btn btn-primary">Contact Us</a>
        </div>
    </section>

@endsection
