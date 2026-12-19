<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Support\Str;

class ProjectTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categoryIds = Category::orderBy('id')->pluck('id')->all();
        $technologies = Technology::orderBy('id')->get();
        $techCount = $technologies->count();

        $titles = [
            'Sistem Informasi Akademik',
            'Aplikasi Kasir UMKM',
            'Portal Berita Kampus',
            'Dashboard Monitoring Server',
            'Aplikasi To-Do Mobile',
            'Redesign UI E-Commerce',
            'Website Profil Organisasi',
            'API Manajemen Inventaris',
            'Sistem Reservasi Ruangan',
            'Aplikasi Catatan Keuangan',
            'Landing Page Event Teknologi',
            'Sistem Absensi QR Code',
            'Desain UI Aplikasi Kesehatan',
            'Platform Kursus Online',
            'Aplikasi Tracking Pengiriman',
            'Sistem Antrean Klinik',
            'Galeri Foto Komunitas',
            'Chatbot FAQ Layanan',
            'Aplikasi Jadwal Kuliah',
            'Redesign Portal Perpustakaan',
            'Sistem Pelaporan Bug',
            'Website Katalog Produk',
            'Aplikasi Reminder Tugas',
            'Draft Konsep Smart Campus',
            'Draft Eksperimen Portfolio V2',
        ];

        foreach ($titles as $index => $title) {
            $number = $index + 1;
            $slug = Str::slug($title);

            $pickedTechs = $techCount > 0
                ? collect([
                    $technologies[$index % $techCount],
                    $technologies[($index + 1) % $techCount],
                    $technologies[($index + 2) % $techCount],
                ])->unique('id')
                : collect();

            $project = Project::firstOrCreate(
                ['slug' => $slug],
                [
                    'title'             => $title,
                    'short_description' => 'Ringkasan singkat dan fitur utama untuk ' . $title . '.',
                    'tools'             => $pickedTechs->isNotEmpty()
                        ? $pickedTechs->pluck('name')->implode(', ')
                        : 'Laravel, Tailwind CSS, MySQL',
                    'description'       => 'Deskripsi lengkap proyek ' . $title . ' (proyek ke-' . $number . ') yang dikembangkan untuk mendemonstrasikan fitur pencarian, filter kategori, filter teknologi, pengurutan, dan pagination pada aplikasi Portofolio.',
                    'status'            => $number <= 23 ? 'published' : 'draft',
                    'is_featured'       => $number <= 3,
                    'project_date'      => now()->subDays($number * 5)->toDateString(),
                    'project_url'       => $number <= 10 ? 'https://example.com/' . $slug : null,
                    'repository_url'    => 'https://github.com/example/' . $slug,
                    'category_id'       => $categoryIds ? $categoryIds[$index % count($categoryIds)] : null,
                ]
            );

            if ($pickedTechs->isNotEmpty()) {
                $project->technologies()->syncWithoutDetaching($pickedTechs->pluck('id')->all());
            }
        }
    }
}
