# Design System & Visual Foundation: centralEvent

Dokumen ini berfungsi sebagai **fondasi desain utama (*Design System Blueprint*)** untuk rancangan website **centralEvent** yang akan dibangun. Karena proyek ini masih berada pada tahap awal (belum memiliki halaman jadi), dokumen ini menetapkan standar visual, token warna, tipografi, tata letak dasar, dan perilaku komponen UI agar seluruh antarmuka yang dirancang nantinya konsisten, modern, dan mudah dikembangkan.

---

## 1. Filosofi & Arah Visual (Visual Direction)

* **Nama Produk:** centralEvent
* **Konsep Utama:** Platform pusat pengelolaan dan eksplorasi acara (*event*).
* **Karakter Visual:** *Warm, Structured, Reliable, & Accessible*.
* **Pendekatan Desain:** Menggunakan perpaduan warna biru laut yang tepercaya sebagai jangkar visual, dipadukan dengan latar belakang krem lembut yang hangat agar nyaman dipandang dalam waktu lama, serta aksen kuning keemasan untuk menonjolkan interaksi penting.

---

## 2. Sistem Warna (Color Tokens)

Palet warna dirancang berdasarkan empat warna inti yang dibagi perannya secara tegas antara latar belakang, elemen merek utama, elemen pendukung, dan aksen interaktif.

### A. Palet Inti (Core Palette)

| Token Nama | Kode Hex | Peran Desain | Aturan Penggunaan |
| :--- | :--- | :--- | :--- |
| `--color-primary` | `#22668D` | **Deep Ocean Blue** (Brand Utama) | Digunakan untuk tombol aksi utama (*Primary CTA*), *heading* utama, navigasi aktif, dan elemen identitas merek. |
| `--color-accent` | `#FFCC70` | **Warm Marigold** (Aksen & Sorotan) | Digunakan secara selektif untuk menarik perhatian: *badge* status, indikator notifikasi, bintang rating, atau tombol aksi sekunder yang menonjol. |
| `--color-secondary` | `#8ECDDD` | **Soft Sky Blue** (Pendukung & Permukaan Sekunder) | Digunakan untuk garis tepi (*border*) saat fokus, latar belakang *tag/chip*, ilustrasi pendukung, dan elemen visualisasi data. |
| `--color-bg-canvas` | `#FFFADD` | **Soft Cream** (Latar Belakang Dasar) | Digunakan sebagai warna kanvas utama (*page background*) untuk menciptakan nuansa hangat dan mengurangi silau layar. |

### B. Warna Netral & Fungsional (Supporting Neutrals)

Untuk menjaga keterbacaan teks dan pemisahan lapisan (*layering*) di atas kanvas `#FFFADD`, digunakan warna netral pelengkap berikut:

| Token Nama | Kode Hex | Peran Desain | Aturan Penggunaan |
| :--- | :--- | :--- | :--- |
| `--color-surface` | `#FFFFFF` | **Pure White** (Permukaan Kartu) | Latar belakang kartu konten (*cards*), kolom input formulir, dan kotak dialog (*modals*) agar kontras dengan `#FFFADD`. |
| `--color-text-main` | `#0F172A` | **Deep Slate** (Teks Utama) | Warna standar untuk isi paragraf, judul kartu, dan label penting. |
| `--color-text-muted` | `#475569` | **Muted Slate** (Teks Sekunder) | Warna untuk subjudul, metadata (tanggal/lokasi), dan *placeholder* teks. |
| `--color-border-subtle` | `#E2E8F0` | **Soft Border** | Garis pemisah tipis antar elemen di dalam permukaan putih (`#FFFFFF`). |

---

## 3. Sistem Tipografi (Typography)

Seluruh rancangan antarmuka menggunakan keluarga font **Inter** karena proporsinya yang presisi, keterbacaan tinggi pada ukuran kecil maupun besar, serta dukungan angka tabular (*tabular numbers*) untuk harga tiket dan tanggal.

* **Font Family:** `'Inter', system-ui, -apple-system, sans-serif`

### Skala Tipografi (Type Scale)

