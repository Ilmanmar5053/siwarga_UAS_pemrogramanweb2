<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('warga')->after('password');
            $table->string('nik', 16)->nullable()->after('role');
            $table->string('no_kk', 16)->nullable()->after('nik');
            $table->string('blok_rumah', 50)->nullable()->after('no_kk');
            $table->string('no_hp', 20)->nullable()->after('blok_rumah');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'nik', 'no_kk', 'blok_rumah', 'no_hp']);
        });
    }
};
