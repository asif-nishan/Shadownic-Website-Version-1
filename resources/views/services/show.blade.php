@extends('layouts.app')

@section('title', $service['title'])
@section('meta_description', $service['intro'] ?? $service['tagline'])

@section('content')
<div class="breadcrumb"><div class="wrap"><a href="{{ route('home') }}">Home</a> / <a href="{{ route('services.index') }}">Services</a> / {{ $service['title'] }}</div></div>

<section class="service-detail-hero">
    <div class="wrap service-detail-grid">
        <div>
            <span class="eyebrow">Software Service</span>
            <h1>{{ $service['title'] }}</h1>
            <p class="service-tagline">{{ $service['tagline'] }}</p>
            <p class="lede">{{ $service['intro'] }}</p>
            <div class="hero-actions">
                <a href="{{ route('contact.index') }}" class="btn btn-primary">Request a Consultation <span>→</span></a>
                <a href="{{ route('services.index') }}" class="btn btn-outline">Explore All Services</a>
            </div>
        </div>
        <div class="service-hero-panel">
            <span class="panel-label">BUSINESS OUTCOME</span>
            <strong>{{ $service['tagline'] }}</strong>
            <div class="panel-line"></div>
            <span class="panel-label">DELIVERY MODEL</span>
            <div class="panel-tags">
                <span>Web Application</span><span>Cloud Ready</span><span>Customizable</span>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="wrap">
        <div class="service-overview">
            <div class="section-head">
                <span class="eyebrow">Overview</span>
                <h2>Built to solve real operational challenges</h2>
            </div>
            <div class="rich-copy"><p>{{ $service['overview'] ?? $service['intro'] }}</p></div>
        </div>
    </div>
</section>

@if(!empty($service['features']))
<section class="section-soft">
    <div class="wrap">
        <div class="section-head">
            <span class="eyebrow">Capabilities</span>
            <h2>What the solution can handle</h2>
            <p class="lede">A modular architecture lets you start with the capabilities you need and expand as your operation grows.</p>
        </div>
        <div class="capability-grid">
            @foreach($service['features'] as $feature)
            <div class="capability-card"><span class="capability-icon">{{ sprintf('%02d',$loop->iteration) }}</span><div><h3>{{ $feature }}</h3><p>Configured around your business rules, users and reporting requirements.</p></div></div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if(!empty($service['modules']) || !empty($service['integrations']))
<section>
    <div class="wrap grid-2">
        @if(!empty($service['modules']))
        <div class="service-info-card">
            <span class="eyebrow">Modules</span><h2>Core components</h2>
            <ul class="feature-list">@foreach($service['modules'] as $item)<li>{{ $item }}</li>@endforeach</ul>
        </div>
        @endif
        @if(!empty($service['integrations']))
        <div class="service-info-card dark-card">
            <span class="eyebrow">Integration</span><h2>Connect with your existing ecosystem</h2>
            <p>Where required, the solution can integrate with the hardware, payment services, APIs and systems already used by your organization.</p>
            <div class="tag-list">@foreach($service['integrations'] as $item)<span class="tag">{{ $item }}</span>@endforeach</div>
        </div>
        @endif
    </div>
</section>
@endif

@if(!empty($service['benefits']))
<section class="section-soft">
    <div class="wrap grid-2 service-benefits-layout">
        <div>
            <span class="eyebrow">Business Value</span>
            <h2>Designed for measurable operational improvement</h2>
            <p class="lede">Technology is useful when it improves the way people work. Our implementation focuses on control, accuracy, visibility and ease of use.</p>
        </div>
        <div class="benefit-grid">@foreach($service['benefits'] as $benefit)<div class="benefit-item"><span>✓</span>{{ $benefit }}</div>@endforeach</div>
    </div>
</section>
@endif

@if(!empty($service['suitable_for']))
<section>
    <div class="wrap">
        <div class="section-head center"><span class="eyebrow">Ideal For</span><h2>Organizations that can benefit</h2></div>
        <div class="tag-list centered-tags">@foreach($service['suitable_for'] as $item)<span class="tag">{{ $item }}</span>@endforeach</div>
    </div>
</section>
@endif

@if(!empty($service['process']))
<section class="on-dark">
    <div class="wrap">
        <div class="section-head"><span class="eyebrow">Implementation</span><h2>Our approach from discovery to deployment</h2><p class="lede">A structured delivery process reduces risk and keeps the final system aligned with your business objectives.</p></div>
        <div class="process-list process-modern service-process">
            @foreach($service['process'] as $step)
            <div class="step"><div class="num">{{ sprintf('%02d',$loop->iteration) }}</div><h3>{{ $step }}</h3><p>Plan, validate and document this stage before moving to the next milestone.</p></div>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="section-soft">
    <div class="wrap">
        <div class="section-head"><span class="eyebrow">Explore More</span><h2>Other software services</h2></div>
        <div class="grid-3">
            @foreach($services as $slug => $item)
                @continue($item['title'] === $service['title'])
                <article class="card"><div class="project-label">Shadownic Soft Service</div><h3>{{ $item['title'] }}</h3><p>{{ $item['tagline'] }}</p><a href="{{ route('services.show', $slug) }}" class="card-link">View Service →</a></article>
            @endforeach
        </div>
    </div>
</section>

<section class="cta-band cta-modern"><div class="wrap cta-inner"><div><span class="eyebrow">Start a Project</span><h2>Ready to improve this part of your business?</h2><p>Share your current workflow and goals. Our team can recommend the right architecture and implementation approach.</p></div><a href="{{ route('contact.index') }}" class="btn btn-primary">Talk to Our Team →</a></div></section>
@endsection
