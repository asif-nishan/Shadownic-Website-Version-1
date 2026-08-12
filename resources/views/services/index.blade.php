@extends('layouts.app')
@section('title','Services')
@section('meta_description',\App\Support\SiteContent::setting('services_intro',$site['meta_description']))
@section('content')
<div class="breadcrumb"><div class="wrap"><a href="{{ route('home') }}">Home</a> / Services</div></div>
<section class="page-hero services-landing-hero">
    <div class="wrap page-hero-inner">
        <span class="eyebrow">{{ \App\Support\SiteContent::setting('services_eyebrow','Services') }}</span>
        <h1>{{ \App\Support\SiteContent::setting('services_title','Software built around how your business runs') }}</h1>
        <p class="lede">{{ \App\Support\SiteContent::setting('services_intro') }}</p>
        <div class="hero-actions"><a href="{{ route('contact.index') }}" class="btn btn-primary">Discuss Your Requirements →</a><a href="#service-catalog" class="btn btn-outline">Explore Services</a></div>
    </div>
</section>
<section id="service-catalog">
    <div class="wrap">
        <div class="section-head">
            <span class="eyebrow">Our Capabilities</span>
            <h2>Technology designed around business outcomes</h2>
            <p class="lede">From workforce management and retail operations to customer flow, parking, e-commerce and custom enterprise applications, we build software that helps teams work with greater control and clarity.</p>
        </div>
        <div class="grid-3 service-grid">
            @foreach($services as $slug=>$service)
            <article class="card service-card">
                <div class="service-visual service-visual-{{ \Illuminate\Support\Str::slug($slug) }}" aria-hidden="true">
                    <div class="service-visual-face service-visual-front">
                        <div class="visual-orb"></div>
                        <div class="visual-device">
                            <div class="visual-screen"><span class="visual-screen-title">{{ $service['title'] }}</span><span class="visual-screen-line"></span><span class="visual-screen-line short"></span><span class="visual-screen-stat">LIVE</span></div>
                            <div class="visual-base"></div>
                        </div>
                        <span class="visual-label">{{ $service['title'] }}</span>
                    </div>
                    <div class="service-visual-face service-visual-back">
                        <span class="visual-back-kicker">BUILT FOR OPERATIONS</span>
                        <strong>{{ !empty($service['features']) ? $service['features'][0] : 'Business-ready workflow' }}</strong>
                        <span>{{ !empty($service['features']) ? $service['features'][1] ?? 'Centralized visibility' : 'Centralized visibility' }}</span>
                    </div>
                </div>
                <div class="card-top"><span class="index">{{ sprintf('%02d',$loop->iteration) }}</span><span class="mini-arrow">↗</span></div>
                <div class="project-label">Software Solution</div>
                <h3>{{ $service['title'] }}</h3>
                <p>{{ $service['tagline'] }}</p>
                @if(!empty($service['features']))
                <ul class="feature-list compact">@foreach(array_slice($service['features'],0,4) as $feature)<li>{{ $feature }}</li>@endforeach</ul>
                @endif
                <a href="{{ route('services.show',$slug) }}" class="card-link">Explore Service →</a>
            </article>
            @endforeach
        </div>
    </div>
</section>
<section class="section-soft">
    <div class="wrap">
        <div class="section-head center"><span class="eyebrow">Why Shadownic Soft</span><h2>More than development — a practical technology partnership</h2></div>
        <div class="grid-3">
            <article class="card"><div class="value-number">01</div><h3>Business-first discovery</h3><p>We understand your workflow, users, data and reporting needs before deciding how the software should work.</p></article>
            <article class="card"><div class="value-number">02</div><h3>Modular & scalable</h3><p>Start with essential capabilities and expand into additional modules, branches, devices and integrations over time.</p></article>
            <article class="card"><div class="value-number">03</div><h3>Support beyond launch</h3><p>We help with deployment, user adoption, troubleshooting, maintenance and continuous improvement.</p></article>
        </div>
    </div>
</section>
<section class="cta-band"><div class="wrap cta-inner"><div><span class="eyebrow">Let's Talk</span><h2>{{ \App\Support\SiteContent::setting('services_cta_title','Not sure which module fits your business?') }}</h2><p>{{ \App\Support\SiteContent::setting('services_cta_text') }}</p></div><a href="{{ route('contact.index') }}" class="btn btn-primary">{{ \App\Support\SiteContent::setting('services_cta_button','Request a Demo') }} →</a></div></section>
@endsection
