# Product Requirements Document (PRD)
## SKENFO — Platform E-Learning SMKN 4 Bojonegoro

**Versi Dokumen:** 1.0  
**Tanggal:** 2 Desember 2026  
**Target Sekolah:** SMKN 4 Bojonegoro  

---

## 1. Ringkasan Produk
**SKENFO** adalah sistem pembelajaran daring (*E-Learning*) terintegrasi untuk SMKN 4 Bojonegoro yang menghubungkan pengelolaan administrasi akademik (**Admin TU**), kegiatan belajar mengajar (**Guru**), dan aktivitas pengerjaan materi serta tugas (**Siswa**).

### Tujuan Utama
- Menyederhanakan pengelolaan akun guru, siswa, kelas, dan plotting mata pelajaran oleh Admin TU.
- Memudahkan guru membagikan materi, membuat tugas berbatas waktu, memantau pengumpulan, dan melakukan penilaian secara terstruktur.
- Memberikan pengalaman belajar yang fokus bagi siswa untuk mengakses materi kelasnya, mengerjakan tugas sebelum tenggat waktu, serta memantau nilai dan catatan guru.

---

## 2. Peran Pengguna & Hak Akses (RBAC)

| Peran | Ruang Lingkup Akses | Pembatasan Utama |
| :--- | :--- | :--- |
| **Admin TU** | Dashboard Admin TU, Manajemen Pengguna (Tambah/Edit/Reset Password/Hapus), Manajemen Kelas, Plotting Siswa, Plotting Guru & Mapel. | Tidak mengakses materi, tugas, atau penilaian kelas. |
| **Guru** | Dashboard Guru, Kelas Saya, Detail Kelas, Bagikan Materi, Buat Tugas, Monitoring Pengumpulan, Penilaian (3 Tahap), Notifikasi pengumpulan siswa. | Hanya dapat mengakses kelas, mata pelajaran, tugas, dan siswa sesuai hasil plotting dirinya. |
| **Siswa** | Dashboard Siswa, Tugas Baru, Detail & Kerjakan Tugas, Riwayat Tugas, Notifikasi materi/tugas baru. | Hanya dapat melihat materi dan tugas dari kelasnya sendiri; tidak dapat mengumpulkan tugas yang melewati deadline. |

---

## 3. Alur Pengguna & Kebutuhan Fungsional

### 3.1. Halaman Publik & Autentikasi
1. **Landing Page**
   - Menampilkan informasi singkat SKENFO SMKN 4 Bojonegoro dan tombol masuk ke halaman Login.
2. **Login SKENFO**
   - Autentikasi menggunakan Username / NIS / NIP dan Password.
   - Mengarahkan pengguna ke dashboard sesuai perannya (Admin TU, Guru, atau Siswa).

### 3.2. Modul Admin TU
1. **Dashboard Admin TU**
   - Ringkasan 3 metrik utama: Total Guru, Total Siswa, Total Kelas Aktif.
   - Tabel pengguna terbaru (Nama, Username, Role dengan badge Guru/Siswa, Tanggal Dibuat) dan tombol *Lihat Semua*, serta ringkasan aktivitas terbaru.
2. **Manajemen Pengguna**
   - Pencarian berdasarkan nama/username, filter role (Guru/Siswa) dan status akun.
   - Tabel pengguna (No, Nama Lengkap, NIS/NIP/Username, Role, Kelas khusus siswa, Status, Dropdown Aksi: Detail, Edit, Reset Password, Hapus) beserta pagination.
3. **Tambah & Edit Pengguna**
   - Input: Nama Lengkap, Username, NIS/NIP, Password, Konfirmasi Password, Role (Guru/Siswa).
   - Pilihan kelas muncul otomatis hanya jika role **Siswa** dipilih; guru tidak memilih kelas di form ini.
   - Validasi input wajib dan pesan kesalahan visual.
4. **Manajemen Kelas**
   - Pencarian nama kelas, filter tingkat (`X`, `XI`, `XII`), tambah/edit/hapus/detail kelas (Nama Kelas, Tingkat, Tahun Ajaran, Status Aktif).
5. **Plotting Siswa**
   - Tata letak dua panel: Panel kiri pemilihan Tingkat & Kelas beserta jumlah siswa; Panel kanan daftar siswa dengan pencarian, checkbox multi-pilih, status penempatan, tombol *Tambahkan ke Kelas* & *Simpan Perubahan*.
   - Tabel siswa yang sudah tergabung dalam kelas terpilih di bagian bawah.
6. **Plotting Guru & Mapel**
   - Form penugasan: Pilih Tingkat, Kelas, Guru, dan Mata Pelajaran + tombol *Tambah Penugasan*.
   - Mendukung 1 guru mengajar lebih dari 1 kelas dan mata pelajaran.
   - Tabel penugasan dengan pencarian guru/mapel, filter kelas, serta aksi edit dan hapus.

### 3.3. Modul Guru
1. **Dashboard Guru**
   - Sapaan, tanggal hari ini, profil guru, dan ikon notifikasi pengumpulan tugas siswa.
   - 2 kartu statistik: Jumlah Kelas yang Diajar dan Tugas Menunggu Penilaian.
   - Daftar kelas yang diajar (tombol *Lihat Kelas*) dan daftar tugas yang menunggu koreksi.
2. **Kelas Saya & Detail Kelas**
   - Pencarian kelas dan filter mata pelajaran (khusus kelas yang diajar).
   - Detail Kelas memiliki 3 tab navigasi: **Daftar Siswa**, **Materi**, dan **Tugas** beserta tombol tambah materi/tugas dan monitoring.
