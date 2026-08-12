<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title',$site['name']) | {{ $site['tagline'] }}</title>
<meta name="description" content="@yield('meta_description',$site['meta_description'])">
@if($site['favicon'])<link rel="icon" href="{{ asset($site['favicon']) }}">@endif
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
@if($site['adsense']){!! $site['adsense'] !!}@endif
@stack('head')
</head>
<body>
<div class="status-strip"><div class="wrap status-inner"><div class="modules"><span>ATTENDANCE</span><span>POS &amp; INVENTORY</span><span>QUEUE</span><span>PARKING</span><span>E-COMMERCE</span><span>CUSTOM BUILD</span></div><div class="contact-line"><a href="tel:{{ $site['phone'] }}">{{ $site['phone'] }}</a><a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></div></div></div>
<header class="site-header">
<div class="wrap nav-row">
<a href="{{ route('home') }}" class="brand">@if($site['logo'])<img src="{{ asset($site['logo']) }}" alt="{{ $site['name'] }}">@else<span class="mark">S<span>.</span></span>@endif <span>{{ $site['name'] }}</span></a>
<nav class="main-nav"><ul>
<li class="{{ request()->routeIs('home')?'active':'' }}"><a href="{{ route('home') }}">Home</a></li>
<li class="{{ request()->routeIs('about')?'active':'' }}"><a href="{{ route('about') }}">About</a></li>
<li class="dropdown {{ request()->routeIs('services.*')?'active':'' }}"><a href="{{ route('services.index') }}">Services <small>⌄</small></a><div class="submenu">@foreach(\App\Support\SiteContent::services() as $slug=>$service)<a href="{{ route('services.show',$slug) }}">{{ $service['title'] }}</a>@endforeach</div></li>
<li class="dropdown {{ request()->routeIs('solutions.*')?'active':'' }}"><a href="{{ route('solutions.index') }}">Solutions <small>⌄</small></a><div class="submenu">@foreach(\App\Support\SiteContent::solutions() as $slug=>$solution)<a href="{{ route('solutions.show',$slug) }}">{{ $solution['title'] }}</a>@endforeach</div></li>
<li class="{{ request()->routeIs('portfolio.*','case-study.*')?'active':'' }}"><a href="{{ route('portfolio.index') }}">Portfolio</a></li>
<li class="{{ request()->routeIs('blog.*')?'active':'' }}"><a href="{{ route('blog.index') }}">Insights</a></li>
<li class="{{ request()->routeIs('career')?'active':'' }}"><a href="{{ route('career') }}">Career</a></li>
</ul></nav>
<div class="nav-cta"><a href="{{ route('contact.index') }}" class="btn btn-primary">Let's Talk <span>→</span></a><button class="mobile-menu-btn" type="button" aria-label="Open menu" onclick="document.body.classList.toggle('menu-open')">☰</button></div>
</div>
<div class="mobile-nav"><a href="{{ route('home') }}">Home</a><a href="{{ route('about') }}">About</a><a href="{{ route('services.index') }}">Services</a><a href="{{ route('solutions.index') }}">Solutions</a><a href="{{ route('portfolio.index') }}">Portfolio</a><a href="{{ route('blog.index') }}">Insights</a><a href="{{ route('career') }}">Career</a><a href="{{ route('contact.index') }}">Contact</a></div>
</header>
<main>@yield('content')</main>
<footer class="site-footer"><div class="wrap"><div class="footer-grid">
<div class="footer-brand"><a href="{{ route('home') }}" class="footer-logo-link">@if(!empty($site['footer_logo']))<img class="footer-logo-image" src="{{ asset($site['footer_logo']) }}" alt="{{ $site['name'] }} footer logo">@elseif($site['logo'])<img class="footer-logo-image" src="{{ asset($site['logo']) }}" alt="{{ $site['name'] }}">@else<span class="mark">S<span>.</span></span><span>{{ $site['name'] }}</span>@endif</a><p>{{ $site['footer_text'] }}</p><div class="footer-social">@if($site['facebook'])<a href="{{ $site['facebook'] }}" target="_blank" rel="noopener">Facebook</a>@endif @if($site['linkedin'])<a href="{{ $site['linkedin'] }}" target="_blank" rel="noopener">LinkedIn</a>@endif @if($site['youtube'])<a href="{{ $site['youtube'] }}" target="_blank" rel="noopener">YouTube</a>@endif</div></div>
<div><h4>Company</h4><ul><li><a href="{{ route('about') }}">About Us</a></li><li><a href="{{ route('portfolio.index') }}">Portfolio</a></li><li><a href="{{ route('blog.index') }}">Insights</a></li><li><a href="{{ route('career') }}">Career</a></li></ul></div>
<div><h4>Solutions</h4><ul>@foreach(\App\Support\SiteContent::solutions() as $slug=>$solution)<li><a href="{{ route('solutions.show',$slug) }}">{{ $solution['title'] }}</a></li>@endforeach</ul></div>
<div><h4>Get In Touch</h4><ul><li><a href="tel:{{ $site['phone'] }}">{{ $site['phone'] }}</a></li><li><a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></li><li>{{ $site['address'] }}</li></ul></div>
</div><div class="footer-bottom"><span class="footer-signature">Built for better business operations.</span><span>&copy; {{ date('Y') }} {{ $site['name'] }}. All Rights Reserved.</span><span><a href="{{ route('privacy-policy') }}">Privacy</a> / <a href="{{ route('terms-conditions') }}">Terms</a></span></div></div></footer>

@php
$chatEnabled = \App\Support\SiteContent::setting('chat_enabled','1') === '1';
$wa = preg_replace('/[^0-9]/','',\App\Support\SiteContent::setting('chat_whatsapp',''));
$waMessage = rawurlencode(\App\Support\SiteContent::setting('chat_whatsapp_message','Hello Shadownic Soft, I would like to know more about your software solutions.'));
$messenger = trim(\App\Support\SiteContent::setting('chat_messenger',''));
@endphp
@if($chatEnabled && ($wa || $messenger))
<div class="chat-widget">
<div class="chat-label">{{ \App\Support\SiteContent::setting('chat_label','Chat with our team') }}</div>
@if($messenger)<a class="chat-btn messenger" href="https://m.me/{{ ltrim(preg_replace('/^https?:\/\/m\.me\//','',$messenger),'/') }}" target="_blank" rel="noopener" aria-label="Chat on Messenger"><span>⌁</span></a>@endif
@if($wa)<a class="chat-btn whatsapp" href="https://wa.me/{{ $wa }}?text={{ $waMessage }}" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><span>◔</span></a>@endif
</div>
@endif
<script>
document.addEventListener('click',function(e){if(e.target.closest('.mobile-nav a'))document.body.classList.remove('menu-open');});
</script>
</body></html>
