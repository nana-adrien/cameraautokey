@extends('layouts.admin')
@section('title', __('admin.orders.title'))

@section('content')
<div class="page-head"><h1>{{ __('admin.orders.title') }}</h1></div>
<form class="filters" method="GET">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('admin.orders.search_ph') }}">
    <select name="status" onchange="this.form.submit()">
        <option value="">{{ __('admin.orders.all_statuses') }}</option>
        @foreach (__('common.orders.statuses') as $key => $label)
            <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
        @endforeach
    </select>
    <input type="date" name="from" value="{{ request('from') }}" aria-label="Du" title="Du">
    <input type="date" name="to" value="{{ request('to') }}" aria-label="Au" title="Au">
    <button class="btn btn-dark">{{ __('admin.orders.filter') }}</button>
    @if (request()->hasAny(['q', 'status', 'from', 'to']))<a href="{{ route('admin.orders.index') }}" class="btn btn-light">{{ __('admin.orders.reset') }}</a>@endif
</form>
<div class="table-wrap">@include('admin.orders._table')</div>
{{ $orders->links() }}
@endsection
