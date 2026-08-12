@extends('layouts.app')
@section('title',\App\Support\SiteContent::setting('privacy_title','Privacy Policy'))
@section('meta_description','Privacy Policy of '. $site['name'])
@section('content')
<div class="breadcrumb"><div class="wrap"><a href="{{ route('home') }}">Home</a> / Privacy Policy</div></div>
<section class="tight"><div class="wrap article-head"><span class="eyebrow">Legal</span><h1>{{ \App\Support\SiteContent::setting('privacy_title','Privacy Policy') }}</h1><p class="lede">How we handle information when you use this website.</p></div></section>
<section style="padding-top:0"><div class="wrap article-body rich-copy">{!! nl2br(e(\App\Support\SiteContent::setting('privacy_policy',''))) !!}</div></section>
@endsection
