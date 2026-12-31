<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const string ROLE_SUPERADMIN = 'superadmin';

    public const string ROLE_ADMIN = 'admin';

    public const string ROLE_VCARD_ADMIN = 'vcard_admin';

    public const string ROLE_NONE = 'none';

    /**
     * @var list<string>
     */
    public const array ROLES = [
        self::ROLE_SUPERADMIN,
        self::ROLE_ADMIN,
        self::ROLE_VCARD_ADMIN,
        self::ROLE_NONE,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'is_admin' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function resolvedRole(): string
    {
        $rawRole = is_string($this->role) ? trim($this->role) : '';

        if (in_array($rawRole, [self::ROLE_SUPERADMIN, self::ROLE_ADMIN, self::ROLE_VCARD_ADMIN], true)) {
            return $rawRole;
        }

        if ((bool) $this->is_admin) {
            return self::ROLE_ADMIN;
        }

        return self::ROLE_NONE;
    }

    public function isSuperAdmin(): bool
    {
        return $this->resolvedRole() === self::ROLE_SUPERADMIN;
    }

    public function isAdminPic(): bool
    {
        return $this->resolvedRole() === self::ROLE_ADMIN;
    }

    /**
     * True for roles with full CMS & catalog management access (Superadmin and Admin PIC).
     */
    public function isFullAdmin(): bool
    {
        return in_array($this->resolvedRole(), [self::ROLE_SUPERADMIN, self::ROLE_ADMIN], true);
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeSuperAdmins(Builder $query): Builder
    {
        return $query->where('role', self::ROLE_SUPERADMIN);
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeFullAdmins(Builder $query): Builder
    {
        return $query->where(static function (Builder $q): void {
            $q->whereIn('role', [self::ROLE_SUPERADMIN, self::ROLE_ADMIN])
                ->orWhere(static function (Builder $legacy): void {
                    $legacy->where('is_admin', true)
                        ->where('role', '!=', self::ROLE_VCARD_ADMIN);
                });
        });
    }

    public function isVcardAdmin(): bool
    {
        return $this->resolvedRole() === self::ROLE_VCARD_ADMIN;
    }

    public function canAccessAdminPanel(): bool
    {
        return $this->isFullAdmin() || $this->isVcardAdmin();
    }

    public function canManageVcards(): bool
    {
        return $this->canAccessAdminPanel();
    }

    public function defaultAdminRoute(): string
    {
        return $this->isVcardAdmin() ? 'admin.vcards.index' : 'admin.dashboard';
    }

    public function assignRole(string $role): void
    {
        $normalized = in_array($role, self::ROLES, true) ? $role : self::ROLE_NONE;
        $this->role = $normalized;
        $this->is_admin = in_array($normalized, [self::ROLE_SUPERADMIN, self::ROLE_ADMIN], true);
    }

    public function roleLabel(): string
    {
        return match ($this->resolvedRole()) {
            self::ROLE_SUPERADMIN => 'Superadmin',
            self::ROLE_ADMIN => 'Admin PIC',
            self::ROLE_VCARD_ADMIN => 'Admin vCard',
            default => 'Nonaktif',
        };
    }

    public function roleBadgeTone(): string
    {
        return match ($this->resolvedRole()) {
            self::ROLE_SUPERADMIN => 'primary',
            self::ROLE_ADMIN => 'success',
            self::ROLE_VCARD_ADMIN => 'info',
            default => 'secondary',
        };
    }
}
