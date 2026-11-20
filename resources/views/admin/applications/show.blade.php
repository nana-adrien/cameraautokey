@extends('layouts.admin')
@section('title', __('admin.applications.title_of', ['name' => $application->name]))

@section('content')
<div class="page-head">
    <div><a href="{{ route('admin.applications.index') }}" class="muted">{{ __('admin.applications.back') }}</a><h1 style="margin-top:6px">{{ $application->name }}</h1></div>
    <div class="actions">
        <a href="{{ route('admin.applications.cv', $application) }}" class="btn btn-dark">{{ __('admin.applications.download_cv') }}</a>
        <a href="mailto:{{ $application->email }}" class="btn btn-light">{{ __('admin.messages.reply') }}</a>
        <form method="POST" action="{{ route('admin.applications.destroy', $application) }}" onsubmit="return confirm(__('admin.applications.delete_confirm'))">@csrf @method('DELETE')<button class="btn btn-danger">{{ __('admin.crud.delete') }}</button></form>
    </div>
</div>
<div class="card">
    <dl class="dl" style="margin-bottom:18px">
        <dt>{{ __('admin.applications.offer') }}</dt><dd>{{ $application->jobOffer->tr('title') }} — {{ $application->jobOffer->companyLabel() }}</dd>
        <dt>{{ __('admin.orders.phone') }}</dt><dd>{{ $application->phone }}</dd>
        <dt>{{ __('admin.orders.email') }}</dt><dd>{{ $application->email }}</dd>
        <dt>CV</dt><dd>{{ $application->cv_original_name }}</dd>
        <dt>{{ __('admin.applications.received') }}</dt><dd>{{ $application->created_at->format(__('admin.layout.datetime_format')) }}</dd>
    </dl>
    @if ($application->message)
        <div style="white-space:pre-line;background:var(--bg);padding:16px;border-radius:10px;margin-bottom:18px">{{ $application->message }}</div>
    @endif
    <form method="POST" action="{{ route('admin.applications.update', $application) }}" class="form" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap">
        @csrf @method('PUT')
        <div class="field" style="margin:0;min-width:220px">
            <label for="status">{{ __('admin.applications.status_label') }}</label>
            <select id="status" name="status">
                @foreach (__('common.orders.application_statuses') as $key => $label)
                    <option value="{{ $key }}" @selected($application->status === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-primary">{{ __('admin.crud.save') }}</button>
    </form>
</div>
@endsection
