<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransferHistorySeeder extends Seeder
{
    public function run(): void
    {
        $books = DB::table('books')->whereNotNull('branch_id')->limit(5)->get();
        $branches = DB::table('branches')->pluck('id');

        if ($books->isEmpty() || $branches->count() < 2) {
            $this->command?->warn('Add at least 1 book and 2 branches first.');
            return;
        }

        foreach ($books as $i => $book) {
            DB::table('transfer_history')->insert([
                'book_id' => $book->id,
                'from_location' => $branches->first(fn ($id) => $id !== $book->branch_id),
                'to_location' => $book->branch_id,
                'moved_at' => now()->subDays($i + 1),
            ]);
        }
    }
}