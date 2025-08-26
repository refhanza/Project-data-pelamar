<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Job;

class JobSeeder extends Seeder
{
    public function run(): void
    {
        Job::create([
            'title' => 'Senior Software Developer',
            'description' => 'Kami mencari Senior Software Developer yang berpengalaman untuk bergabung dengan tim pengembangan kami. Kandidat ideal memiliki pengalaman dalam pengembangan aplikasi web menggunakan teknologi modern dan mampu memimpin tim kecil.

Tanggung jawab:
- Mengembangkan dan maintain aplikasi web menggunakan framework modern
- Code review dan mentoring junior developer
- Berpartisipasi dalam architectural decision
- Kolaborasi dengan tim product dan design',
            'requirements' => 'Persyaratan:
- Minimal 3 tahun pengalaman dalam pengembangan software
- Menguasai PHP, Laravel, JavaScript, MySQL
- Pengalaman dengan Git version control
- Kemampuan problem solving yang baik
- Mampu bekerja dalam tim dan berkomunikasi dengan baik
- Pengalaman dengan cloud platform (AWS/GCP) adalah nilai plus',
            'min_experience' => 3,
            'status' => 'open',
        ]);

        Job::create([
            'title' => 'Frontend Developer',
            'description' => 'Posisi Frontend Developer untuk mengembangkan antarmuka pengguna yang menarik dan responsif. Akan bekerja sama dengan tim design dan backend developer untuk menciptakan user experience yang optimal.

Tanggung jawab:
- Mengembangkan UI/UX yang responsive dan user-friendly
- Implementasi design dari Figma ke kode
- Optimasi performance frontend
- Testing dan debugging
- Kolaborasi dengan backend developer untuk integrasi API',
            'requirements' => 'Persyaratan:
- Minimal 2 tahun pengalaman frontend development
- Menguasai HTML, CSS, JavaScript
- Pengalaman dengan React.js atau Vue.js
- Pemahaman responsive design dan cross-browser compatibility
- Familiar dengan tools seperti Webpack, npm/yarn
- Portfolio yang menunjukkan kemampuan frontend development',
            'min_experience' => 2,
            'status' => 'open',
        ]);

        Job::create([
            'title' => 'Junior Backend Developer',
            'description' => 'Kesempatan untuk junior developer yang ingin berkembang di bidang backend development. Akan mendapat mentoring dari senior developer dan terlibat dalam project-project menarik.

Tanggung jawab:
- Mengembangkan API dan backend services
- Database design dan optimization
- Implementasi business logic
- Writing unit tests
- Dokumentasi kode dan API',
            'requirements' => 'Persyaratan:
- Fresh graduate atau pengalaman maksimal 1 tahun
- Dasar programming yang kuat (PHP, Python, atau Java)
- Pemahaman database relational (MySQL/PostgreSQL)
- Familiar dengan RESTful API
- Eager to learn dan adaptable
- Good communication skills',
            'min_experience' => 0,
            'status' => 'open',
        ]);

        Job::create([
            'title' => 'DevOps Engineer',
            'description' => 'DevOps Engineer untuk mengelola infrastruktur cloud dan automation. Akan bertanggung jawab atas deployment, monitoring, dan scaling sistem untuk mendukung pertumbuhan bisnis.

Tanggung jawab:
- Setup dan maintain cloud infrastructure
- CI/CD pipeline management
- Monitoring dan alerting systems
- Security dan compliance
- Performance optimization
- Incident response dan troubleshooting',
            'requirements' => 'Persyaratan:
- Minimal 4 tahun pengalaman DevOps/Infrastructure
- Pengalaman dengan cloud platform (AWS/GCP/Azure)
- Menguasai containerization (Docker, Kubernetes)
- Experience dengan CI/CD tools (Jenkins, GitLab CI, GitHub Actions)
- Linux system administration
- Scripting skills (Bash, Python)
- Infrastructure as Code (Terraform, CloudFormation)',
            'min_experience' => 4,
            'status' => 'open',
        ]);

        Job::create([
            'title' => 'UI/UX Designer',
            'description' => 'UI/UX Designer untuk menciptakan design yang user-centric dan engaging. Akan bekerja sama dengan product manager dan developer untuk menghasilkan product yang berkualitas tinggi.',
            'requirements' => 'Minimal 2 tahun pengalaman UI/UX design, Menguasai Figma, Adobe Creative Suite, Pemahaman user research dan usability testing, Portfolio yang kuat',
            'min_experience' => 2,
            'status' => 'closed', // Contoh lowongan yang sudah ditutup
        ]);
    }
}