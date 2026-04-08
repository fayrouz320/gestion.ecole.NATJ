<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('classes', function (Blueprint $table) {
            $table->string('school_name')->default('Groupe Scolaire NATIJ');
            $table->string('city')->default('Berrechid');
            $table->string('academic_year')->default('2025/2026');
            $table->foreignId('level_id')->nullable()->constrained('levels');
            $table->foreignId('group_id')->nullable()->constrained('groups');
        });
    }

    public function down(): void
    {
        Schema::table('classes', function (Blueprint $table) {
            $table->dropColumn(['school_name', 'city', 'academic_year', 'level_id', 'group_id']);
        });
    }
};
