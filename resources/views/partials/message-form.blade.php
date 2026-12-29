{{-- Formulaire générique : $type = contact | intervenant | professionnel --}}
@if (session('success'))
    <div class="flash-success">✓ {{ session('success') }}</div>
@endif
<form method="POST" action="{{ route('contact.send') }}" data-track-form="{{ $type }}">
    @csrf
    <input type="hidden" name="type" value="{{ $type }}">
    @if ($type === 'contact' && \App\Support\Garage::isCurrent(request()))<input type="hidden" name="company" value="{{ $settings['garage_name'] }}">@endif
    @if (in_array($type, ['intervenant', 'professionnel']) && \App\Support\Garage::isCurrent(request()))<input type="hidden" name="subject" value="{{ $settings['garage_name'] }}">@endif
    <div class="inp-row two">
        <div class="inp-wrap"><label class="inp-label" for="name">{{ __('pages.careers.name') }} <span class="req">*</span></label><input class="dkp-input" id="name" name="name" value="{{ old('name') }}" required autocomplete="name">@error('name')<span class="inp-err">{{ $message }}</span>@enderror</div>
        <div class="inp-wrap"><label class="inp-label" for="email">{{ __('pages.contact.email') }} <span class="req">*</span></label><input class="dkp-input" id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">@error('email')<span class="inp-err">{{ $message }}</span>@enderror</div>
        <div class="inp-wrap"><label class="inp-label" for="phone">{{ __('pages.contact.phone') }}</label><input class="dkp-input" id="phone" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel"></div>
        @if (in_array($type, ['contact', 'garage']))
            <div class="inp-wrap"><label class="inp-label" for="subject">{{ __('common.form.subject') }}</label><input class="dkp-input" id="subject" name="subject" value="{{ old('subject') }}"></div>
        @else
            <div class="inp-wrap"><label class="inp-label" for="company">{{ $type === 'intervenant' ? 'Société / statut' : 'Entreprise' }}</label><input class="dkp-input" id="company" name="company" value="{{ old('company') }}" autocomplete="organization"></div>
        @endif
        <div class="inp-wrap full"><label class="inp-label" for="message">{{ $messageLabel ?? 'Message' }} <span class="req">*</span></label><textarea class="dkp-textarea" id="message" name="message" rows="5" required>{{ old('message') }}</textarea>@error('message')<span class="inp-err">{{ $message }}</span>@enderror</div>
    </div>
    <button class="btn-cta">{{ $button ?? 'Envoyer' }}</button>
</form>
