<?php

namespace App\Models;

use App\Notifications\AccountLinkNotification;
use App\Support\AdminPanel;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** Accès complet, y compris les paramètres et les utilisateurs. */
    public const ROLE_ADMIN = 'admin';

    /** Accès au quotidien (demandes, messages, contenus), sans la configuration. */
    public const ROLE_EDITOR = 'editor';

    public const ROLES = [self::ROLE_ADMIN, self::ROLE_EDITOR];

    /** Durée de validité des liens envoyés par e-mail, en heures. */
    public const LINK_HOURS = 48;

    protected $attributes = ['role' => self::ROLE_EDITOR, 'is_active' => true];

    protected $fillable = ['name', 'email', 'password', 'is_admin', 'role', 'is_active'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function canAccessAdmin(): bool
    {
        return $this->is_admin && $this->is_active && $this->hasVerifiedEmail();
    }

    public function isAdministrator(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /** @return 'disabled'|'invited'|'active' */
    public function status(): string
    {
        return match (true) {
            ! $this->is_active => 'disabled',
            ! $this->hasVerifiedEmail() => 'invited',
            default => 'active',
        };
    }

    /**
     * Lien de vérification d'un nouveau compte : la personne confirme son
     * adresse en choisissant elle-même son mot de passe.
     */
    public function sendInvitation(): void
    {
        $this->notify(new AccountLinkNotification('invitation', $this->signedLink('admin.invitation.show', $this->email), self::LINK_HOURS));
    }

    /** Lien envoyé à la nouvelle adresse ; l'ancienne reste valable jusqu'à la confirmation. */
    public function sendEmailChangeLink(): void
    {
        Notification::route('mail', $this->pending_email)
            ->notify(new AccountLinkNotification('email_change', $this->signedLink('admin.email.confirm', $this->pending_email), self::LINK_HOURS));
    }

    /**
     * En production, le lien part toujours vers l'adresse configurée : ce formulaire est public
     * et l'en-tête Host de la requête ne doit pas pouvoir détourner le jeton.
     */
    public function sendPasswordResetNotification(#[\SensitiveParameter] $token): void
    {
        $parameters = ['token' => $token, 'email' => $this->email];
        $url = app()->isProduction()
            ? AdminPanel::baseUrl().route('admin.password.reset', $parameters, false)
            : route('admin.password.reset', $parameters);

        $this->notify(new AccountLinkNotification('password_reset', $url, 1));
    }

    /** L'empreinte de l'adresse rend le lien inutilisable si l'adresse change entre-temps. */
    public static function emailHash(string $email): string
    {
        return hash('sha256', $email);
    }

    private function signedLink(string $route, string $email): string
    {
        return URL::temporarySignedRoute($route, now()->addHours(self::LINK_HOURS), ['user' => $this, 'hash' => self::emailHash($email)]);
    }
}
