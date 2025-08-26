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
        Schema::table('applicants', function (Blueprint $table) {
            $table->string('photo_path')->nullable()->after('skills');
            $table->string('cv_path')->nullable()->after('photo_path');
            $table->string('gender')->nullable()->after('date_of_birth');
            $table->text('summary')->nullable()->after('skills');
            $table->string('linkedin_url')->nullable()->after('summary');
            $table->string('portfolio_url')->nullable()->after('linkedin_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applicants', function (Blueprint $table) {
            $table->dropColumn(['photo_path', 'cv_path', 'gender', 'summary', 'linkedin_url', 'portfolio_url']);
        });
    }
};