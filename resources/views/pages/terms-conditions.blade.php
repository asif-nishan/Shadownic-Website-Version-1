@extends('layouts.app')
@section('title',\App\Support\SiteContent::setting('terms_title','Terms & Conditions'))
@section('meta_description','Terms & Conditions of '. $site['name'])
@section('content')
<div class="breadcrumb"><div class="wrap"><a href="{{ route('home') }}">Home</a> / Terms & Conditions</div></div>
<section class="tight"><div class="wrap article-head"><span class="eyebrow">Legal</span><h1>{{ \App\Support\SiteContent::setting('terms_title','Terms & Conditions') }}</h1><p class="lede">The terms that apply to use of this website.</p></div></section>
<section style="padding-top:0"><div class="wrap article-body rich-copy">{!! nl2br(e(\App\Support\SiteContent::setting('terms_conditions',''))) !!}</div></section>
@endsection
