<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoanHistory extends Model
{
    protected $table = 'loan_history';

    public $timestamps = false;

    protected $fillable = [
        'book_id', 'user_id', 'issued_by', 'issued_branch_id', 'issued_at',
        'due_date', 'returned_at', 'returned_branch_id', 'received_by',
    ];

    protected function casts(): array
    {
        return [
            'issued_at' => 'datetime',
            'due_date' => 'date',
            'returned_at' => 'datetime',
        ];
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function issuedBranch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'issued_branch_id');
    }

    public function returnedBranch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'returned_branch_id');
    }
}
