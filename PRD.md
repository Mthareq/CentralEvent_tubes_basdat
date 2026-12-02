# Product Requirements Document (PRD): CentralEvent

## 1. Ringkasan Produk
**CentralEvent** (*Integrasi Data Jobdesk Kepanitiaan Menggunakan Sistem Manajemen Basis Data*) adalah sistem informasi manajemen kepanitiaan berbasis basis data relasional yang dirancang untuk mengelola operasional satu kegiatan (*single-event system*). Sistem ini menyatukan pembagian tugas (*jobdesk*), penugasan anggota, pengajuan kebutuhan logistik, pengelolaan stok inventaris, serta pencatatan riwayat perubahan dalam satu sumber data terpusat.

### Tujuan Utama
* **Transparansi Lintas Divisi:** Seluruh panitia dapat memantau progres *jobdesk* dan kebutuhan kegiatan secara terbuka.
* **Kontrol Akses Terstruktur:** Hak untuk menambah, mengubah, dan menyetujui data dibatasi sesuai peran dan tanggung jawab masing-masing pengguna.
* **Akuntabilitas Operasional:** Setiap *jobdesk* terikat pada satu divisi pemilik dan dapat didelegasikan secara spesifik ke satu atau beberapa anggota, lengkap dengan jejak riwayat perubahan (*audit trail*).

### Batasan Ruang Lingkup (*Scope*)
* **Arsitektur Single-Event:** Sistem dirancang khusus untuk mengelola satu kegiatan kepanitiaan per instansi basis data, sehingga tidak memerlukan entitas atau tabel kegiatan terpisah.

---

## 2. Peran Pengguna & Hak Akses (*Role-Based Access Control*)
Sistem membagi hak akses berdasarkan peran global (`role_global` pada tabel `users`) dan jabatan struktural di dalam divisi (`jabatan` pada tabel `anggota_divisi`).

| Peran / Jabatan | Cakupan Akses Utama | Hak Baca (*Read*) | Hak Tulis & Ubah (*Create/Update*) |
| :--- | :--- | :--- | :--- |
| **Admin** (`role_global`) | Konfigurasi sistem, manajemen akun, dan struktur divisi | Seluruh data sistem | Mengelola akun pengguna (`aktif`/`nonaktif`), divisi, keanggotaan divisi, dan master status |
| **Ketua** (`role_global`) | Pengawasan menyeluruh jalannya kepanitiaan | Seluruh *jobdesk*, permintaan barang, inventaris, dan riwayat aktivitas | Membuat/mengubah *jobdesk* lintas divisi serta memantau dan menyetujui alur kerja utama |
| **Koordinator Divisi** (`jabatan`) | Pengelolaan operasional di divisi terkait | Seluruh *jobdesk* dan permintaan barang kepanitiaan | Membuat/memperbarui *jobdesk* divisinya, menugaskan anggota, serta mengajukan permintaan barang divisi |
| **Anggota** (`role_global` / `jabatan`) | Pelaksanaan tugas individu dan pemantauan progres | Seluruh daftar *jobdesk* dan status permintaan barang | Memperbarui progres/status *jobdesk* yang ditugaskan kepadanya sesuai batasan wewenang |

---

## 3. Kebutuhan Fungsional (*Functional Requirements*)

### FR-01: Manajemen Pengguna & Keanggotaan Divisi
* **Registrasi & Status Akun:** Sistem menyimpan profil panitia (`nama`, `email` unik, `password` terenkripsi, `role_global`, dan `status_akun`). Hanya akun berstatus `aktif` yang dapat mengakses sistem.
* **Struktur Divisi:** Sistem menyimpan daftar divisi kepanitiaan beserta deskripsi tugas pokoknya.
* **Keanggotaan Fleksibel:** Melalui entitas penghubung `anggota_divisi`, satu pengguna dapat tergabung dalam satu atau lebih divisi sekaligus dengan peran `koordinator` atau `anggota` serta tanggal bergabung masing-masing.

### FR-02: Manajemen Jobdesk & Penugasan Individu
* **Kepemilikan Tunggal Divisi:** Setiap *jobdesk* wajib dimiliki oleh tepat satu divisi (`id_divisi`), mencatat pembuatnya (`id_pembuat`), memiliki tingkat `prioritas` (`rendah`, `sedang`, `tinggi`), `deadline`, dan `tanggal_dibuat`.
* **Pelacakan Status Pekerjaan:** Setiap *jobdesk* terhubung ke master `status_jobdesk` (contoh: *Belum dimulai*, *Sedang dikerjakan*, *Tertunda*, *Selesai*).
* **Delegasi Multi-Anggota:** Satu *jobdesk* dapat didelegasikan kepada satu atau beberapa anggota secara individu melalui tabel `penugasan` dengan peran spesifik (`koordinator` atau `pelaksana`) serta waktu penugasan.