3. **Bagikan Materi (Tambah Materi)**
   - Form lebar nyaman dengan info guru pengunggah, pilihan kelas tujuan (otomatis mengisi Mata Pelajaran sesuai plotting), Judul Materi, Deskripsi/Isi, Lampiran File (PDF/DOCX/PPTX) dengan pratinjau, Link Materi opsional, serta tombol *Simpan sebagai Draft* dan *Publikasikan Materi*.
4. **Buat Tugas Baru**
   - Pilihan kelas tujuan & mata pelajaran otomatis, Judul Tugas, Instruksi Tugas, Tanggal Deadline & Jam Deadline, Lampiran File, Link Referensi/Google Form opsional.
   - Menampilkan panel **Ringkasan Tugas** beserta informasi distribusi ke dashboard siswa sebelum dipublikasikan, dengan tombol *Simpan Draft* dan *Publikasikan Tugas*.
5. **Monitoring Pengumpulan Tugas**
   - Breadcrumb `Dashboard > Materi & Tugas > Monitoring`, info tugas & deadline, 3 statistik (Total Siswa, Sudah Mengumpulkan, Belum Mengumpulkan).
   - Pencarian siswa, filter status pengumpulan, serta tabel pengumpulan dengan badge status dan menu aksi (*Lihat Jawaban*, *Buka Lampiran*, *Lihat Detail*).
6. **Penilaian Tugas (Alur 3 Tahap)**
   - **Tahap 1 — Pilih Kelas:** Daftar kelas tanggung jawab guru dengan jumlah siswa, tugas, dan pengumpulan menunggu penilaian.
   - **Tahap 2 — Daftar Tugas Kelas:** Breadcrumb `Penilaian > Nama Kelas`, tabel tugas kelas terkait dengan pencarian, filter status (*Menunggu Penilaian* / *Selesai Dinilai*), dan tombol *Lihat Daftar Siswa*.
   - **Tahap 3 — Koreksi & Nilai Siswa:** Breadcrumb `Penilaian > Kelas > Tugas`, tabel seluruh siswa kelas dengan status pengumpulan, nilai, dan status penilaian. Tombol *Periksa* hanya tampil bagi siswa yang sudah mengumpulkan dan membuka panel detail jawaban (jawaban teks, link, lampiran, input nilai 0–100, catatan guru, tombol *Simpan Penilaian*).

### 3.4. Modul Siswa
1. **Dashboard Siswa**
   - Sapaan `Halo, [Nama Siswa]`, info kelas siswa, profil, dan ikon notifikasi materi/tugas baru.
   - 3 kartu statistik: Belum Dikerjakan, Terlewat / Deadline, Sudah Dikerjakan.
   - Daftar Materi Terbaru dan Tugas Terbaru khusus untuk kelas siswa tersebut.
2. **Tugas Baru**
   - Menampilkan hanya tugas aktif untuk kelas siswa yang belum dikumpulkan dan belum melewati deadline.
   - Pencarian judul tugas, filter mata pelajaran, pengurutan deadline terdekat, badge deadline yang mudah dibedakan, status *Belum Dikerjakan*, tombol *Kerjakan*, serta tampilan kosong jika belum ada tugas baru.
3. **Detail / Kerjakan Tugas**
   - Breadcrumb `Dashboard > Tugas Baru > Detail Tugas`, info tugas, lampiran guru, link referensi/Google Form, deadline tanggal & jam, serta status pengumpulan.
   - Metode pengumpulan fleksibel: Jawaban Teks, Link Jawaban, dan Upload File Lampiran (dapat dikombinasikan).
   - Tombol *Simpan Draft* dan *Kirim Tugas* dengan modal konfirmasi, lalu menampilkan status *Berhasil Dikumpulkan* beserta waktu kirim.
   - Jika deadline telah lewat, status berubah menjadi *Terlewat* dan form pengiriman terkunci otomatis.
4. **Riwayat Tugas**
   - Dua tab utama: **Sudah Dikerjakan** (menampilkan waktu pengumpulan, status *Menunggu Penilaian* atau nilai + catatan guru) dan **Terlewat / Deadline** (status *Terlewat*).
   - Dilengkapi pencarian tugas, filter mata pelajaran, dan pengurutan tanggal.

---

## 4. Kebutuhan Non-Fungsional & Konsistensi UI
- **Sistem Desain:** Palet warna korporat sekolah (Navy `#0A1931` sebagai warna utama sidebar dan tombol primer, latar `#F6FAFD`, permukaan putih `#FFFFFF`, serta warna semantik lembut untuk status).
- **Tipografi:** `Plus Jakarta Sans` untuk antarmuka dan `Source Code Pro` (`tabular-nums`) untuk NIS/NIP, tanggal, waktu, dan nilai.
- **Responsivitas:** Mendukung tampilan desktop (`1440px`) dan mobile (sidebar drawer responsif dan tabel *scrollable* secara horizontal).
- **Keamanan & Isolasi Data:** Setiap kueri data di backend wajib memfilter berdasarkan `role` dan ID plotting kelas/mata pelajaran pengguna yang sedang login.

---

## 5. Ringkasan Entitas Database
Sistem didukung oleh 9 tabel relasional utama:
1. `users` — Akun pengguna (Admin TU, Guru, Siswa).
2. `classes` — Daftar kelas dan tahun ajaran.
3. `subjects` — Daftar mata pelajaran.
4. `student_classes` — Relasi penempatan siswa ke kelas.
5. `teacher_assignments` — Relasi penugasan guru ke kelas dan mata pelajaran.
6. `materials` — Data materi pembelajaran.
7. `assignments` — Data tugas beserta deadline.
8. `submissions` — Data jawaban siswa, status pengumpulan, nilai, dan catatan guru.
9. `notifications` — Data notifikasi materi/tugas baru (siswa) dan pengumpulan tugas (guru).
