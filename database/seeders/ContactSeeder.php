<?php

namespace Database\Seeders;

use App\Models\Contact;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        // [name, email, subject, message, is read, days ago, hour]
        $messages = [
            ['Rina Kartika', 'rina@example.com', 'Tawaran kerja sama', 'Halo, saya tertarik bekerja sama untuk pembuatan website toko online. Apakah bisa dibahas lebih lanjut?', true, 13, 9],
            ['Budi Santoso', 'budi@example.com', null, 'Portofolionya rapi sekali. Boleh tahu stack yang dipakai untuk project katalog film?', true, 12, 14],
            ['Sari Wulandari', 'sari@example.com', 'Pertanyaan tentang API', 'Apakah API portofolio ini bisa dipakai untuk aplikasi mobile saya? Saya hanya butuh daftar project.', true, 10, 10],
            ['Dimas Prasetyo', 'dimas@example.com', 'Undangan seminar', 'Kami mengundang Anda menjadi pembicara di seminar teknologi kampus bulan depan.', true, 9, 16],
            ['Ayu Lestari', 'ayu@example.com', 'Revisi desain', 'Terima kasih atas desainnya. Ada sedikit revisi pada warna tombol, nanti saya kirim detailnya.', false, 7, 8],
            ['Hendra Gunawan', 'hendra@example.com', null, 'Saya menemukan tautan yang rusak di halaman detail project. Mohon dicek kembali.', false, 6, 13],
            ['Maya Putri', 'maya@example.com', 'Magang', 'Apakah ada kesempatan magang untuk mahasiswa semester lima? Saya tertarik di bidang backend.', false, 5, 11],
            ['Fajar Nugroho', 'fajar@example.com', 'Laporan bug', 'Filter kategori di halaman portofolio kadang menampilkan hasil kosong saat digabung dengan pencarian.', false, 4, 15],
            ['Indah Permata', 'indah@example.com', 'Konsultasi', 'Saya ingin konsultasi soal migrasi aplikasi lama ke Laravel. Kapan ada waktu luang?', false, 3, 9],
            ['Yoga Pratama', 'yoga@example.com', null, 'Mantap, dokumentasinya sangat membantu saya belajar rate limiting.', false, 2, 19],
            ['Lina Marlina', 'lina@example.com', 'Permintaan CV', 'Boleh minta CV terbaru dalam format PDF untuk proses rekrutmen di kantor kami?', false, 1, 10],
            ['Teguh Wibowo', 'teguh@example.com', 'Pertanyaan harga', 'Berapa kisaran biaya pembuatan sistem informasi sederhana dengan fitur login dan laporan?', false, 0, 8],
        ];

        foreach ($messages as [$name, $email, $subject, $message, $isRead, $daysAgo, $hour]) {
            $sentAt = now()->subDays($daysAgo)->setTime($hour, 0);

            $contact = new Contact(compact('name', 'email', 'subject', 'message') + ['is_read' => $isRead]);
            $contact->created_at = $sentAt;
            $contact->updated_at = $sentAt;
            $contact->save();
        }

        Contact::factory()->count(18)->create();
    }
}
