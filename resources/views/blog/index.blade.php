@extends('layouts.app')
@section('title','Insights')
@section('meta_description',\App\Support\SiteContent::setting('blog_intro',$site['meta_description']))
@section('content')
<div class="breadcrumb"><div class="wrap"><a href="{{ route('home') }}">Home</a> / Insights</div></div>
<section class="page-hero"><div class="wrap page-hero-inner"><span class="eyebrow">{{ \App\Support\SiteContent::setting('blog_eyebrow','Insights') }}</span><h1>{{ \App\Support\SiteContent::setting('blog_title','Practical insights for digital operations') }}</h1><p class="lede">{{ \App\Support\SiteContent::setting('blog_intro') }}</p></div></section>
<section style="padding-top:20px;"><div class="wrap"><div class="grid-3">@foreach($posts as $slug=>$post)<article class="card blog-card"><div class="article-number">{{ sprintf('%02d',$loop->iteration) }}</div><div class="project-label">INSIGHT</div><h3>{{ $post['title'] }}</h3><p>{{ $post['excerpt'] }}</p><a href="{{ route('blog.show',$slug) }}" class="card-link">Read article →</a></article>@endforeach</div></div></section>
@endsection
