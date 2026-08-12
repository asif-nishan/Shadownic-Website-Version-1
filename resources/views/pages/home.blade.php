@extends('layouts.app')
@section('title','Home')
@section('meta_description', $site['meta_description'])
@section('content')

<section class="hero hero-modern">
    <div class="hero-grid-pattern"></div>
    <div class="wrap hero-layout">
        <div class="hero-copy">
            <span class="eyebrow">{{ \App\Support\SiteContent::setting('home_eyebrow','Business Automation Software') }}</span>
            <h1>{{ \App\Support\SiteContent::setting('hero_title','Software that helps your business run better.') }}</h1>
            <p class="lede">{{ \App\Support\SiteContent::setting('hero_text','Practical, scalable software solutions for retail, HR, service operations, e-commerce and growing organizations.') }}</p>
            <div class="hero-actions">
                <a href="{{ route('solutions.index') }}" class="btn btn-primary">{{ \App\Support\SiteContent::setting('home_hero_primary','Explore Solutions') }} <span>→</span></a>
                <a href="{{ route('contact.index') }}" class="btn btn-on-dark">{{ \App\Support\SiteContent::setting('home_hero_secondary','Request a Demo') }}</a>
            </div>
            <div class="hero-trust"><span>✓ Business-focused</span><span>✓ Customizable</span><span>✓ Support after launch</span></div>
        </div>
        <div class="hero-visual">
            <div class="system-window">
                <div class="window-bar"><span></span><span></span><span></span><b>SHADOWNIC / SYSTEMS</b></div>
                <div class="system-head"><div><small>OPERATIONS OVERVIEW</small><strong>Connected Business Stack</strong></div><i>● LIVE</i></div>
                <div class="system-grid">
                    @foreach(['ATTENDANCE','POS + INVENTORY','QUEUE','PARKING','E-COMMERCE','CUSTOM BUILD'] as $item)
                    <div class="system-card"><span class="system-icon">{{ $loop->iteration }}</span><div><b>{{ $item }}</b><small>{{ $loop->last ? 'ON REQUEST' : 'ONLINE' }}</small></div><em>{{ $loop->last ? '↗' : '✓' }}</em></div>
                    @endforeach
                </div>
                <div class="system-footer"><span>Real workflows</span><span>Reliable data</span><span>Clear reporting</span></div>
            </div>
        </div>
    </div>
</section>

<section class="section-soft">
    <div class="wrap">
        <div class="section-head">
            <span class="eyebrow">{{ \App\Support\SiteContent::setting('home_services_eyebrow','What We Build') }}</span>
            <h2>{{ \App\Support\SiteContent::setting('home_services_title','Software modules for every part of your operation') }}</h2>
            <p class="lede">{{ \App\Support\SiteContent::setting('home_services_text','Choose a focused module or combine multiple systems into one connected business platform.') }}</p>
        </div>
        <div class="grid-3 service-grid">
            @foreach($services as $slug => $service)
            <article class="card service-card">
                <div class="card-top"><span class="index">{{ sprintf('%02d',$loop->iteration) }}</span><span class="mini-arrow">↗</span></div>
                <h3>{{ $service['title'] }}</h3>
                <p>{{ $service['tagline'] }}</p>
                @if(!empty($service['features']))<div class="tag-list service-tags">@foreach(array_slice($service['features'],0,3) as $feature)<span class="tag">{{ $feature }}</span>@endforeach</div>@endif
                <a href="{{ route('services.show',$slug) }}" class="card-link">Explore service <span>→</span></a>
            </article>
            @endforeach
        </div>
    </div>
</section>

<section class="stats-section on-dark">
    <div class="wrap"><div class="stat-strip">
        @for($i=1;$i<=4;$i++)<div class="stat"><b>{{ \App\Support\SiteContent::setting("home_stat_{$i}_value") }}</b><span>{{ \App\Support\SiteContent::setting("home_stat_{$i}_label") }}</span></div>@endfor
    </div></div>
</section>

<section>
    <div class="wrap">
        <div class="section-head">
            <span class="eyebrow">{{ \App\Support\SiteContent::setting('home_why_eyebrow','Why Choose Shadownic Soft') }}</span>
            <h2>{{ \App\Support\SiteContent::setting('home_why_title','Business-focused software development') }}</h2>
            <p class="lede">{{ \App\Support\SiteContent::setting('home_why_text') }}</p>
        </div>
        <div class="grid-4">
            @for($i=1;$i<=4;$i++)<article class="card value-card"><span class="value-number">0{{ $i }}</span><h3>{{ \App\Support\SiteContent::setting("home_why_{$i}_title") }}</h3><p>{{ \App\Support\SiteContent::setting("home_why_{$i}_text") }}</p></article>@endfor
        </div>
    </div>
</section>

<section class="section-soft">
    <div class="wrap">
        <div class="section-head">
            <span class="eyebrow">{{ \App\Support\SiteContent::setting('home_process_eyebrow','How We Work') }}</span>
            <h2>{{ \App\Support\SiteContent::setting('home_process_title','From business problem to dependable software') }}</h2>
            <p class="lede">{{ \App\Support\SiteContent::setting('home_process_text') }}</p>
        </div>
        <div class="process-list process-modern">
            @for($i=1;$i<=3;$i++)<div class="step"><span class="num">0{{ $i }}</span><h3>{{ \App\Support\SiteContent::setting("home_process_{$i}_title") }}</h3><p>{{ \App\Support\SiteContent::setting("home_process_{$i}_text") }}</p></div>@endfor
        </div>
    </div>
</section>

<section>
    <div class="wrap">
        <div class="section-head"><span class="eyebrow">Featured Work</span><h2>Projects built around real operations</h2><p class="lede">Explore selected examples of systems designed to solve measurable business problems.</p></div>
        <div class="grid-3">
        @foreach($portfolio as $project)<article class="card portfolio-card"><div class="project-label">{{ $project['industry'] }}</div><h3>{{ $project['title'] }}</h3><p>{{ $project['solution'] }}</p>@if(!empty($project['results']))<div class="tag-list">@foreach(array_slice($project['results'],0,3) as $result)<span class="tag">{{ $result }}</span>@endforeach</div>@endif<a href="{{ route($project['case_study_route'] ?? 'portfolio.index') }}" class="card-link">Read case study <span>→</span></a></article>@endforeach
        </div>
    </div>
</section>

<section class="section-soft">
    <div class="wrap">
        <div class="section-head"><span class="eyebrow">Frequently Asked Questions</span><h2>Questions businesses ask before starting</h2></div>
        <div class="faq-grid">@for($i=1;$i<=4;$i++)<details class="faq-item"><summary>{{ \App\Support\SiteContent::setting("home_faq_{$i}_q") }}<span>+</span></summary><p>{{ \App\Support\SiteContent::setting("home_faq_{$i}_a") }}</p></details>@endfor</div>
    </div>
</section>

<section class="cta-band cta-modern"><div class="wrap cta-inner"><div><span class="eyebrow">Ready when you are</span><h2>{{ \App\Support\SiteContent::setting('home_cta_title',"Let's Build Your Digital Solution") }}</h2><p>{{ \App\Support\SiteContent::setting('home_cta_text') }}</p></div><a href="{{ route('contact.index') }}" class="btn btn-primary">{{ \App\Support\SiteContent::setting('home_cta_button','Start a Conversation') }} →</a></div></section>
@endsection
