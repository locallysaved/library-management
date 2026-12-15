<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('book_name', 100);
            $table->string('book_author', 100);
            $table->foreignId('user_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->date('due_date')->nullable();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
        });

        DB::statement(
            'ALTER TABLE books ADD CONSTRAINT chk_loan_consistency CHECK ((user_id IS NULL) = (due_date IS NULL))'
        );

        DB::table('books')->insert([
            ['book_name' => 'Mērnieku laiki',  'book_author' => 'Reinis un Matīss Kaudzītes', 'user_id' => 4,    'due_date' => '2026-12-15', 'branch_id' => 2],
            ['book_name' => 'Zaļā zeme',       'book_author' => 'Andrejs Upīts',              'user_id' => 5,    'due_date' => '2026-12-20', 'branch_id' => 1],
            ['book_name' => 'Baltā grāmata',   'book_author' => 'Jānis Jaunsudrabiņš',        'user_id' => null, 'due_date' => null,         'branch_id' => 3],
            ['book_name' => 'Dvēseļu putenis', 'book_author' => 'Aleksandrs Grīns',           'user_id' => null, 'due_date' => null,         'branch_id' => 2],
            ['book_name' => 'Purva bridējs',   'book_author' => 'Rūdolfs Blaumanis',          'user_id' => 6,    'due_date' => '2026-12-28', 'branch_id' => 3],
            ['book_name' => 'Lāčplēsis',       'book_author' => 'Andrejs Pumpurs',            'user_id' => null, 'due_date' => null,         'branch_id' => 2],
            ['book_name' => 'Sprīdītis',       'book_author' => 'Anna Brigadere',             'user_id' => null, 'due_date' => null,         'branch_id' => 2],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};