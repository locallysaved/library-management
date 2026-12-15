<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * One row = one physical copy. Several rows with the same name/author = several copies.
 * Current loan state: user_id + due_date (your CHECK keeps them both null or both set).
 */
class Book extends Model
{
    public const DEFAULT_LOAN_DAYS = 14;
    public const MAX_LOANS_PER_READER = 10;

    public $timestamps = false;

    protected $fillable = ['book_name', 'book_author', 'branch_id'];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'issued_at' => 'datetime',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function borrower(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function history(): HasMany
    {
        return $this->hasMany(LoanHistory::class);
    }

    public function isOnLoan(): bool
    {
        return $this->user_id !== null;
    }

    public function isOverdue(): bool
    {
        return $this->user_id !== null && $this->due_date !== null && $this->due_date->lt(today());
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }
        $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term).'%';

        return $query->where(function (Builder $q) use ($like) {
            $q->where('books.book_name', 'ilike', $like)
                ->orWhere('books.book_author', 'ilike', $like);
        });
    }
}
