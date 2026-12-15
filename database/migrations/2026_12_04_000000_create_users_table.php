<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('first_name', 50);
            $table->string('last_name', 50);
            $table->string('email', 100)->unique();
            $table->date('account_created')->default(DB::raw('CURRENT_DATE'));
            $table->smallInteger('role_id')->default(3);

            $table->foreign('role_id')->references('id')->on('roles')->restrictOnDelete();
        });

        DB::statement(<<<'SQL'
            ALTER TABLE users
            ADD CONSTRAINT chk_email_format
            CHECK (email ~ '^[^@\s]+@[^@\s]+\.[^@\s]+$')
        SQL);

        DB::table('users')->insert([
            ['first_name' => 'Anna',   'last_name' => 'Bērziņa', 'email' => 'anna.berzina@biblioteka.lv',   'account_created' => '2026-09-01', 'role_id' => 1],
            ['first_name' => 'Lauris', 'last_name' => 'Kalniņš', 'email' => 'lauris.kalnins@biblioteka.lv', 'account_created' => '2026-09-01', 'role_id' => 2],
            ['first_name' => 'Ilze',   'last_name' => 'Ozola',   'email' => 'ilze.ozola@biblioteka.lv',     'account_created' => '2026-09-15', 'role_id' => 2],
            ['first_name' => 'Jānis',  'last_name' => 'Liepiņš', 'email' => 'janis.liepins@inbox.lv',       'account_created' => '2026-10-03', 'role_id' => 3],
            ['first_name' => 'Marta',  'last_name' => 'Kļaviņa', 'email' => 'marta.klavina@gmail.com',      'account_created' => '2026-10-20', 'role_id' => 3],
            ['first_name' => 'Edgars', 'last_name' => 'Vītols',  'email' => 'edgars.vitols@inbox.lv',       'account_created' => '2026-11-12', 'role_id' => 3],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};