### FR-03: Manajemen Permintaan Barang & Inventaris Logistik
* **Pengajuan Kebutuhan Divisi:** Divisi dapat mengajukan `permintaan_barang` yang mencatat divisi pemohon, pembuat pengajuan, waktu permintaan, catatan tambahan, dan status pemrosesan.
* **Rincian Item & Integrasi Inventaris:** Setiap pengajuan dapat memuat banyak item pada `detail_permintaan` (`nama_barang`, `jumlah`, `satuan`, `catatan`).
* **Dukungan Barang Baru (Non-Inventaris):** Kolom `id_inventaris` pada `detail_permintaan` bersifat opsional (*nullable*) agar divisi tetap dapat mengajukan barang yang belum tersedia di daftar `inventaris` logistik.
* **Pengelolaan Stok Logistik:** Divisi logistik mengelola daftar `inventaris` mencakup `nama_barang`, `stok`, `satuan`, dan `kondisi` (`baik` atau `rusak`).
* **Alur Status Permintaan:** Setiap pengajuan dipantau menggunakan `status_permintaan` (contoh: *Menunggu*, *Diproses*, *Terpenuhi*, *Ditolak*).

### FR-04: Pencatatan Riwayat Aktivitas (*Audit Trail*)
* **Log Perubahan Otomatis:** Sistem mencatat setiap aksi perubahan penting ke dalam tabel `riwayat_aktivitas` yang memuat pelaku (`id_user`), jenis `aktivitas`, `nilai_lama`, `nilai_baru`, dan `waktu_aktivitas`.
* **Keterkaitan Entitas Tunggal:** Setiap catatan riwayat wajib merujuk secara eksklusif ke salah satu entitas target, yaitu `id_jobdesk` atau `id_permintaan` (salah satu bernilai terisi dan yang lainnya `NULL`).

---

## 4. Arsitektur Basis Data (11 Entitas Utama)

Basis data **CentralEvent** dibangun di atas 11 tabel relasional yang saling terintegrasi:

| No | Nama Tabel | Primary Key | Foreign Key | Peran dalam Sistem |
| :--- | :--- | :--- | :--- | :--- |
| 1 | `users` | `id_user` | — | Menyimpan akun, kredensial, peran global, dan status aktif panitia |
| 2 | `divisi` | `id_divisi` | — | Master data divisi kepanitiaan |
| 3 | `anggota_divisi` | `id_anggota_divisi` | `id_user`, `id_divisi` | Relasi *many-to-many* keanggotaan pengguna pada divisi |
| 4 | `jobdesk` | `id_jobdesk` | `id_divisi`, `id_pembuat`, `id_status` | Daftar pekerjaan milik divisi beserta prioritas dan tenggat waktu |
| 5 | `penugasan` | `id_penugasan` | `id_jobdesk`, `id_user` | Distribusi tanggung jawab *jobdesk* ke individu panitia |
| 6 | `status_jobdesk` | `id_status` | — | Referensi kategori progres pekerjaan |
| 7 | `permintaan_barang` | `id_permintaan` | `id_divisi`, `id_pembuat`, `id_status_permintaan` | Header pengajuan logistik dari tiap divisi |
| 8 | `detail_permintaan` | `id_detail` | `id_permintaan`, `id_inventaris` (NULL) | Rincian item barang pada setiap pengajuan |
| 9 | `inventaris` | `id_inventaris` | — | Data stok dan kondisi barang milik logistik |
| 10 | `status_permintaan` | `id_status_peminjaman` | — | Referensi tahapan persetujuan/pemenuhan barang |
| 11 | `riwayat_aktivitas` | `id_riwayat` | `id_user`, `id_jobdesk` (NULL), `id_permintaan` (NULL) | Log historis perubahan data *jobdesk* maupun permintaan barang |

---

## 5. Kebutuhan Non-Fungsional (*Non-Functional Requirements*)
* **Integritas Referensial:** Seluruh relasi antar tabel menggunakan *Foreign Key* yang konsisten untuk mencegah data yatim (*orphan records*), termasuk pembatasan *check constraint* pada `riwayat_aktivitas` agar hanya merujuk pada `jobdesk` atau `permintaan_barang` dalam satu baris log.
* **Keamanan Kredensial:** Kata sandi wajib disimpan dalam bentuk terenkripsi (*hashing*). *(Catatan teknis implementasi: disarankan menyesuaikan panjang kolom `password` pada tabel `users` menjadi minimal `VARCHAR(255)` agar menampung hasil hash modern seperti bcrypt/Argon2 dengan aman).*
* **Konsistensi Tampilan & Bahasa:** Antarmuka pengguna menggunakan terminologi yang selaras dengan entitas basis data (Divisi, Jobdesk, Penugasan, Permintaan Barang, Inventaris) agar mudah dipahami panitia.

---

## 6. Kriteria Penerimaan (*Acceptance Criteria*)
1. **Visibilitas vs Otorisasi:** Pengguna dengan peran `anggota` dapat melihat seluruh daftar *jobdesk* dari semua divisi, namun sistem menolak upaya penambahan atau pengubahan *jobdesk* divisi lain yang bukan wewenangnya.
2. **Multi-Penugasan:** Satu *jobdesk* (misalnya *"Menyiapkan perlengkapan seminar"* milik divisi Logistik) berhasil ditugaskan kepada tiga anggota berbeda dengan peran masing-masing.
3. **Permintaan Barang Non-Stok:** Divisi berhasil menyimpan `detail_permintaan` untuk barang baru yang belum ada di tabel `inventaris` (`id_inventaris = NULL`) tanpa galat relasi.
4. **Pencatatan Audit Otomatis:** Setiap perubahan status atau detail pada `jobdesk` maupun `permintaan_barang` secara otomatis menambahkan satu entri baru pada `riwayat_aktivitas` dengan `nilai_lama`, `nilai_baru`, dan cap waktu yang akurat.