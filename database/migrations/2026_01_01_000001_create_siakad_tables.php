<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portal_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('show_academic_stats')->default(true);
            $table->boolean('show_visitor_stats')->default(true);
            $table->unsignedBigInteger('visitor_count_total')->default(14820);
            $table->unsignedInteger('visitor_count_today')->default(184);
            $table->string('tahun_akademik_aktif', 20)->default('2026/2027');
            $table->enum('semester_aktif', ['Ganjil', 'Genap'])->default('Ganjil');
            $table->string('hero_judul')->default('Kampus STIT Darul Ilmi Tasikmalaya');
            $table->text('hero_subjudul')->nullable();
            $table->timestamps();
        });

        Schema::create('faculties', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();
            $table->string('nama');
            $table->string('dekan')->nullable();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('study_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_id')->constrained('faculties')->cascadeOnDelete();
            $table->string('kode', 20)->unique();
            $table->string('nama');
            $table->enum('jenjang', ['D3', 'S1', 'S2'])->default('S1');
            $table->string('akreditasi', 30)->default('Baik Sekali');
            $table->string('kaprodi')->nullable();
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username', 80)->unique();
            $table->string('identifier', 50)->unique()->comment('NIM / NIDN / NIP');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('nama_lengkap');
            $table->enum('role', ['admin', 'operator', 'dosen', 'mahasiswa'])->default('mahasiswa');
            $table->string('foto_profil')->nullable();
            $table->string('nik', 20)->nullable();
            $table->string('no_kk', 20)->nullable();
            $table->enum('jenis_kelamin', ['L', 'P'])->default('L');
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('nama_ibu_kandung')->nullable();
            $table->string('no_hp', 25)->nullable();
            $table->enum('status', ['Aktif', 'Cuti', 'Lulus', 'Non-Aktif'])->default('Aktif');

            // Alamat berjenjang
            $table->string('alamat_jalan')->nullable();
            $table->string('desa_kelurahan', 100)->nullable();
            $table->string('kecamatan', 100)->nullable();
            $table->string('kabupaten_kota', 100)->nullable();
            $table->string('provinsi', 100)->default('Jawa Barat');
            $table->string('kode_pos', 10)->nullable();

            // Relasi akademik
            $table->foreignId('faculty_id')->nullable()->constrained('faculties')->nullOnDelete();
            $table->foreignId('study_program_id')->nullable()->constrained('study_programs')->nullOnDelete();
            $table->year('angkatan')->nullable();
            $table->foreignId('dosen_pa_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('jabatan_fungsional', 100)->nullable();

            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('student_educations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nama_sekolah');
            $table->string('jurusan', 100)->nullable();
            $table->string('tahun_lulus', 10)->nullable();
            $table->text('alamat_sekolah')->nullable();
            $table->timestamps();
        });

        Schema::create('lecturer_educations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('jenjang', ['S1', 'S2', 'S3']);
            $table->string('nama_kampus');
            $table->string('program_studi');
            $table->string('tahun_lulus', 10)->nullable();
            $table->text('alamat_kampus')->nullable();
            $table->timestamps();
        });

        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_program_id')->constrained('study_programs')->cascadeOnDelete();
            $table->string('kode', 25)->unique();
            $table->string('nama');
            $table->unsignedTinyInteger('sks')->default(3);
            $table->unsignedTinyInteger('semester_paket')->default(1);
            $table->enum('jenis', ['Wajib', 'Pilihan'])->default('Wajib');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->foreignId('study_program_id')->constrained('study_programs')->cascadeOnDelete();
            $table->foreignId('lecturer_id')->constrained('users')->cascadeOnDelete();
            $table->string('tahun_akademik', 20);
            $table->enum('semester_tipe', ['Ganjil', 'Genap']);
            $table->string('kelas', 20)->default('A');
            $table->enum('hari', ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']);
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('ruangan', 80);
            $table->unsignedSmallInteger('kuota')->default(40);
            $table->timestamps();
        });

        Schema::create('krs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->string('tahun_akademik', 20);
            $table->enum('semester_tipe', ['Ganjil', 'Genap']);
            $table->unsignedTinyInteger('semester_ke')->default(1);
            $table->enum('status_pa', ['Menunggu', 'Disetujui', 'Ditolak'])->default('Menunggu');
            $table->enum('status_prodi', ['Menunggu', 'Disetujui', 'Ditolak'])->default('Menunggu');
            $table->text('catatan_pa')->nullable();
            $table->text('catatan_prodi')->nullable();
            $table->unsignedSmallInteger('total_sks')->default(0);
            $table->date('tanggal_pengajuan')->nullable();
            $table->timestamps();

            // 1 KRS per semester (maksimal 2 KRS per tahun akademik: Ganjil & Genap)
            $table->unique(['student_id', 'tahun_akademik', 'semester_tipe'], 'unique_student_semester_krs');
        });

        Schema::create('krs_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('krs_id')->constrained('krs')->cascadeOnDelete();
            $table->foreignId('schedule_id')->constrained('schedules')->cascadeOnDelete();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->unsignedTinyInteger('sks');
            $table->decimal('nilai_angka', 5, 2)->nullable();
            $table->string('nilai_huruf', 3)->nullable();
            $table->decimal('bobot', 3, 2)->nullable();
            $table->text('catatan_dosen')->nullable();
            $table->timestamps();

            $table->unique(['krs_id', 'schedule_id'], 'unique_krs_schedule');
        });

        Schema::create('ukt_bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->string('kode_tagihan', 40)->unique();
            $table->string('tahun_akademik', 20);
            $table->enum('semester_tipe', ['Ganjil', 'Genap']);
            $table->unsignedBigInteger('nominal');
            $table->enum('status', ['Belum Lunas', 'Cicilan', 'Lunas'])->default('Belum Lunas');
            $table->date('tanggal_bayar')->nullable();
            $table->string('metode_pembayaran', 100)->nullable();
            $table->timestamps();
        });

        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('ringkasan');
            $table->longText('konten');
            $table->enum('kategori', ['Berita Kampus', 'Akademik', 'Pengabdian', 'Kemahasiswaan'])->default('Berita Kampus');
            $table->string('penulis', 120)->default('Humas STIT Darul Ilmi');
            $table->date('tanggal_publikasi');
            $table->string('gambar')->nullable();
            $table->boolean('published')->default(true);
            $table->timestamps();
        });

        Schema::create('library_items', function (Blueprint $table) {
            $table->id();
            $table->string('kode_katalog', 40)->unique();
            $table->string('judul');
            $table->string('penulis');
            $table->string('penerbit')->nullable();
            $table->year('tahun_terbit')->default(2026);
            $table->enum('kategori', ['Buku Ajar', 'Jurnal Ilmiah', 'Skripsi & Tesis', 'Kitab Kuning Digital', 'Modul Kuliah']);
            $table->foreignId('study_program_id')->nullable()->constrained('study_programs')->nullOnDelete();
            $table->string('isbn_issn', 60)->nullable();
            $table->unsignedSmallInteger('jumlah_halaman')->default(100);
            $table->text('abstrak')->nullable();
            $table->longText('isi_ringkas')->nullable();
            $table->string('file_path')->nullable();
            $table->unsignedInteger('total_dibaca')->default(0);
            $table->string('diunggah_oleh')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('library_items');
        Schema::dropIfExists('articles');
        Schema::dropIfExists('ukt_bills');
        Schema::dropIfExists('krs_items');
        Schema::dropIfExists('krs');
        Schema::dropIfExists('schedules');
        Schema::dropIfExists('courses');
        Schema::dropIfExists('lecturer_educations');
        Schema::dropIfExists('student_educations');
        Schema::dropIfExists('users');
        Schema::dropIfExists('study_programs');
        Schema::dropIfExists('faculties');
        Schema::dropIfExists('portal_settings');
    }
};
