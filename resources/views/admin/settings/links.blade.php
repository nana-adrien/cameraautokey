@php $current = request()->routeIs('admin.settings.edit') ? (request()->route('section') ?? 'shop') : null; @endphp
<a href="{{ route('admin.settings.edit', 'shop') }}" @class(['active' => $current === 'shop'])>🔑 {{ __('admin.settings.sections.shop') }}</a>
<a href="{{ route('admin.settings.edit', 'garage') }}" @class(['active' => $current === 'garage'])>🔧 {{ __('admin.settings.sections.garage') }}</a>
<a href="{{ route('admin.settings.edit', 'home') }}" @class(['active' => $current === 'home'])>🏠 {{ __('admin.settings.sections.home') }}</a>
<a href="{{ route('admin.settings.mailboxes.edit') }}" @class(['active' => request()->routeIs('admin.settings.mailboxes.*')])>📥 {{ __('admin.mailboxes.title') }}</a>
<a href="{{ route('admin.settings.telegram.edit') }}" @class(['active' => request()->routeIs('admin.settings.telegram.*')])>✈️ {{ __('admin.telegram.title') }}</a>
