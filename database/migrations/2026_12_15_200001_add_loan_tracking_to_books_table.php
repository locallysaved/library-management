<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // books.user_id + books.due_date stay the source of truth for "who has it now".
        // These two columns record WHEN it was issued and BY WHOM.
        Schema::table('books', function (Blueprint $table) {
            $table->timestamp('issued_at')->nullable();
            $table->foreignId('issued_by')->nullable()->constrained('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropForeign(['issued_by']);
            $table->dropColumn(['issued_at', 'issued_by']);
        });
    }
};
