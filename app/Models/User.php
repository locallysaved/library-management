<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // ids seeded in the roles migration
    public const ROLES = ['admin' => 1, 'librarian' => 2, 'user' => 3];

    public $timestamps = false; // users has account_created instead

    // role_id is deliberately NOT fillable: nobody can pick a role at registration
    protected $fillable = ['first_name', 'last_name', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'account_created' => 'date',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /** Breeze views use $user->name, so provide it. */
    public function getNameAttribute(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function hasRole(string ...$names): bool
    {
        foreach ($names as $name) {
            if ((self::ROLES[$name] ?? null) === (int) $this->role_id) {
                return true;
            }
        }

        return false;
    }

    public function isStaff(): bool
    {
        return $this->hasRole('admin', 'librarian');
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }
        $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term).'%';

        return $query->where(function (Builder $w) use ($like) {
            $w->whereRaw("(users.first_name || ' ' || users.last_name) ilike ?", [$like])
                ->orWhere('users.email', 'ilike', $like);
        });
    }
}
