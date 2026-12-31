<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'user_name',
    'user_email',
    'user_role',
    'action',
    'module',
    'description',
    'method',
    'path',
    'ip_address',
    'user_agent',
    'created_at',
])]
class AdminActivityLog extends Model
{
    public const ?string UPDATED_AT = null;

    /**
     * @var array<string, string>
     */
    public const array ACTION_LABELS = [
        'login' => 'Masuk',
        'login_failed' => 'Gagal Masuk',
        'logout' => 'Keluar',
        'create' => 'Tambah',
        'update' => 'Ubah',
        'delete' => 'Hapus',
        'status' => 'Status',
        'sort' => 'Urutan',
        'upload' => 'Unggah',
        'import' => 'Impor',
        'purge' => 'Bersihkan',
        'other' => 'Aksi Lain',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function actionLabel(): string
    {
        return self::ACTION_LABELS[$this->action] ?? ucfirst($this->action);
    }

    public function actionBadgeTone(): string
    {
        return match ($this->action) {
            'create', 'upload', 'import' => 'success',
            'update', 'status', 'sort' => 'primary',
            'delete', 'purge', 'login_failed' => 'danger',
            'login' => 'info',
            'logout' => 'secondary',
            default => 'neutral',
        };
    }

    public function roleLabel(): string
    {
        return match ($this->user_role) {
            User::ROLE_SUPERADMIN => 'Superadmin',
            User::ROLE_ADMIN => 'Admin PIC',
            User::ROLE_VCARD_ADMIN => 'Admin vCard',
            default => 'Tamu / Nonaktif',
        };
    }

    public function roleBadgeTone(): string
    {
        return match ($this->user_role) {
            User::ROLE_SUPERADMIN => 'primary',
            User::ROLE_ADMIN => 'success',
            User::ROLE_VCARD_ADMIN => 'info',
            default => 'secondary',
        };
    }
}
