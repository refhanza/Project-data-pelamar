<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Job;
use App\Models\Applicant;
use App\Models\Experience;
use App\Models\Application;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@hrmanagement.com'],
            [
                'name' => 'Admin HR',
                'password' => Hash::make('password'),
                'role' => 'admin'
            ]
        );

        // Create Sample Applicants
        $applicant1 = User::firstOrCreate(
            ['email' => 'john@example.com'],
            [
                'name' => 'John Doe',
                'password' => Hash::make('password'),
                'role' => 'applicant'
            ]
        );

        $applicant2 = User::firstOrCreate(
            ['email' => 'jane@example.com'],
            [
                'name' => 'Jane Smith',
                'password' => Hash::make('password'),
                'role' => 'applicant'
            ]
        );

        $applicant3 = User::firstOrCreate(
            ['email' => 'bob@example.com'],
            [
                'name' => 'Bob Wilson',
                'password' => Hash::make('password'),
                'role' => 'applicant'
            ]
        );

        // Update Applicant Profiles (they're created automatically by User::created event)
        $applicant1->applicant->update([
            'phone' => '081234567890',
            'address' => 'Jakarta, Indonesia',
            'date_of_birth' => '1990-01-15',
            'education' => 'S1 Teknik Informatika - Universitas Indonesia',
            'skills' => 'PHP, Laravel, JavaScript, MySQL, Git'
        ]);

        $applicant2->applicant->update([
            'phone' => '081234567891',
            'address' => 'Bandung, Indonesia',
            'date_of_birth' => '1992-05-20',
            'education' => 'S1 Sistem Informasi - Institut Teknologi Bandung',
            'skills' => 'Python, Django, PostgreSQL, React, Docker'
        ]);

        $applicant3->applicant->update([
            'phone' => '081234567892',
            'address' => 'Surabaya, Indonesia',
            'date_of_birth' => '1988-11-10',
            'education' => 'S1 Teknik Komputer - Institut Teknologi Sepuluh Nopember',
            'skills' => 'Java, Spring Boot, Angular, Oracle, Kubernetes'
        ]);

        // Create Experience Records
        Experience::create([
            'user_id' => $applicant1->id,
            'company' => 'PT Tech Innovate',
            'position' => 'Junior Web Developer',
            'start_date' => '2020-01-01',
            'end_date' => '2022-12-31',
            'years' => 3,
            'description' => 'Mengembangkan aplikasi web menggunakan Laravel dan Vue.js'
        ]);

        Experience::create([
            'user_id' => $applicant2->id,
            'company' => 'Startup Digital Solutions',
            'position' => 'Frontend Developer',
            'start_date' => '2019-06-01',
            'end_date' => '2023-05-31',
            'years' => 4,
            'description' => 'Membangun interface user dengan React dan integrasi API'
        ]);

        Experience::create([
            'user_id' => $applicant3->id,
            'company' => 'Corporate Systems Ltd',
            'position' => 'Senior Software Engineer',
            'start_date' => '2015-03-01',
            'end_date' => '2023-02-28',
            'years' => 8,
            'description' => 'Memimpin tim pengembangan sistem enterprise dengan Java'
        ]);

        Experience::create([
            'user_id' => $applicant3->id,
            'company' => 'Tech Consulting Group',
            'position' => 'Software Architect',
            'start_date' => '2023-03-01',
            'end_date' => null, // Still working
            'years' => 1,
            'description' => 'Merancang arsitektur sistem untuk klien enterprise'
        ]);

        // Create Job Openings
        $job1 = Job::create([
            'title' => 'Senior Laravel Developer',
            'department' => 'Technology',
            'location' => 'Jakarta',
            'type' => 'full-time',
            'min_experience' => 3,
            'description' => 'Kami mencari Senior Laravel Developer dengan pengalaman minimal 3 tahun untuk bergabung dengan tim development kami.',
            'requirements' => "- Minimal 3 tahun pengalaman dengan Laravel\n- Menguasai PHP, MySQL, JavaScript\n- Pengalaman dengan Git version control\n- Kemampuan bekerja dalam tim",
            'status' => 'active'
        ]);

        $job2 = Job::create([
            'title' => 'Frontend React Developer',
            'department' => 'Technology',
            'location' => 'Bandung',
            'type' => 'full-time',
            'min_experience' => 2,
            'description' => 'Posisi untuk Frontend Developer yang berpengalaman dengan React.js untuk mengembangkan aplikasi web modern.',
            'requirements' => "- Minimal 2 tahun pengalaman dengan React.js\n- Menguasai JavaScript ES6+, HTML5, CSS3\n- Pengalaman dengan Redux atau Context API\n- Familiar dengan responsive design",
            'status' => 'active'
        ]);

        $job3 = Job::create([
            'title' => 'DevOps Engineer',
            'department' => 'Infrastructure',
            'location' => 'Jakarta',
            'type' => 'full-time',
            'min_experience' => 5,
            'description' => 'Kami membutuhkan DevOps Engineer berpengalaman untuk mengelola infrastructure dan deployment pipeline.',
            'requirements' => "- Minimal 5 tahun pengalaman DevOps\n- Menguasai Docker, Kubernetes\n- Pengalaman dengan AWS/GCP\n- Familiar dengan CI/CD pipeline",
            'status' => 'active'
        ]);

        // Create Applications (this will trigger auto-scoring)
        Application::create([
            'user_id' => $applicant1->id,
            'job_id' => $job1->id,
            'cover_letter' => 'Saya tertarik untuk bergabung sebagai Senior Laravel Developer. Dengan pengalaman 3 tahun menggunakan Laravel, saya yakin dapat berkontribusi untuk tim development.',
            'status' => 'pending'
        ]);

        Application::create([
            'user_id' => $applicant2->id,
            'job_id' => $job2->id,
            'cover_letter' => 'Dengan 4 tahun pengalaman sebagai Frontend Developer menggunakan React, saya sangat tertarik untuk bergabung dengan tim Anda.',
            'status' => 'reviewing'
        ]);

        Application::create([
            'user_id' => $applicant3->id,
            'job_id' => $job3->id,
            'cover_letter' => 'Sebagai Senior Software Engineer dengan 9 tahun total pengalaman, saya siap untuk mengambil tantangan sebagai DevOps Engineer.',
            'status' => 'pending'
        ]);

        // Additional application for testing
        Application::create([
            'user_id' => $applicant1->id,
            'job_id' => $job2->id,
            'cover_letter' => 'Meskipun background saya Laravel, saya juga memiliki pengalaman dengan JavaScript dan tertarik untuk mempelajari React lebih dalam.',
            'status' => 'rejected'
        ]);

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin login: admin@hrmanagement.com / password');
        $this->command->info('Test users: john@example.com, jane@example.com, bob@example.com / password');
    }
}