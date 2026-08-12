<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title','Admin') | {{ $site['name'] }}</title>
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="admin-shell">
<aside class="admin-sidebar">
    <div class="admin-brand">
        @if($site['logo'])<img src="{{ asset($site['logo']) }}" alt="{{ $site['name'] }}">@else<span class="mark">S<span>.</span></span>@endif
        <div><strong>{{ $site['name'] }}</strong><small>CMS CONTROL CENTER · v5</small></div>
    </div>
    <div class="admin-nav-label">Overview</div>
    <nav>
        <a class="{{ request()->routeIs('admin.dashboard')?'current':'' }}" href="{{ route('admin.dashboard') }}"><span>⌂</span> Dashboard</a>
    </nav>
    <div class="admin-nav-label">Page Modules</div>
    <nav>
        @foreach(['home'=>'Homepage','about'=>'About Us','services'=>'Services Page','solutions'=>'Solutions Page','portfolio'=>'Portfolio Page','blog'=>'Insights Page','career'=>'Career Page','contact'=>'Contact Page','legal'=>'Legal Pages'] as $key=>$label)
            <a class="{{ request()->is('admin/pages/'.$key)?'current':'' }}" href="{{ route('admin.pages',$key) }}"><span>{{ $key==='home'?'⌂':($key==='legal'?'§':'•') }}</span>{{ $label }}</a>
        @endforeach
    </nav>
    <div class="admin-nav-label">Content Collections</div>
    <nav>
        <a class="{{ request()->is('admin/content/service*')?'current':'' }}" href="{{ route('admin.contents.index','service') }}"><span>◆</span> Services</a>
        <a class="{{ request()->is('admin/content/solution*')?'current':'' }}" href="{{ route('admin.contents.index','solution') }}"><span>◆</span> Solutions</a>
        <a class="{{ request()->is('admin/content/portfolio*')?'current':'' }}" href="{{ route('admin.contents.index','portfolio') }}"><span>◆</span> Portfolio</a>
        <a class="{{ request()->is('admin/content/blog*')?'current':'' }}" href="{{ route('admin.contents.index','blog') }}"><span>◆</span> Blog / Articles</a>
    </nav>
    <div class="admin-nav-label">Brand & Site</div>
    <nav>
        <a class="{{ request()->is('admin/pages/global')?'current':'' }}" href="{{ route('admin.pages','global') }}"><span>⚙</span> Global Settings</a>
        <a class="{{ request()->is('admin/pages/chat')?'current':'' }}" href="{{ route('admin.pages','chat') }}"><span>◉</span> Live Chat</a>
        <a href="{{ route('home') }}" target="_blank"><span>↗</span> View Website</a>
    </nav>
    <form method="POST" action="{{ route('admin.logout') }}" class="logout">@csrf<button><span>⇥</span> Log out</button></form>
</aside>
<main class="admin-main">
    <div class="admin-top">
        <div>
            <span class="eyebrow">Website Control Center</span>
            <h1>@yield('heading')</h1>
        </div>
        <a class="admin-preview" href="{{ route('home') }}" target="_blank">Open live site ↗</a>
    </div>
    @if(session('success'))<div class="alert success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert error">{{ $errors->first() }}</div>@endif
    @yield('content')
</main>
</body>
</html>
