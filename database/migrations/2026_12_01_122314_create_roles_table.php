<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->smallInteger('id')->primary();
            $table->string('role_name', 20)->unique();
        });

        DB::table('roles')->insert([
            ['id' => 1, 'role_name' => 'administrators'],
            ['id' => 2, 'role_name' => 'bibliotekārs'],
            ['id' => 3, 'role_name' => 'lietotājs'],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};