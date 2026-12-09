<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');

        DB::table('portal_settings')->insert([
            'show_academic_stats' => true,
            'show_visitor_stats' => true,
            'visitor_count_total' => 14820,
            'visitor_count_today' => 184,
            'tahun_akademik_aktif' => '2026/2027',
            'semester_aktif' => 'Ganjil',
            'hero_judul' => 'Kampus STIT Darul Ilmi Tasikmalaya',
            'hero_subjudul' => 'Mencetak Pendidik & Cendekiawan Muslim Berintegritas, Adaptif, dan Berwawasan Global di Priangan Timur',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $ftkId = DB::table('faculties')->insertGetId([
            'kode' => 'FTK',
            'nama' => 'Fakultas Tarbiyah dan Keguruan',
            'dekan' => 'Dr. H. Ahmad Fauzi, M.Pd.I.',
            'deskripsi' => 'Mengelola program studi pendidikan Islam dan keguruan.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $febiId = DB::table('faculties')->insertGetId([
            'kode' => 'FEBI',
            'nama' => 'Fakultas Ekonomi dan Syariah Islam',
            'dekan' => 'Dr. Hj. Siti Maryam, M.E.Sy.',
            'deskripsi' => 'Mengembangkan keilmuan hukum ekonomi syariah.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $paiId = DB::table('study_programs')->insertGetId([
            'faculty_id' => $ftkId,
            'kode' => 'PAI',
            'nama' => 'Pendidikan Agama Islam',
            'jenjang' => 'S1',
            'akreditasi' => 'Unggul',
            'kaprodi' => 'Dr. Cecep Hidayat, M.Ag.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $pgmiId = DB::table('study_programs')->insertGetId([
            'faculty_id' => $ftkId,
            'kode' => 'PGMI',
            'nama' => 'Pendidikan Guru Madrasah Ibtidaiyah',
            'jenjang' => 'S1',
            'akreditasi' => 'Baik Sekali',
            'kaprodi' => 'Neng Laila Sari, M.Pd.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $hesId = DB::table('study_programs')->insertGetId([
            'faculty_id' => $febiId,
            'kode' => 'HES',
            'nama' => 'Hukum Ekonomi Syariah',
            'jenjang' => 'S1',
            'akreditasi' => 'Baik',
            'kaprodi' => 'H. Yusuf Mansur, M.H.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Admin
        DB::table('users')->insert([
            'username' => 'admin.siakad',
            'identifier' => 'ADM-001',
            'email' => 'admin@stitdarulilmi.ac.id',
            'password' => $password,
            'nama_lengkap' => 'H. Ridwan Kamiluddin, S.Kom., M.T.',
            'role' => 'admin',
            'foto_profil' => 'assets/logo.png',
            'nik' => '3278011205850001',
            'no_kk' => '3278011205850099',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Tasikmalaya',
            'tanggal_lahir' => '1985-05-12',
            'nama_ibu_kandung' => 'Hj. Aminah Nurhasanah',
            'no_hp' => '081221004501',
            'status' => 'Aktif',
            'alamat_jalan' => 'Jl. KH. Tubagus Abdullah No. 45',
            'desa_kelurahan' => 'Sukamanah',
            'kecamatan' => 'Cipedes',
            'kabupaten_kota' => 'Kota Tasikmalaya',
            'provinsi' => 'Jawa Barat',
            'kode_pos' => '46131',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Operator Prodi / Fakultas
        DB::table('users')->insert([
            'username' => 'operator.ftk',
            'identifier' => 'OPR-FTK-01',
            'email' => 'operator.ftk@stitdarulilmi.ac.id',
            'password' => $password,
            'nama_lengkap' => 'Rina Marlina, S.Pd.',
            'role' => 'operator',
            'faculty_id' => $ftkId,
            'jenis_kelamin' => 'P',
            'status' => 'Aktif',
            'kabupaten_kota' => 'Kabupaten Ciamis',
            'provinsi' => 'Jawa Barat',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Dosen
        $dosenId = DB::table('users')->insertGetId([
            'username' => 'cecep.hidayat',
            'identifier' => '0415088201',
            'email' => 'cecep.hidayat@stitdarulilmi.ac.id',
            'password' => $password,
            'nama_lengkap' => 'Dr. Cecep Hidayat, M.Ag.',
            'role' => 'dosen',
            'study_program_id' => $paiId,
            'jabatan_fungsional' => 'Lektor Kepala',
            'nik' => '3206121508820004',
            'no_kk' => '3206121508820021',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Tasikmalaya',
            'tanggal_lahir' => '1982-08-15',
            'nama_ibu_kandung' => 'Hj. Euis Fatimah',
            'no_hp' => '081320987611',
            'status' => 'Aktif',
            'alamat_jalan' => 'Jl. Pesantren Cintawana No. 18',
            'desa_kelurahan' => 'Cikunten',
            'kecamatan' => 'Singaparna',
            'kabupaten_kota' => 'Kabupaten Tasikmalaya',
            'provinsi' => 'Jawa Barat',
            'kode_pos' => '46414',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('lecturer_educations')->insert([
            [
                'user_id' => $dosenId,
                'jenjang' => 'S1',
                'nama_kampus' => 'UIN Sunan Gunung Djati Bandung',
                'program_studi' => 'Pendidikan Agama Islam',
                'tahun_lulus' => '2005',
                'alamat_kampus' => 'Jl. A.H. Nasution No. 105, Kota Bandung',
            ],
            [
                'user_id' => $dosenId,
                'jenjang' => 'S2',
                'nama_kampus' => 'UIN Sunan Gunung Djati Bandung',
                'program_studi' => 'Pendidikan Islam',
                'tahun_lulus' => '2009',
                'alamat_kampus' => 'Jl. Cimencrang, Kota Bandung',
            ],
            [
                'user_id' => $dosenId,
                'jenjang' => 'S3',
                'nama_kampus' => 'UIN Syarif Hidayatullah Jakarta',
                'program_studi' => 'Pengkajian Islam',
                'tahun_lulus' => '2016',
                'alamat_kampus' => 'Jl. Ir. H. Juanda No. 95, Ciputat',
            ],
        ]);

        // Mahasiswa
        $mhsId = DB::table('users')->insertGetId([
            'username' => 'ahmad.fauzan',
            'identifier' => '202401001',
            'email' => 'ahmad.fauzan@mhs.stitdarulilmi.ac.id',
            'password' => $password,
            'nama_lengkap' => 'Ahmad Fauzan Al-Ghazali',
            'role' => 'mahasiswa',
            'study_program_id' => $paiId,
            'angkatan' => 2024,
            'dosen_pa_id' => $dosenId,
            'nik' => '3206241104050002',
            'no_kk' => '3206241104050011',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Tasikmalaya',
            'tanggal_lahir' => '2005-04-11',
            'nama_ibu_kandung' => 'Siti Halimah',
            'no_hp' => '085795112233',
            'status' => 'Aktif',
            'alamat_jalan' => 'Kp. Cipasung RT 02 RW 05',
            'desa_kelurahan' => 'Cipakat',
            'kecamatan' => 'Singaparna',
            'kabupaten_kota' => 'Kabupaten Tasikmalaya',
            'provinsi' => 'Jawa Barat',
            'kode_pos' => '46417',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('student_educations')->insert([
            'user_id' => $mhsId,
            'nama_sekolah' => 'MA Negeri 2 Tasikmalaya / PP Cipasung',
            'jurusan' => 'Keagamaan',
            'tahun_lulus' => '2024',
            'alamat_sekolah' => 'Jl. Raya Cipasung, Singaparna, Kab. Tasikmalaya',
        ]);

        $mk1 = DB::table('courses')->insertGetId([
            'study_program_id' => $paiId,
            'kode' => 'PAI101',
            'nama' => 'Ulumul Qur’an dan Tafsir Tarbawi',
            'sks' => 3,
            'semester_paket' => 1,
            'jenis' => 'Wajib',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $sch1 = DB::table('schedules')->insertGetId([
            'course_id' => $mk1,
            'study_program_id' => $paiId,
            'lecturer_id' => $dosenId,
            'tahun_akademik' => '2026/2027',
            'semester_tipe' => 'Ganjil',
            'kelas' => 'PAI-A',
            'hari' => 'Senin',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:30:00',
            'ruangan' => 'Gedung A - R.201',
            'kuota' => 40,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $krsId = DB::table('krs')->insertGetId([
            'student_id' => $mhsId,
            'tahun_akademik' => '2026/2027',
            'semester_tipe' => 'Ganjil',
            'semester_ke' => 5,
            'status_pa' => 'Disetujui',
            'status_prodi' => 'Disetujui',
            'total_sks' => 3,
            'tanggal_pengajuan' => now()->toDateString(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('krs_items')->insert([
            'krs_id' => $krsId,
            'schedule_id' => $sch1,
            'course_id' => $mk1,
            'sks' => 3,
            'nilai_angka' => 88.00,
            'nilai_huruf' => 'A',
            'bobot' => 4.00,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('ukt_bills')->insert([
            'student_id' => $mhsId,
            'kode_tagihan' => 'UKT-20261-01001',
            'tahun_akademik' => '2026/2027',
            'semester_tipe' => 'Ganjil',
            'nominal' => 2250000,
            'status' => 'Lunas',
            'tanggal_bayar' => now()->toDateString(),
            'metode_pembayaran' => 'Virtual Account BSI',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('articles')->insert([
            'judul' => 'Wisuda Sarjana Angkatan XIV STIT Darul Ilmi Tasikmalaya',
            'ringkasan' => 'Rapat Senat Terbuka dalam rangka Wisuda Sarjana S1 berlangsung khidmat di Aula Utama Kampus.',
            'konten' => 'STIT Darul Ilmi Tasikmalaya kembali menggelar Rapat Senat Terbuka Wisuda Sarjana S1 Angkatan XIV.',
            'kategori' => 'Berita Kampus',
            'penulis' => 'Humas STIT Darul Ilmi',
            'tanggal_publikasi' => now()->toDateString(),
            'published' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('library_items')->insert([
            [
                'kode_katalog' => 'LIB-PAI-001',
                'judul' => 'Tafsir Tarbawi: Kajian Ayat-Ayat Pendidikan dalam Al-Qur’an',
                'penulis' => 'Dr. Cecep Hidayat, M.Ag.',
                'penerbit' => 'Darul Ilmi Press Tasikmalaya',
                'tahun_terbit' => 2025,
                'kategori' => 'Buku Ajar',
                'study_program_id' => $paiId,
                'isbn_issn' => '978-623-8104-12-3',
                'jumlah_halaman' => 248,
                'abstrak' => 'Buku ajar komprehensif untuk mata kuliah Ulumul Qur’an dan Tafsir Tarbawi.',
                'isi_ringkas' => 'BAB I: Hakikat Ilmu dalam QS. Al-Alaq\nBAB II: Pendidikan Luqman Al-Hakim',
                'total_dibaca' => 142,
                'diunggah_oleh' => 'Dr. Cecep Hidayat, M.Ag.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_katalog' => 'LIB-KK-002',
                'judul' => 'Ta’lim al-Muta’allim Thariq al-Ta’allum (Edisi Digital & Syarah)',
                'penulis' => 'Syaikh Burhanuddin Az-Zarnuji',
                'penerbit' => 'Perpustakaan Klasik Pesantren',
                'tahun_terbit' => 2023,
                'kategori' => 'Kitab Kuning Digital',
                'study_program_id' => null,
                'isbn_issn' => 'KITAB-KLASIK-002',
                'jumlah_halaman' => 112,
                'abstrak' => 'Naskah digital kitab klasik etika menuntut ilmu lengkap dengan terjemah Indonesia.',
                'isi_ringkas' => 'Fashal 1: Hakikat Ilmu dan Keutamaannya\nFashal 2: Niat dalam Menuntut Ilmu',
                'total_dibaca' => 289,
                'diunggah_oleh' => 'Admin Perpustakaan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
