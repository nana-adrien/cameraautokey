@extends('layouts.admin')
@section('title', $featureLabel)

@section('content')
<div class="page-head"><h1>{{ $featureLabel }}</h1></div>
<div class="card" style="text-align:center;padding:48px 20px">
    <div style="font-size:42px;color:var(--amber)"><i class="fas fa-lock" aria-hidden="true"></i></div>
    <h2 style="margin:12px 0 6px">{{ __('admin.locked.title') }}</h2>
    <p class="muted">{{ __('admin.locked.text') }}</p>
</div>
@endsection
