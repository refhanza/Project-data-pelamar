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
            // Biodata fields
            $table->enum('gender', ['male', 'female', 'other'])->nullable()->after('date_of_birth');
            $table->text('summary')->nullable()->after('skills');
            $table->string('linkedin_url')->nullable()->after('summary');
            $table->string('portfolio_url')->nullable()->after('linkedin_url');
            
            // File upload fields
            $table->string('photo_path')->nullable()->after('portfolio_url');
            $table->string('cv_path')->nullable()->after('photo_path');
            
            // Additional biodata fields
            $table->string('nationality')->nullable()->after('gender');
            $table->enum('marital_status', ['single', 'married', 'divorced', 'widowed'])->nullable()->after('nationality');
            $table->string('religion')->nullable()->after('marital_status');
            $table->string('emergency_contact_name')->nullable()->after('cv_path');
            $table->string('emergency_contact_phone')->nullable()->after('emergency_contact_name');
            $table->string('emergency_contact_relation')->nullable()->after('emergency_contact_phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applicants', function (Blueprint $table) {
            $table->dropColumn([
                'gender',
                'nationality', 
                'marital_status',
                'religion',
                'summary',
                'linkedin_url',
                'portfolio_url',
                'photo_path',
                'cv_path',
                'emergency_contact_name',
                'emergency_contact_phone',
                'emergency_contact_relation'
            ]);
        });
    }
};