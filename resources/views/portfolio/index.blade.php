@extends('layouts.app')
@section('title','Portfolio')
@section('meta_description',\App\Support\SiteContent::setting('portfolio_intro',$site['meta_description']))
@section('content')
<div class="breadcrumb"><div class="wrap"><a href="{{ route('home') }}">Home</a> / Portfolio</div></div>
<section class="page-hero"><div class="wrap page-hero-inner"><span class="eyebrow">{{ \App\Support\SiteContent::setting('portfolio_eyebrow','Portfolio') }}</span><h1>{{ \App\Support\SiteContent::setting('portfolio_title','Selected projects and business outcomes') }}</h1><p class="lede">{{ \App\Support\SiteContent::setting('portfolio_intro') }}</p></div></section>
<section style="padding-top:20px;"><div class="wrap"><div class="grid-3">@foreach($projects as $project)<article class="card portfolio-card"><div class="project-label">{{ $project['industry'] }}</div><h3>{{ $project['title'] }}</h3><p>{{ $project['solution'] }}</p><div class="tag-list">@foreach($project['results'] as $result)<span class="tag">{{ $result }}</span>@endforeach</div><a href="{{ route($project['case_study_route'] ?? 'portfolio.index') }}" class="card-link">Read case study →</a></article>@endforeach</div></div></section>
<section class="cta-band"><div class="wrap cta-inner"><div><h2>{{ \App\Support\SiteContent::setting('portfolio_cta_title','Have a similar project in mind?') }}</h2><p>{{ \App\Support\SiteContent::setting('portfolio_cta_text') }}</p></div><a href="{{ route('contact.index') }}" class="btn btn-primary">Discuss Your Project →</a></div></section>
@endsection
