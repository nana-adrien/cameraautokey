@php $current = request()->routeIs('admin.settings.edit') ? (request()->route('section') ?? 'shop') : null; @endphp
<a href="{{ route('admin.settings.edit', 'shop') }}" @class(['active' => $current === 'shop'])><i class="fas fa-key" aria-hidden="true"></i> {{ __('admin.settings.sections.shop') }}</a>
<a href="{{ route('admin.settings.edit', 'garage') }}" @class(['active' => $current === 'garage'])><i class="fas fa-wrench" aria-hidden="true"></i> {{ __('admin.settings.sections.garage') }}</a>
<a href="{{ route('admin.settings.edit', 'home') }}" @class(['active' => $current === 'home'])><i class="fas fa-home" aria-hidden="true"></i> {{ __('admin.settings.sections.home') }}</a>
<a href="{{ route('admin.settings.mailboxes.edit') }}" @class(['active' => request()->routeIs('admin.settings.mailboxes.*')])><i class="fas fa-inbox" aria-hidden="true"></i> {{ __('admin.mailboxes.title') }}</a>
<a href="{{ route('admin.settings.telegram.edit') }}" @class(['active' => request()->routeIs('admin.settings.telegram.*')])><i class="fab fa-telegram-plane" aria-hidden="true"></i> {{ __('admin.telegram.title') }}</a>
