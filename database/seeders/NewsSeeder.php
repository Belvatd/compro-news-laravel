<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\User;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $editor = User::where('role', 'editor')->first();

        $newsData = [
            [
                'title' => 'Perkembangan Teknologi AI di Indonesia Tahun 2025',
                'excerpt' => 'Indonesia mengalami perkembangan pesat dalam adopsi teknologi kecerdasan buatan yang memberikan dampak positif pada berbagai sektor.',
                'content' => "Teknologi kecerdasan buatan (AI) di Indonesia mengalami perkembangan yang sangat pesat pada tahun 2025. Berbagai sektor mulai dari pendidikan, kesehatan, hingga transportasi telah mengadopsi teknologi ini untuk meningkatkan efisiensi dan kualitas layanan.\n\nDi sektor pendidikan, AI digunakan untuk personalisasi pembelajaran yang memungkinkan setiap siswa mendapatkan materi sesuai dengan kemampuan dan gaya belajar mereka. Sementara itu, di bidang kesehatan, AI membantu dokter dalam diagnosis yang lebih akurat dan cepat.\n\nPemerintah Indonesia juga telah meluncurkan berbagai program untuk mendukung pengembangan AI, termasuk pelatihan SDM dan pembangunan infrastruktur teknologi yang memadai.",
                'category' => 'Teknologi',
                'status' => 'published',
                'id_user' => $admin->id_user,
                'published_at' => now()->subDays(1),
            ],
            [
                'title' => 'Tim Nasional Indonesia Raih Prestasi di Kejuaraan Asia',
                'excerpt' => 'Tim nasional sepak bola Indonesia berhasil meraih prestasi membanggakan di kejuaraan tingkat Asia dengan permainan yang solid.',
                'content' => "Tim nasional sepak bola Indonesia berhasil mencatatkan prestasi yang membanggakan di kejuaraan Asia dengan mengalahkan tim-tim tangguh dari negara tetangga.\n\nDengan strategi permainan yang matang dan dukungan penuh dari suporter, tim Garuda berhasil menunjukkan performa terbaik mereka. Pelatih tim mengungkapkan bahwa persiapan yang intensif selama berbulan-bulan membuahkan hasil yang memuaskan.\n\nPrestasi ini diharapkan dapat meningkatkan semangat dan motivasi generasi muda Indonesia untuk lebih aktif dalam bidang olahraga.",
                'category' => 'Olahraga',
                'status' => 'published',
                'id_user' => $editor->id_user,
                'published_at' => now()->subHours(12),
            ],
            [
                'title' => 'Kebijakan Ekonomi Baru Untuk Mendukung UMKM',
                'excerpt' => 'Pemerintah meluncurkan kebijakan ekonomi baru yang fokus pada pemberdayaan dan pengembangan usaha mikro, kecil, dan menengah.',
                'content' => "Pemerintah Indonesia telah mengumumkan kebijakan ekonomi baru yang dirancang khusus untuk mendukung pertumbuhan usaha mikro, kecil, dan menengah (UMKM) di seluruh nusantara.\n\nKebijakan ini meliputi kemudahan akses permodalan, pelatihan manajemen bisnis, dan bantuan pemasaran digital. Program ini diharapkan dapat meningkatkan daya saing UMKM dan menciptakan lapangan kerja baru.\n\nMenurut Menteri Koperasi dan UKM, program ini merupakan langkah strategis untuk memperkuat ekonomi rakyat dan mengurangi tingkat pengangguran di Indonesia.",
                'category' => 'Ekonomi',
                'status' => 'published',
                'id_user' => $admin->id_user,
                'published_at' => now()->subHours(6),
            ],
            [
                'title' => 'Inovasi Pendidikan Digital di Era Modern',
                'excerpt' => 'Sistem pendidikan Indonesia mengalami transformasi digital dengan adopsi teknologi pembelajaran yang inovatif dan interaktif.',
                'content' => "Dunia pendidikan Indonesia sedang mengalami transformasi besar dengan adopsi teknologi digital yang memungkinkan pembelajaran lebih interaktif dan efektif.\n\nPlatform pembelajaran online, realitas virtual, dan AI tutor menjadi bagian integral dari sistem pendidikan modern. Hal ini memungkinkan siswa untuk belajar dengan cara yang lebih menarik dan sesuai dengan perkembangan zaman.\n\nPara pendidik juga mendapat pelatihan khusus untuk mengoptimalkan penggunaan teknologi dalam proses pembelajaran, sehingga dapat memberikan pengalaman belajar yang lebih berkualitas kepada siswa.",
                'category' => 'Pendidikan',
                'status' => 'draft',
                'id_user' => $editor->id_user,
                'published_at' => null,
            ],
            [
                'title' => 'Program Kesehatan Masyarakat Terbaru',
                'excerpt' => 'Kementerian Kesehatan meluncurkan program kesehatan masyarakat yang komprehensif untuk meningkatkan kualitas hidup masyarakat Indonesia.',
                'content' => "Kementerian Kesehatan RI telah meluncurkan program kesehatan masyarakat yang komprehensif dengan fokus pada pencegahan penyakit dan peningkatan kualitas hidup.\n\nProgram ini mencakup vaksinasi massal, pemeriksaan kesehatan gratis, dan edukasi gaya hidup sehat. Target utama adalah menurunkan angka kesakitan dan meningkatkan harapan hidup masyarakat Indonesia.\n\nDengan dukungan teknologi dan tenaga medis yang kompeten, program ini diharapkan dapat menjangkau seluruh wilayah Indonesia, termasuk daerah terpencil.",
                'category' => 'Kesehatan',
                'status' => 'published',
                'id_user' => $admin->id_user,
                'published_at' => now()->subHours(3),
            ],
        ];

        foreach ($newsData as $data) {
            News::create($data);
        }
    }
}
