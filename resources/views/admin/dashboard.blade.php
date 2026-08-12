@extends('layouts.admin')
@section('title','Dashboard') @section('heading','Dashboard')
@section('content')
<div class="dashboard-welcome">
    <div><span class="eyebrow">Content management</span><h2>Everything in one place.</h2><p>Update individual pages, publish service and portfolio content, write insights, and control your site-wide contact tools without touching Blade templates.</p></div>
    <a class="btn btn-primary" href="{{ route('admin.pages','home') }}">Edit Homepage</a>
</div>
<div class="admin-section-title"><span>Page modules</span><small>Dedicated controls for every major page</small></div>
<div class="admin-cards page-cards">
@foreach(['home'=>'Homepage','about'=>'About Us','services'=>'Services Page','solutions'=>'Solutions Page','portfolio'=>'Portfolio Page','blog'=>'Insights Page','career'=>'Career Page','contact'=>'Contact Page','legal'=>'Legal Pages'] as $key=>$label)
<a class="admin-card page-card" href="{{ route('admin.pages',$key) }}"><span class="card-icon">{{ $key==='home'?'⌂':($key==='legal'?'§':'✦') }}</span><strong>{{ $label }}</strong><small>Edit page sections →</small></a>
@endforeach
</div>
<div class="admin-section-title"><span>Content collections</span><small>Create and publish reusable items</small></div>
<div class="admin-cards">
@foreach($counts as $type=>$count)
<a class="admin-card" href="{{ route('admin.contents.index',$type) }}"><span>{{ ucfirst($type) }}</span><b>{{ $count }}</b><small>Manage content →</small></a>
@endforeach
</div>
<div class="dashboard-grid">
<section class="admin-panel"><div class="module-heading"><div><span class="module-number">01</span><h2>Site-wide controls</h2></div></div><div class="quick-links"><a href="{{ route('admin.pages','global') }}"><b>Global Settings</b><span>Branding, contact, social links and SEO</span></a><a href="{{ route('admin.pages','chat') }}"><b>Live Chat</b><span>WhatsApp and Messenger floating buttons</span></a></div></section>
<section class="admin-panel"><div class="module-heading"><div><span class="module-number">02</span><h2>Publishing checklist</h2></div></div><ul class="check-list"><li>Keep each service and solution page specific and useful.</li><li>Publish original, detailed articles instead of thin placeholders.</li><li>Use clear calls-to-action and accurate company contact information.</li><li>Review mobile layout and links before publishing major changes.</li></ul></section>
</div>
@endsection
