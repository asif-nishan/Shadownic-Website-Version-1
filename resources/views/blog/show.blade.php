@extends('layouts.app')

@section('title', $post['title'])
@section('meta_description', $post['excerpt'])

@section('content')

    <div class="breadcrumb">
        <div class="wrap">
            <a href="{{ route('home') }}">Home</a> /
            <a href="{{ route('blog.index') }}">Blog</a> /
            {{ $post['title'] }}
        </div>
    </div>

    <section class="tight">
        <div class="wrap article-head">
            <div class="eyebrow">Blog Article</div>
            <h1>{{ $post['title'] }}</h1>
        </div>
    </section>

    <section style="padding-top:0;"><div class="wrap article-body"><p>{{ $post['excerpt'] }}</p>@if(!empty($post['body']))<div class="rich-copy">{!! nl2br(e($post['body'])) !!}</div>@endif</div></section>

    <section class="cta-band">
        <div class="wrap">
            <h2>Talk to our team about this</h2>
            <a href="{{ route('contact.index') }}" class="btn btn-primary">Contact Us</a>
        </div>
    </section>

@endsection