| Level Teks | Ukuran (Desktop / Mobile) | Ketebalan (Weight) | Line Height | Letter Spacing | Warna Default |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Display / Hero** | `48px` / `32px` | `700 (Bold)` | `1.15` | `-0.02em` | `#22668D` |
| **Heading 1 (H1)** | `36px` / `28px` | `700 (Bold)` | `1.20` | `-0.015em` | `#22668D` |
| **Heading 2 (H2)** | `24px` / `20px` | `600 (SemiBold)` | `1.30` | `-0.01em` | `#0F172A` |
| **Heading 3 (H3)** | `18px` / `16px` | `600 (SemiBold)` | `1.40` | `0em` | `#0F172A` |
| **Body Regular** | `15px` / `14px` | `400 (Regular)` | `1.60` | `0em` | `#0F172A` |
| **UI Label / Button**| `14px` / `14px` | `600 (SemiBold)` | `1.00` | `0.01em` | Dinamis |
| **Caption / Badge** | `12px` / `12px` | `500 (Medium)` | `1.40` | `0.02em` | `#475569` |

---

## 4. Tata Letak, Grid & Spasi (Layout & Spacing)

Standar kerangka kerja tata letak (*grid*) dan jarak agar semua halaman yang akan dibuat memiliki ritme visual yang seragam:

* **Max Container Width:** `1200px` (terpusat di layar desktop dengan *padding* horizontal `24px`).
* **Sistem Grid:**
  * **Desktop ($\ge 1024\text{px}$):** 12 Kolom, *gutter* (jarak antar kolom) `24px`.
  * **Tablet ($768\text{px} - 1023\text{px}$):** 8 Kolom, *gutter* `20px`.
  * **Mobile ($< 768\text{px}$):** 4 Kolom, *gutter* `16px`.
* **Skala Spasi (Spacing Scale - Kelipatan 4px):**
  * `4px` (`xs`) — Jarak ikon dengan teks.
  * `8px` (`sm`) — Jarak antar elemen kecil di dalam kartu.
  * `16px` (`md`) — *Padding* standar komponen kecil dan jarak antar input form.
  * `24px` (`lg`) — *Padding* internal kartu utama (*card padding*).
  * `48px` (`xl`) — Jarak antar kelompok konten.
  * `80px` (`2xl`) — Jarak vertikal antar *section* utama halaman.

---

## 5. Standar Komponen UI (Component Tokens)

Aturan bentuk, sudut, bayangan, dan interaksi dasar untuk komponen yang akan digunakan saat mulai merancang halaman:

### A. Sudut Membulat (Border Radius)
* **Kartu & Kontainer Besar:** `16px`
* **Tombol & Input Form:** `10px`
* **Badge, Tag & Pill:** `9999px` (bulat penuh)

### B. Elevasi & Bayangan (Elevation)
* **Card Shadow (Default):** `0 4px 20px -2px rgba(34, 102, 141, 0.08)`
* **Card Shadow (Hover):** `0 12px 28px -4px rgba(34, 102, 141, 0.15)`

### C. Varian Tombol (Button States)
1. **Primary Button:**
   * *Default:* Latar `#22668D`, Teks `#FFFFFF`.
   * *Hover:* Latar sedikit lebih gelap (`#1A5170`) dengan efek transisi halus `200ms`.
2. **Accent Button (Highlight Action):**
   * *Default:* Latar `#FFCC70`, Teks `#22668D` (Bold).
   * *Hover:* Latar `#F5BE58`.
3. **Secondary / Outline Button:**
   * *Default:* Latar transparan, Border `1.5px solid #22668D`, Teks `#22668D`.
   * *Hover:* Latar `#8ECDDD` (opasitas `20%`).

### D. Input Formulir (Form Controls)
* **Default:** Latar `#FFFFFF`, Border `1.5px solid #8ECDDD`, Teks `#0F172A`, Placeholder `#475569`.
* **Focus State:** Border berubah menjadi `#22668D` dengan *outer glow* lembut `0 0 0 3px rgba(142, 205, 221, 0.35)`.

---
