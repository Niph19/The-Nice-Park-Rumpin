<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 20)->default('');
            $table->enum('role', ['pengunjung', 'petugas', 'admin'])->default('pengunjung');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 20)->default(null)->nullable(false)->change();
            $table->enum('role', ['pengunjung', 'petugas', 'admin'])->default(null)->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'role']);
        });
    }
};
