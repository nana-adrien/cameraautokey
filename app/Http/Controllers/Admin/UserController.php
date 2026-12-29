<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Comptes de l'administration. Un administrateur ne peut ni supprimer, ni désactiver,
 * ni rétrograder son propre compte : il reste donc toujours au moins un administrateur.
 */
class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::where('is_admin', true)->orderBy('name')->paginate(20),
            'mailIsSimulated' => in_array(config('mail.default'), ['log', 'array'], true),
        ]);
    }

    public function create(): View
    {
        return view('admin.users.form', ['user' => new User]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = User::create($this->validated($request) + [
            // Mot de passe provisoire inconnu de tous : la personne choisit le sien via le lien reçu.
            'password' => Str::random(64),
            'is_admin' => true,
        ]);

        return $this->sendLink(fn () => $user->sendInvitation(), __('admin.users.invited', ['email' => $user->email]));
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', ['user' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validated($request, $user);

        if ($user->is($request->user())) {
            unset($data['role'], $data['is_active']);
        }

        $newEmail = $data['email'] !== $user->email ? $data['email'] : null;
        unset($data['email']);

        if (! $user->hasVerifiedEmail()) {
            $user->fill($data + ['email' => $newEmail ?? $user->email])->save();

            return $newEmail !== null && $user->is_active
                ? $this->sendLink(fn () => $user->sendInvitation(), __('admin.users.invited', ['email' => $user->email]))
                : $this->toIndex()->with('success', __('admin.users.updated'));
        }

        // L'adresse actuelle reste valable tant que la nouvelle n'est pas confirmée.
        $alreadySent = $newEmail === $user->pending_email;
        $user->fill($data)->forceFill(['pending_email' => $newEmail])->save();

        return $newEmail !== null && ! $alreadySent && $user->is_active
            ? $this->sendLink(fn () => $user->sendEmailChangeLink(), __('admin.users.email_change_sent', ['email' => $newEmail]))
            : $this->toIndex()->with('success', __('admin.users.updated'));
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return $this->toIndex()->with('error', __('admin.users.not_yourself'));
        }

        DB::table('password_reset_tokens')->where('email', $user->email)->delete();
        $user->delete();

        return $this->toIndex()->with('success', __('admin.users.deleted'));
    }

    /** Renvoie le lien en attente : invitation ou confirmation de la nouvelle adresse. */
    public function resend(User $user): RedirectResponse
    {
        if ($user->status() === 'invited') {
            return $this->sendLink(fn () => $user->sendInvitation(), __('admin.users.invited', ['email' => $user->email]));
        }

        if ($user->is_active && $user->pending_email !== null) {
            return $this->sendLink(fn () => $user->sendEmailChangeLink(), __('admin.users.email_change_sent', ['email' => $user->pending_email]));
        }

        return $this->toIndex()->with('error', __('admin.users.nothing_to_send'));
    }

    /** @return array{name: string, email: string, role?: string, is_active: bool} */
    private function validated(Request $request, ?User $user = null): array
    {
        if (is_string($request->input('email'))) {
            $request->merge(['email' => Str::lower(trim($request->input('email')))]);
        }

        $isSelf = $user !== null && $user->is($request->user());

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users')->ignore($user)],
            'role' => [Rule::requiredIf(! $isSelf), Rule::in(User::ROLES)],
        ]);

        return $data + ['is_active' => $user === null || $request->boolean('is_active')];
    }

    /** @param  callable(): void  $send */
    private function sendLink(callable $send, string $success): RedirectResponse
    {
        try {
            $send();
        } catch (\Throwable $e) {
            report($e);

            return $this->toIndex()->with('error', __('admin.users.mail_failed'));
        }

        return $this->toIndex()->with('success', $success);
    }

    private function toIndex(): RedirectResponse
    {
        return redirect()->route('admin.users.index');
    }
}
