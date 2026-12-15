<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transfer_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained('books')->restrictOnDelete();
            $table->foreignId('from_location')->constrained('branches')->restrictOnDelete();
            $table->foreignId('to_location')->constrained('branches')->restrictOnDelete();
            $table->timestamp('moved_at', 3)->useCurrent();
        });

        DB::statement(
            'ALTER TABLE transfer_history ADD CONSTRAINT chk_different_location CHECK (from_location <> to_location)'
        );

        DB::table('transfer_history')->insert([
            ['book_id' => 2, 'from_location' => 2, 'to_location' => 1, 'moved_at' => '2026-12-01 13:07:15.835'],
            ['book_id' => 3, 'from_location' => 2, 'to_location' => 1, 'moved_at' => '2026-12-01 13:07:15.835'],
            ['book_id' => 3, 'from_location' => 1, 'to_location' => 3, 'moved_at' => '2026-12-01 13:07:15.835'],
            ['book_id' => 5, 'from_location' => 2, 'to_location' => 3, 'moved_at' => '2026-12-01 13:07:15.835'],
        ]);

        // every change of books.branch_id gets logged automatically
        DB::unprepared(<<<'SQL'
            CREATE FUNCTION log_transfer() RETURNS trigger AS $$
            BEGIN
                INSERT INTO transfer_history (book_id, from_location, to_location)
                VALUES (NEW.id, OLD.branch_id, NEW.branch_id);
                RETURN NEW;
            END;
            $$ LANGUAGE plpgsql;
        SQL);

        DB::unprepared(<<<'SQL'
            CREATE TRIGGER trg_log_transfer
            AFTER UPDATE OF branch_id ON books
            FOR EACH ROW
            WHEN (OLD.branch_id IS DISTINCT FROM NEW.branch_id)
            EXECUTE FUNCTION log_transfer();
        SQL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_log_transfer ON books');
        DB::unprepared('DROP FUNCTION IF EXISTS log_transfer()');
        Schema::dropIfExists('transfer_history');
    }
};