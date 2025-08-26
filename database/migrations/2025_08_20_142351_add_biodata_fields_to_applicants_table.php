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
            // Check if columns don't exist before adding them
            if (!Schema::hasColumn('applicants', 'gender')) {
                $table->enum('gender', ['male', 'female', 'other'])->nullable()->after('date_of_birth');
            }
            
            if (!Schema::hasColumn('applicants', 'nationality')) {
                $table->string('nationality', 100)->nullable()->after('gender');
            }
            
            if (!Schema::hasColumn('applicants', 'marital_status')) {
                $table->enum('marital_status', ['single', 'married', 'divorced', 'widowed'])->nullable()->after('nationality');
            }
            
            if (!Schema::hasColumn('applicants', 'religion')) {
                $table->string('religion', 50)->nullable()->after('marital_status');
            }
            
            if (!Schema::hasColumn('applicants', 'linkedin_url')) {
                $table->string('linkedin_url')->nullable()->after('summary');
            }
            
            if (!Schema::hasColumn('applicants', 'portfolio_url')) {
                $table->string('portfolio_url')->nullable()->after('linkedin_url');
            }
            
            if (!Schema::hasColumn('applicants', 'photo_path')) {
                $table->string('photo_path')->nullable()->after('portfolio_url');
            }
            
            if (!Schema::hasColumn('applicants', 'cv_path')) {
                $table->string('cv_path')->nullable()->after('photo_path');
            }
            
            if (!Schema::hasColumn('applicants', 'emergency_contact_name')) {
                $table->string('emergency_contact_name', 100)->nullable()->after('cv_path');
            }
            
            if (!Schema::hasColumn('applicants', 'emergency_contact_phone')) {
                $table->string('emergency_contact_phone', 20)->nullable()->after('emergency_contact_name');
            }
            
            if (!Schema::hasColumn('applicants', 'emergency_contact_relation')) {
                $table->string('emergency_contact_relation', 50)->nullable()->after('emergency_contact_phone');
            }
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