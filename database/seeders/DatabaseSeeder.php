<?php

namespace Database\Seeders;

use App\Models\{User, CompanyInfo, Service, Project, Team, Testimonial, Post, Slider, Client, Certificate};
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Admin KPPN',
            'email' => 'admin@kppn.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);

        // Company Info
        CompanyInfo::create([
            'company_name' => 'KPPN',
            'tagline' => 'Kontraktor Profesional Freeport Indonesia',
            'about' => 'KPPN adalah perusahaan kontraktor terkemuka yang melayani PT Freeport Indonesia dengan layanan konstruksi, perawatan, dan manajemen proyek berkualitas tinggi.',
            'vision' => 'Menjadi mitra kontraktor terpercaya dan pilihan utama di industri pertambangan Indonesia.',
            'mission' => 'Memberikan layanan konstruksi berkualitas tinggi dengan standar keselamatan terbaik, inovasi berkelanjutan, dan komitmen terhadap kepuasan klien.',
            'history' => 'Didirikan pada tahun 2010, KPPN telah berkembang menjadi salah satu kontraktor utama yang melayani Freeport Indonesia dengan berbagai proyek infrastruktur dan konstruksi.',
            'email' => 'info@kppn.co.id',
            'phone' => '+62 901 123 4567',
            'address' => 'Timika, Papua, Indonesia',
            'facebook' => 'https://facebook.com/kppn',
            'twitter' => 'https://twitter.com/kppn',
            'instagram' => 'https://instagram.com/kppn',
            'linkedin' => 'https://linkedin.com/company/kppn',
        ]);

        // Services
        $services = [
            ['title' => 'Konstruksi Infrastruktur', 'icon' => 'building', 'description' => 'Layanan konstruksi infrastruktur lengkap untuk proyek pertambangan, termasuk jalan, jembatan, dan fasilitas pendukung.'],
            ['title' => 'Perawatan Fasilitas', 'icon' => 'tools', 'description' => 'Perawatan preventif dan korektif untuk semua jenis fasilitas dan equipment pertambangan.'],
            ['title' => 'Manajemen Proyek', 'icon' => 'clipboard-check', 'description' => 'Manajemen proyek profesional dengan tim berpengalaman untuk memastikan proyek selesai tepat waktu dan sesuai budget.'],
            ['title' => 'Civil Works', 'icon' => 'hammer', 'description' => 'Pekerjaan sipil berkualitas tinggi termasuk earthwork, concrete work, dan structural work.'],
            ['title' => 'Mechanical & Electrical', 'icon' => 'bolt', 'description' => 'Instalasi dan pemeliharaan sistem mekanikal dan elektrikal untuk fasilitas pertambangan.'],
            ['title' => 'Safety Management', 'icon' => 'shield-alt', 'description' => 'Implementasi sistem keselamatan kerja yang komprehensif sesuai standar internasional.'],
        ];

        foreach ($services as $index => $service) {
            Service::create([
                'title' => $service['title'],
                'slug' => Str::slug($service['title']),
                'description' => $service['description'],
                'icon' => $service['icon'],
                'is_active' => true,
                'order' => $index + 1,
            ]);
        }

        // Projects
        $projects = [
            ['title' => 'Pembangunan Jalan Akses Tambang', 'status' => 'completed', 'client' => 'PT Freeport Indonesia'],
            ['title' => 'Renovasi Fasilitas Workshop', 'status' => 'ongoing', 'client' => 'PT Freeport Indonesia'],
            ['title' => 'Konstruksi Warehouse Baru', 'status' => 'planning', 'client' => 'PT Freeport Indonesia'],
            ['title' => 'Upgrade Sistem Elektrikal', 'status' => 'ongoing', 'client' => 'PT Freeport Indonesia'],
            ['title' => 'Pembangunan Fasilitas Mess Karyawan', 'status' => 'completed', 'client' => 'PT Freeport Indonesia'],
        ];

        foreach ($projects as $index => $project) {
            Project::create([
                'title' => $project['title'],
                'slug' => Str::slug($project['title']),
                'description' => 'Proyek ' . strtolower($project['title']) . ' yang dilaksanakan dengan standar kualitas dan keselamatan tertinggi.',
                'client' => $project['client'],
                'location' => 'Timika, Papua',
                'start_date' => now()->subMonths(rand(6, 24)),
                'end_date' => now()->subMonths(rand(1, 5)),
                'status' => $project['status'],
                'gallery' => json_encode([]),
                'is_featured' => $index < 3,
                'is_active' => true,
                'order' => $index + 1,
            ]);
        }

        // Team Members
        $teams = [
            ['name' => 'Budi Santoso', 'position' => 'Project Director'],
            ['name' => 'Siti Nurhaliza', 'position' => 'Operations Manager'],
            ['name' => 'Ahmad Dhani', 'position' => 'Safety Manager'],
            ['name' => 'Dewi Lestari', 'position' => 'Finance Manager'],
            ['name' => 'Eko Prasetyo', 'position' => 'Site Manager'],
        ];

        foreach ($teams as $index => $team) {
            Team::create([
                'name' => $team['name'],
                'position' => $team['position'],
                'bio' => 'Professional dengan pengalaman lebih dari 10 tahun di industri konstruksi dan pertambangan.',
                'email' => strtolower(str_replace(' ', '.', $team['name'])) . '@kppn.co.id',
                'phone' => '+62 901 ' . rand(100, 999) . ' ' . rand(1000, 9999),
                'is_active' => true,
                'order' => $index + 1,
            ]);
        }

        // Testimonials
        $testimonials = [
            ['name' => 'John Anderson', 'position' => 'Project Manager', 'company' => 'PT Freeport Indonesia', 'rating' => 5],
            ['name' => 'Sarah Williams', 'position' => 'Operations Director', 'company' => 'PT Freeport Indonesia', 'rating' => 5],
            ['name' => 'Michael Chen', 'position' => 'Engineering Manager', 'company' => 'PT Freeport Indonesia', 'rating' => 5],
        ];

        foreach ($testimonials as $index => $testimonial) {
            Testimonial::create([
                'client_name' => $testimonial['name'],
                'client_position' => $testimonial['position'],
                'client_company' => $testimonial['company'],
                'testimonial' => 'KPPN telah memberikan layanan konstruksi yang luar biasa dengan standar kualitas dan keselamatan yang tinggi. Kami sangat puas dengan hasil kerja mereka.',
                'rating' => $testimonial['rating'],
                'is_active' => true,
                'order' => $index + 1,
            ]);
        }

        // Blog Posts
        $posts = [
            ['title' => 'Komitmen Kami terhadap Keselamatan Kerja', 'category' => 'Safety'],
            ['title' => 'Inovasi dalam Konstruksi Pertambangan', 'category' => 'Technology'],
            ['title' => 'Proyek Terbaru: Pembangunan Infrastruktur', 'category' => 'Projects'],
            ['title' => 'Standar Kualitas dalam Setiap Proyek', 'category' => 'Quality'],
        ];

        foreach ($posts as $index => $post) {
            Post::create([
                'title' => $post['title'],
                'slug' => Str::slug($post['title']),
                'content' => 'Konten lengkap artikel mengenai ' . strtolower($post['title']) . '. Kami berkomitmen untuk memberikan yang terbaik dalam setiap aspek pekerjaan kami.',
                'excerpt' => 'Ringkasan artikel mengenai ' . strtolower($post['title']) . '.',
                'category' => $post['category'],
                'tags' => json_encode(['Construction', 'Mining', 'Safety']),
                'author_id' => $admin->id,
                'is_published' => true,
                'is_featured' => $index < 2,
                'published_at' => now()->subDays(rand(1, 30)),
            ]);
        }

        // Sliders
        $sliders = [
            ['title' => 'Kontraktor Profesional Freeport Indonesia', 'subtitle' => 'Kualitas, Keselamatan, Kepercayaan'],
            ['title' => 'Solusi Konstruksi Terintegrasi', 'subtitle' => 'Dari Perencanaan hingga Penyelesaian'],
            ['title' => 'Pengalaman Lebih dari 10 Tahun', 'subtitle' => 'Mitra Terpercaya Anda'],
        ];

        foreach ($sliders as $index => $slider) {
            Slider::create([
                'title' => $slider['title'],
                'subtitle' => $slider['subtitle'],
                'description' => 'KPPN menyediakan layanan konstruksi berkualitas tinggi untuk industri pertambangan.',
                'button_text' => 'Lihat Layanan Kami',
                'button_url' => '/services',
                'is_active' => true,
                'order' => $index + 1,
            ]);
        }

        // Clients
        $clients = [
            ['name' => 'PT Freeport Indonesia'],
            ['name' => 'PT Inalum'],
            ['name' => 'PT Vale Indonesia'],
        ];

        foreach ($clients as $index => $client) {
            Client::create([
                'name' => $client['name'],
                'website' => 'https://' . strtolower(str_replace(' ', '', $client['name'])) . '.com',
                'is_active' => true,
                'order' => $index + 1,
            ]);
        }

        // Certificates
        $certificates = [
            ['name' => 'ISO 9001:2015', 'issuer' => 'International Organization for Standardization'],
            ['name' => 'ISO 45001:2018', 'issuer' => 'International Organization for Standardization'],
            ['name' => 'SMK3 Level 1', 'issuer' => 'Kementerian Ketenagakerjaan RI'],
        ];

        foreach ($certificates as $index => $certificate) {
            Certificate::create([
                'name' => $certificate['name'],
                'issuer' => $certificate['issuer'],
                'certificate_number' => 'CERT-' . rand(10000, 99999),
                'issue_date' => now()->subYears(2),
                'expiry_date' => now()->addYears(1),
                'description' => 'Sertifikasi ' . $certificate['name'] . ' yang membuktikan komitmen kami terhadap standar kualitas internasional.',
                'is_active' => true,
                'order' => $index + 1,
            ]);
        }
    }
}
