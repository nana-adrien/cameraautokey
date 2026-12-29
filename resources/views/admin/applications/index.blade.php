@extends('layouts.admin')
@section('title', __('admin.layout.applications'))

@section('content')
<div class="page-head">
    <h1>{{ __('admin.applications.heading') }}</h1>
    <a href="{{ route('admin.job-offers.index') }}" class="btn btn-dark">{{ __('admin.applications.manage_offers') }}</a>
</div>
<form method="GET" class="card form" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;margin-bottom:18px">
    <div class="field" style="flex:1;min-width:220px;margin:0">
        <label for="offre">{{ __('admin.applications.offer') }}</label>
        <select id="offre" name="offre">
            <option value="">{{ __('admin.applications.all_offers') }}</option>
            @foreach ($offers as $offer)
                <option value="{{ $offer->id }}" @selected((string) request('offre') === (string) $offer->id)>{{ $offer->tr('title') }} — {{ $offer->companyLabel() }}</option>
            @endforeach
        </select>
    </div>
    <div class="field" style="min-width:180px;margin:0">
        <label for="status">{{ __('admin.orders.status') }}</label>
        <select id="status" name="status">
            <option value="">{{ __('admin.crud.all') }}</option>
            @foreach (__('common.orders.application_statuses') as $key => $label)
                <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <button class="btn btn-primary">{{ __('admin.orders.filter') }}</button>
</form>
<div class="table-wrap">
    <table>
        <thead><tr><th>{{ __('admin.applications.candidate') }}</th><th>{{ __('admin.applications.offer') }}</th><th>{{ __('admin.orders.status') }}</th><th>{{ __('admin.orders.date') }}</th><th></th></tr></thead>
        <tbody>
        @forelse ($applications as $a)
            <tr @class(['unread' => ! $a->read_at])>
                <td>{{ $a->name }}<div class="muted" style="font-size:.8rem">{{ $a->phone }} · {{ $a->email }}</div></td>
                <td>{{ $a->jobOffer->tr('title') }}<div class="muted" style="font-size:.8rem">{{ $a->jobOffer->companyLabel() }}</div></td>
                <td>{{ $a->statusLabel() }}</td>
                <td class="muted">{{ $a->created_at->format('d/m/Y H:i') }}</td>
                <td class="actions"><a href="{{ route('admin.applications.show', $a) }}" class="btn btn-light btn-sm">{{ __('admin.orders.open') }}</a><a href="{{ route('admin.applications.cv', $a) }}" class="btn btn-light btn-sm">CV</a></td>
            </tr>
        @empty
            <x-empty-row cols="5" icon="user-tie" :title="__('admin.empty.applications')" :text="__('admin.empty.applications_text')" />
        @endforelse
        </tbody>
    </table>
</div>
{{ $applications->links() }}
@endsection
