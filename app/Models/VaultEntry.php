<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VaultEntry extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'url',
        'username',
        'password',
        'notes',
        'category',
        'is_shared',
        'is_favorite',
        'reminder_days',
        'password_changed_at',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'encrypted',
            'notes' => 'encrypted',
            'is_shared' => 'boolean',
            'is_favorite' => 'boolean',
            'reminder_days' => 'integer',
            'password_changed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function daysSincePasswordChange(): int
    {
        $ref = $this->password_changed_at ?? $this->updated_at ?? $this->created_at;
        if (!$ref) {
            return 0;
        }
        return (int) max(0, $ref->diffInDays(now()));
    }

    public function isRotationDue(): bool
    {
        if (!$this->reminder_days || $this->reminder_days <= 0) {
            return false;
        }
        return $this->daysSincePasswordChange() >= $this->reminder_days;
    }

    public function normalizedUrl(): ?string
    {
        $raw = trim((string) ($this->url ?? ''));
        if ($raw === '') {
            return null;
        }
        if (!preg_match('#^https?://#i', $raw)) {
            return 'https://' . $raw;
        }
        return $raw;
    }

    public static function categories(): array
    {
        return [
            'einkaufen' => ['label' => 'Einkaufen', 'icon' => '🛒'],
            'bank' => ['label' => 'Bank & Post', 'icon' => '🏦'],
            'email' => ['label' => 'E-Mail', 'icon' => '📧'],
            'gesundheit' => ['label' => 'Gesundheit', 'icon' => '🏥'],
            'zuhause' => ['label' => 'Zuhause & Medien', 'icon' => '🏠'],
            'sonstiges' => ['label' => 'Sonstiges', 'icon' => '📁'],
        ];
    }
}
