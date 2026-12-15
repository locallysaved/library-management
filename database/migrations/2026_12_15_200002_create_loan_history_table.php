<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // One row per COMPLETED loan, written when a book is returned.
        // Points at the copy (books.id), not a branch, so history survives branch moves.
        Schema::create('loan_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained('books')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('issued_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->foreignId('issued_branch_id')->constrained('branches')->restrictOnDelete();
            $table->timestamp('issued_at')->nullable(); // null for loans that predate this table
            $table->date('due_date');
            $table->timestamp('returned_at')->useCurrent();
            $table->foreignId('returned_branch_id')->constrained('branches')->restrictOnDelete();
            $table->foreignId('received_by')->constrained('users')->restrictOnDelete();

            $table->index(['user_id', 'returned_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_history');
    }
};
