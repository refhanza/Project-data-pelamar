<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Applicant;
use App\Models\Experience;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name' => 'HR Admin',
            'email' => 'admin@hrmanagement.com',
            'password' => Hash::make('password'),
            'phone' => '081234567890',
            'role' => 'admin',
        ]);

        // Create sample users
        $user1 = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'phone' => '081234567891',
            'role' => 'user',
        ]);

        $user2 = User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => Hash::make('password'),
            'phone' => '081234567892',
            'role' => 'user',
        ]);

        // Create applicant profiles
        $applicant1 = Applicant::create([
            'user_id' => $user1->id,
            'degree' => 'Sarjana',
            'major' => 'Teknik Informatika',
            'university' => 'Universitas Indonesia',
            'graduation_year' => 2020,
            'experience_years' => 0, // Will be calculated from experiences
        ]);

        $applicant2 = Applicant::create([
            'user_id' => $user2->id,
            'degree' => 'Sarjana',
            'major' => 'Sistem Informasi',
            'university' => 'Institut Teknologi Bandung',
            'graduation_year' => 2019,
            'experience_years' => 0, // Will be calculated from experiences
        ]);

        // Add experiences for John
        Experience::create([
            'applicant_id' => $applicant1->id,
            'company_name' => 'PT Tech Solutions',
            'division' => 'IT Development',
            'position' => 'Junior Developer',
            'start_date' => '2020-07-01',
            'end_date' => '2022-06-30',
            'description' => 'Mengembangkan aplikasi web menggunakan Laravel dan Vue.js',
        ]);

        Experience::create([
            'applicant_id' => $applicant1->id,
            'company_name' => 'PT Digital Innovation',
            'division' => 'Software Development',
            'position' => 'Web Developer',
            'start_date' => '2022-08-01',
            'end_date' => null, // Current job
            'description' => 'Lead developer untuk project e-commerce dan CRM system',
        ]);

        // Add experiences for Jane
        Experience::create([
            'applicant_id' => $applicant2->id,
            'company_name' => 'PT System Integrator',
            'division' => 'IT Department',
            'position' => 'System Analyst',
            'start_date' => '2019-03-01',
            'end_date' => '2021-12-31',
            'description' => 'Analisis kebutuhan sistem dan dokumentasi requirement',
        ]);

        Experience::create([
            'applicant_id' => $applicant2->id,
            'company_name' => 'PT Software House',
            'division' => 'Product Development',
            'position' => 'Senior Developer',
            'start_date' => '2022-01-15',
            'end_date' => null, // Current job
            'description' => 'Mengembangkan dan maintain aplikasi mobile dan web',
        ]);

        // Update experience years (will be calculated automatically via model events)
        $applicant1->updateExperienceYears();
        $applicant2->updateExperienceYears();
    }
}
