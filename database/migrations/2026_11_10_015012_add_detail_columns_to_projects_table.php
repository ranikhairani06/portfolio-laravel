<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            // Menambahkan slug untuk URL detail project
            $table->string('slug')->nullable()->unique()->after('title');

            // Menambahkan ringkasan singkat project
            $table->string('short_description')->nullable()->after('slug');

            // Menambahkan tanggal project
            $table->date('project_date')->nullable();

            // Menambahkan status project unggulan
            $table->boolean('is_featured')->default(false);

            // Menambahkan URL project
            $table->string('project_url')->nullable();

            // Menambahkan URL repository
            $table->string('repository_url')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropUnique(['slug']);

            $table->dropColumn([
                'slug',
                'short_description',
                'project_date',
                'is_featured',
                'project_url',
                'repository_url',
            ]);
        });
    }
};
