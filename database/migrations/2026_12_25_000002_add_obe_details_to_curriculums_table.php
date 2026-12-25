<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('curriculums', function (Blueprint $table) {
            $table->string('english_name', 200)->nullable()->after('name');
            $table->string('course_nature', 30)->default('Wajib')->after('category');
            $table->string('knowledge_area', 120)->nullable()->after('course_nature');
            $table->string('prerequisite', 255)->nullable()->after('knowledge_area');
            $table->json('cpl_codes')->nullable()->after('prerequisite');
        });
    }

    public function down(): void
    {
        Schema::table('curriculums', function (Blueprint $table) {
            $table->dropColumn([
                'english_name',
                'course_nature',
                'knowledge_area',
                'prerequisite',
                'cpl_codes',
            ]);
        });
    }
};
