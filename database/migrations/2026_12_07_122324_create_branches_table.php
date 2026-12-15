<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('location', 200)->unique();
        });

        DB::table('branches')->insert([
            ['location' => 'Valmieras iela'],
            ['location' => 'Krasta iela'],
            ['location' => 'Brivibas gatve'],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};