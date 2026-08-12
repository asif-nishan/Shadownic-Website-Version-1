@extends('layouts.admin')
@section('title',($item->exists?'Edit ':'Add ').$label)
@section('heading',($item->exists?'Edit ':'Add ').$label)
@section('content')
<div class="admin-page-intro">
    <div><p><strong>{{ $label }} content module</strong> — update the public-facing content without editing Blade templates.</p><span class="admin-save-hint">Changes are published only when the Published option is enabled.</span></div>
    @if($item->exists)<span class="live-status"><i></i>{{ $item->is_published ? 'Published' : 'Draft' }}</span>@endif
</div>

<form method="POST" action="{{ $item->exists ? route('admin.contents.update',[$type,$item]) : route('admin.contents.store',$type) }}" enctype="multipart/form-data" class="admin-form">
@csrf @if($item->exists) @method('PUT') @endif

<div class="admin-panel page-module">
    <div class="module-heading"><div><span class="module-number">01</span><h2>Identity & positioning</h2></div><span class="module-badge">{{ ucfirst($type) }}</span></div>
    <div class="field-grid">
        <div class="field-card"><label><span class="field-label">Title</span><input name="title" value="{{ old('title',$item->title) }}" required></label></div>
        <div class="field-card"><label><span class="field-label">URL Slug</span><input name="slug" value="{{ old('slug',$item->slug) }}" placeholder="leave blank to generate automatically"></label></div>
        <div class="field-card field-full"><label><span class="field-label">Short Description / Tagline</span><input name="excerpt" value="{{ old('excerpt',$item->excerpt) }}" maxlength="1000" placeholder="Clear value proposition shown on cards and page headers"></label></div>
        <div class="field-card field-full"><label><span class="field-label">Full Introduction</span><textarea name="body" rows="7" placeholder="Explain what the service/solution does, who it is for and the business problem it solves.">{{ old('body',$item->body) }}</textarea></label></div>
        <div class="field-card field-full"><label><span class="field-label">Featured Image</span><input type="file" name="image" accept="image/*">@if($item->image)<img class="admin-thumb" src="{{ asset($item->image) }}" alt="Current image">@endif</label></div>
    </div>
</div>

<div class="admin-panel page-module">
    <div class="module-heading"><div><span class="module-number">02</span><h2>Structured service information</h2></div><span class="module-badge">One field per line</span></div>
    <p class="admin-help">Use <code>field|value</code>. For lists, separate items with commas. Recommended service fields: <code>overview</code>, <code>features</code>, <code>benefits</code>, <code>modules</code>, <code>integrations</code>, <code>suitable_for</code>, <code>process</code>. Example: <code>features|POS Billing, Inventory, Barcode Management</code>.</p>
    <textarea name="data" rows="18" class="structured-editor" placeholder="overview|Detailed business-focused overview...
features|Feature one, Feature two, Feature three
benefits|Business benefit one, Business benefit two
modules|Module one, Module two
integrations|API, Hardware, Payment Gateway
suitable_for|Retail Stores, Corporate Offices
process|Discovery, Design, Development, Testing, Deployment">{{ old('data', collect($data)->map(function ($v, $k) {
        return $k . '|' . (is_array($v) ? implode(', ', $v) : $v);
    })->implode("\n")) }}</textarea>
</div>

<div class="admin-panel page-module">
    <div class="module-heading"><div><span class="module-number">03</span><h2>Publishing controls</h2></div></div>
    <div class="field-grid">
        <div class="field-card"><label><span class="field-label">Display Order</span><input type="number" name="sort_order" value="{{ old('sort_order',$item->sort_order??0) }}" min="0"></label></div>
        <div class="field-card"><label class="toggle-row"><input type="checkbox" name="is_published" value="1" @checked(old('is_published',$item->exists?$item->is_published:true))><span>Publish this content on the website</span></label></div>
    </div>
</div>

<div class="admin-form-actions">
    <button class="btn btn-primary">Save {{ $label }} →</button>
    <a class="btn btn-outline" href="{{ route('admin.contents.index',$type) }}">Cancel</a>
    @if($item->exists)<a class="btn btn-outline" href="{{ $type==='service' ? route('services.show',$item->slug) : ($type==='solution' ? route('solutions.show',$item->slug) : route('home')) }}" target="_blank">Preview ↗</a>@endif
</div>
</form>
@endsection
