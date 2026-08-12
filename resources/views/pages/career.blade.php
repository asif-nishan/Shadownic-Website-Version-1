@extends('layouts.app')
@section('title','Career')
@section('meta_description',\App\Support\SiteContent::setting('career_text','Join the Shadownic Soft team.'))
@section('content')
<div class="breadcrumb"><div class="wrap"><a href="{{ route('home') }}">Home</a> / Career</div></div>
<section class="page-hero"><div class="wrap page-hero-inner"><span class="eyebrow">{{ \App\Support\SiteContent::setting('career_eyebrow','Career') }}</span><h1>{{ \App\Support\SiteContent::setting('career_title','Build software that runs real businesses') }}</h1><p class="lede">{{ \App\Support\SiteContent::setting('career_text') }}</p></div></section>
<section><div class="wrap grid-2"><article class="card"><span class="eyebrow">What We Look For</span><h2>People who care about useful software.</h2><ul class="check-list">@for($i=1;$i<=4;$i++)<li>{{ \App\Support\SiteContent::setting("career_look_{$i}") }}</li>@endfor</ul></article><article class="card dark-card"><span class="eyebrow">What You Get</span><h2>Real ownership and real business impact.</h2><ul class="check-list">@for($i=1;$i<=3;$i++)<li>{{ \App\Support\SiteContent::setting("career_get_{$i}") }}</li>@endfor</ul></article></div></section>
<section class="section-soft"><div class="wrap"><div class="section-head"><span class="eyebrow">Our Environment</span><h2>Work close to the problem.</h2><p class="lede">You will work with real requirements, real users and systems that support everyday business operations. That means learning quickly, communicating clearly and taking responsibility for quality.</p></div></div></section>
<section class="cta-band"><div class="wrap cta-inner"><div><h2>{{ \App\Support\SiteContent::setting('career_cta_title',"Don't see an open role that fits?") }}</h2><p>{{ \App\Support\SiteContent::setting('career_cta_text') }}</p></div><a href="{{ route('contact.index') }}" class="btn btn-primary">Get In Touch →</a></div></section>
@endsection
