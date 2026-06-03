<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Laporan;
use App\Models\LogAktivitas;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Default (Pastikan ada untuk testing)
        $superadmin = User::firstOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'nama' => 'Super Admin',
                'nim_nidn' => '0000000001',
                'password' => Hash::make('password'),
                'nomor_telepon' => '081234567890',
                'role' => 'superadmin',
            ]
        );

        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'nama' => 'Admin Utama',
                'nim_nidn' => '0000000002',
                'password' => Hash::make('password'),
                'nomor_telepon' => '081234567891',
                'role' => 'admin',
            ]
        );

        $userDefault = User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'nama' => 'Mahasiswa User',
                'nim_nidn' => '0000000003',
                'password' => Hash::make('password'),
                'nomor_telepon' => '081234567892',
                'role' => 'user',
            ]
        );

    //     // ==========================================
    //     // 2. Data Master untuk Randomizer Manual
    //     // ==========================================
    //     $firstNames = ['Budi', 'Siti', 'Andi', 'Dewi', 'Ahmad', 'Rina', 'Joko', 'Sri', 'Agus', 'Putri', 'Reza', 'Fajar', 'Dina', 'Eko', 'Wati', 'Dimas', 'Citra', 'Doni', 'Sinta', 'Rudi'];
    //     $lastNames = ['Santoso', 'Wijaya', 'Pratama', 'Sari', 'Kusuma', 'Hidayat', 'Nugroho', 'Lestari', 'Setiawan', 'Rahayu', 'Syahputra', 'Permana', 'Anggraini', 'Saputra', 'Wahyudi'];
        
    //     $kategoriBarang = ['Elektronik', 'Dokumen', 'Aksesoris', 'Pakaian', 'Kunci', 'Lainnya', 'Uang/Dompet', 'Kendaraan'];
    //     $namaBarangHilang = ['Laptop Asus ROG', 'Dompet Kulit Hitam', 'KTM Mahasiswa', 'Kunci Motor Honda', 'HP Samsung Galaxy', 'Flashdisk 32GB', 'Kacamata Minus', 'Jaket Himpunan', 'Earphone TWS', 'Buku Catatan Kuliah', 'Charger Laptop', 'Tas Eiger'];
    //     $namaBarangDitemukan = ['Jam Tangan Casio', 'STNK Motor', 'KTP a.n Budi', 'Kunci Mobil Toyota', 'Tumbler Minum', 'Payung Lipat', 'Charger HP Type C', 'Helm Bogo', 'Tas Ransel Hitam', 'Buku Perpustakaan', 'Earbuds Apple', 'Kalkulator Casio'];
        
    //     $deskripsi = [
    //         'Barang ini sangat penting bagi saya. Jika ada yang melihat tolong hubungi nomor saya segera.',
    //         'Ditemukan di kantin kampus, saya serahkan ke pos satpam atau bisa hubungi saya untuk detailnya.',
    //         'Jatuh di sekitar parkiran gedung utama saat jam 10 pagi. Tolong bantuannya.',
    //         'Tertinggal di kelas A2.01 setelah mata kuliah Algoritma selesai.',
    //         'Ciri-cirinya warna hitam, ada stiker putih di ujungnya. Sangat berarti bagi saya.',
    //         'Kondisi masih baru, tertinggal di dalam kantong jaket saat di lab komputer.',
    //         'Ditemukan tergeletak di kursi taman depan perpustakaan. Bagi yang merasa kehilangan silakan lapor.',
    //         'Hilang waktu mau sholat Jumat di masjid kampus. Sudah dicari tapi tidak ketemu.',
    //         'Jika menemukan tolong segera hubungi, ada imbalan sepantasnya bagi yang mengembalikan.',
    //         'Bagi yang merasa kehilangan bisa mencocokkan ciri-cirinya dengan saya. Hubungi nomor di bawah.'
    //     ];

    //     // ==========================================
    //     // 3. Generate 100 Users Secara Manual
    //     // ==========================================
    //     $users = [];
    //     $passwordStatic = Hash::make('password'); // Cache password agar cepat

    //     for ($i = 0; $i < 100; $i++) {
    //         $nama = $firstNames[array_rand($firstNames)] . ' ' . $lastNames[array_rand($lastNames)];
    //         $users[] = [
    //             'nama' => $nama,
    //             'nim_nidn' => '101' . rand(1000000, 9999999) . $i, // Menjamin unik
    //             'email' => strtolower(str_replace(' ', '.', $nama)) . $i . '@example.com',
    //             'password' => $passwordStatic,
    //             'nomor_telepon' => '08' . rand(1000000000, 9999999999),
    //             'role' => 'user',
    //             'created_at' => Carbon::now()->subDays(rand(1, 60)),
    //             'updated_at' => Carbon::now()->subDays(rand(1, 60)),
    //         ];
    //     }
        
    //     // Gunakan chunk insert agar aman terhadap memory jika suatu saat limit ditambah
    //     foreach (array_chunk($users, 50) as $chunk) {
    //         User::insert($chunk);
    //     }

    //     // Ambil semua ID user untuk relasi Laporan (kecuali superadmin/admin)
    //     $userIds = User::where('role', 'user')->pluck('id')->toArray();

    //     // ==========================================
    //     // 4. Generate 250 Laporan
    //     // ==========================================
    //     $laporans = [];
    //     $statusOptions = ['pending', 'validasi', 'selesai'];
        
    //     for ($i = 0; $i < 250; $i++) {
    //         $jenis = rand(0, 1) ? 'hilang' : 'ditemukan';
    //         $namaBarang = $jenis === 'hilang' ? $namaBarangHilang[array_rand($namaBarangHilang)] : $namaBarangDitemukan[array_rand($namaBarangDitemukan)];
    //         $tanggalKejadian = Carbon::now()->subDays(rand(1, 40));
    //         $tanggalUpload = $tanggalKejadian->copy()->addHours(rand(1, 72));

    //         $laporans[] = [
    //             'id_user' => $userIds[array_rand($userIds)],
    //             'jenis_laporan' => $jenis,
    //             'nama_barang' => $namaBarang . ' #' . rand(1, 500),
    //             'kategori' => $kategoriBarang[array_rand($kategoriBarang)],
    //             'deskripsi' => $deskripsi[array_rand($deskripsi)],
    //             'tanggal_kejadian' => $tanggalKejadian->format('Y-m-d'),
    //             'foto' => null, // Biarkan null karena tidak ada dummy file
    //             'kontak' => '08' . rand(1000000000, 9999999999),
    //             'status' => $statusOptions[array_rand($statusOptions)],
    //             'tanggal_upload' => $tanggalUpload,
    //             'created_at' => $tanggalUpload,
    //             'updated_at' => $tanggalUpload,
    //         ];
    //     }

    //     foreach (array_chunk($laporans, 50) as $chunk) {
    //         Laporan::insert($chunk);
    //     }

    //     // ==========================================
    //     // 5. Generate 400 Log Aktivitas
    //     // ==========================================
    //     $logs = [];
    //     $aktivitasOptions = ['Membuat Laporan', 'Ubah Status Laporan', 'Login Sistem', 'Update Profil', 'Hapus Laporan', 'Validasi Barang'];
        
    //     for ($i = 0; $i < 400; $i++) {
    //         // Ambil id user random
    //         $randomUserId = $userIds[array_rand($userIds)];
    //         // Karena kita butuh nama pengguna untuk log, kita ambil dari nama user yang disisipkan
    //         // Untuk efisiensi seeder, kita set nama statik saja atau string acak, tapi agar logis:
    //         $waktu = Carbon::now()->subDays(rand(0, 30))->subHours(rand(0, 23));
            
    //         $logs[] = [
    //             'id_user' => $randomUserId,
    //             'pengguna' => 'User ID ' . $randomUserId, // Fallback jika tidak query
    //             'aktivitas' => $aktivitasOptions[array_rand($aktivitasOptions)],
    //             'waktu' => $waktu,
    //             'detail_aktivitas' => 'Melakukan aktivitas ' . $aktivitasOptions[array_rand($aktivitasOptions)] . ' di dalam sistem.',
    //             'created_at' => $waktu,
    //             'updated_at' => $waktu,
    //         ];
    //     }

    //     foreach (array_chunk($logs, 100) as $chunk) {
    //         LogAktivitas::insert($chunk);
    //     }
    // }
    }
}
    