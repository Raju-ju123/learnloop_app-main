<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'prodi'))    { $table->string('prodi')->nullable(); }
            if (!Schema::hasColumn('users', 'semester')) { $table->unsignedTinyInteger('semester')->nullable(); }
            if (!Schema::hasColumn('users', 'keahlian')) { $table->string('keahlian', 500)->nullable(); }
        });
    }
    public function down(): void {}
};