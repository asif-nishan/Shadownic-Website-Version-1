@extends('layouts.admin')
@section('title',$module['label'])
@section('heading',$module['label'])
@section('content')
<div class="admin-page-intro">
    <div>
        <p>{{ $module['description'] }}</p>
        <span class="admin-save-hint">Changes are saved immediately to the website content database.</span>
    </div>
    @if($page === 'chat')
        <span class="live-status"><i></i> Global Widget</span>
    @endif
</div>

<form method="POST" action="{{ route('admin.pages.save',$page) }}" enctype="multipart/form-data" class="admin-form">
    @csrf
    @foreach($module['groups'] as $group=>$fields)
        <section class="admin-panel page-module">
            <div class="module-heading">
                <div><span class="module-number">{{ sprintf('%02d',$loop->iteration) }}</span><h2>{{ $group }}</h2></div>
                @if($page === 'chat' && $loop->first)<span class="module-badge">Shown site-wide</span>@endif
            </div>
            <div class="form-grid">
                @foreach($fields as $key=>$field)
                    <label class="{{ in_array($field['type'],['textarea']) ? 'full' : '' }}">
                        <span>{{ $field['label'] }}</span>
                        @if($field['type'] === 'textarea')
                            <textarea name="{{ $key }}" rows="{{ str_contains($key,'policy') || str_contains($key,'terms') || str_contains($key,'story') ? 12 : 5 }}">{{ old($key,$values[$key]) }}</textarea>
                        @elseif($field['type'] === 'file')
                            <input type="file" name="{{ $key }}" accept="image/png,image/jpeg,image/webp,image/svg+xml,image/x-icon">
                            @if(!empty($values[$key]))<img class="admin-thumb {{ $key === 'favicon' ? 'small' : '' }}" src="{{ asset($values[$key]) }}" alt="{{ $field['label'] }}">@endif
                            <small class="field-help">Upload a clean, transparent brand asset. Recommended: PNG/WebP/SVG.</small>
                        @elseif($field['type'] === 'checkbox')
                            <span class="toggle-row"><input type="checkbox" name="{{ $key }}" value="1" @checked(old($key,$values[$key]))><b>Enable</b></span>
                        @else
                            <input type="{{ $field['type'] }}" name="{{ $key }}" value="{{ old($key,$values[$key]) }}">
                        @endif
                    </label>
                @endforeach
            </div>
        </section>
    @endforeach
    <div class="admin-form-actions">
        <button class="btn btn-primary" type="submit">Save {{ $module['label'] }}</button>
        <a class="btn btn-outline" href="{{ route('home') }}" target="_blank">Preview Website ↗</a>
    </div>
</form>
@endsection
