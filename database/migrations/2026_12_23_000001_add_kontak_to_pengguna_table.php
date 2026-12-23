<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('pengguna', 'email')) {
            Schema::table('pengguna', function (Blueprint $table) {
                $table->string('email', 100)->nullable();
            });
        }

        if (!Schema::hasColumn('pengguna', 'no_telepon')) {
            Schema::table('pengguna', function (Blueprint $table) {
                $table->string('no_telepon', 20)->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            $table->dropColumn(['email', 'no_telepon']);
        });
    }
};
