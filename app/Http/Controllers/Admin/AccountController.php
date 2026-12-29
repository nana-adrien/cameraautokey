<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

/** Liens reçus par e-mail (invitation, nouvelle adresse, mot de passe oublié) et compte personnel. */
class AccountController extends Controller
{
    public function showInvitation(Request $request, User $user): View|RedirectResponse
    {
        if (! $this->invitationIsUsable($request, $user)) {
            return redirect()->route('admin.login')->with('error', __('admin.account.link_used'));
        }

        return view('admin.auth.password', [
            'action' => $request->fullUrl(),
            'heading' => __('admin.account.welcome', ['name' => $user->name]),
            'intro' => __('admin.account.choose_password', ['email' => $user->email]),
            'email' => $user->email,
        ]);
    }

    public function acceptInvitation(Request $request, User $user): RedirectResponse
    {
        if (! $this->invitationIsUsable($request, $user)) {
            return redirect()->route('admin.login')->with('error', __('admin.account.link_used'));
        }

        $validated = $request->validate(['password' => $this->passwordRules()]);

        $user->forceFill([
            'password' => $validated['password'],
            'email_verified_at' => now(),
            'last_login_at' => now(),
        ])->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')->with('success', __('admin.account.activated'));
    }

    public function confirmEmail(Request $request, User $user): RedirectResponse
    {
        $email = $user->pending_email;

        if ($email === null || ! $user->is_active
            || ! hash_equals(User::emailHash($email), (string) $request->query('hash'))
            || User::where('email', $email)->exists()) {
            return redirect()->route('admin.login')->with('error', __('admin.account.link_used'));
        }

        $user->forceFill(['email' => $email, 'pending_email' => null, 'email_verified_at' => now()])->save();

        return redirect()->route('admin.login')->with('success', __('admin.account.email_confirmed', ['email' => $email]));
    }

    public function showForgotPassword(): View
    {
        return view('admin.auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $validated = $request->validate(['email' => ['required', 'email']]);

        try {
            Password::sendResetLink($this->activeAccount($validated['email']));
        } catch (\Throwable $e) {
            report($e);
        }

        // Même réponse dans tous les cas : on ne révèle pas quelles adresses ont un compte.
        return back()->with('success', __('admin.account.reset_sent'));
    }

    public function showResetPassword(Request $request, string $token): View
    {
        return view('admin.auth.password', [
            'action' => route('admin.password.update'),
            'heading' => __('admin.account.reset_title'),
            'intro' => __('admin.account.choose_password', ['email' => $request->string('email')]),
            'email' => (string) $request->string('email'),
            'token' => $token,
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => $this->passwordRules(),
        ]);

        $status = Password::reset(
            $this->activeAccount($validated['email']) + ['token' => $validated['token'], 'password' => $validated['password']],
            fn (User $user) => $user->forceFill(['password' => $validated['password'], 'remember_token' => Str::random(60)])->save(),
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('admin.login')->with('success', __('admin.account.password_changed'))
            : redirect()->route('admin.password.request')->with('error', __('admin.account.link_used'));
    }

    public function edit(): View
    {
        return view('admin.account');
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', ...array_slice($this->passwordRules(), 1)],
        ]);

        $user = $request->user();
        $user->name = $validated['name'];

        if (filled($validated['password'] ?? null)) {
            $user->forceFill(['password' => $validated['password'], 'remember_token' => Str::random(60)]);
        }

        $user->save();

        return back()->with('success', __('admin.account.saved'));
    }

    private function invitationIsUsable(Request $request, User $user): bool
    {
        return $user->status() === 'invited'
            && hash_equals(User::emailHash($user->email), (string) $request->query('hash'));
    }

    /** @return array<int|string, mixed> critères de recherche d'un compte autorisé à se connecter */
    private function activeAccount(string $email): array
    {
        return [
            'email' => $email,
            'is_admin' => true,
            'is_active' => true,
            'verified' => fn ($query) => $query->whereNotNull('email_verified_at'),
        ];
    }

    /** @return array<int, mixed> */
    private function passwordRules(): array
    {
        return ['required', 'string', 'confirmed', 'max:72', PasswordRule::min(8)->letters()->numbers()];
    }
}
