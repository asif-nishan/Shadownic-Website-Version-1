@extends('layouts.app')
@section('title','Solutions')
@section('meta_description',\App\Support\SiteContent::setting('solutions_intro',$site['meta_description']))
@section('content')
<div class="breadcrumb"><div class="wrap"><a href="{{ route('home') }}">Home</a> / Solutions</div></div>
<section class="page-hero"><div class="wrap page-hero-inner"><span class="eyebrow">{{ \App\Support\SiteContent::setting('solutions_eyebrow','Solutions') }}</span><h1>{{ \App\Support\SiteContent::setting('solutions_title','Purpose-built solutions for your industry') }}</h1><p class="lede">{{ \App\Support\SiteContent::setting('solutions_intro') }}</p></div></section>
<section style="padding-top:20px;"><div class="wrap"><div class="grid-2">@foreach($solutions as $slug=>$solution)<article class="card solution-card"><div class="solution-index">{{ sprintf('%02d',$loop->iteration) }}</div><h3>{{ $solution['title'] }}</h3><p>{{ $solution['description'] }}</p><a href="{{ route('solutions.show',$slug) }}" class="card-link">Explore solution →</a></article>@endforeach</div></div></section>
<section class="cta-band"><div class="wrap cta-inner"><div><h2>{{ \App\Support\SiteContent::setting('solutions_cta_title',"Let's Build Your Digital Solution") }}</h2><p>{{ \App\Support\SiteContent::setting('solutions_cta_text') }}</p></div><a href="{{ route('contact.index') }}" class="btn btn-primary">Contact Us →</a></div></section>
@endsection
