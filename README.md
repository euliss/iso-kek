# INDONESIA SEZ BUSINESS FORUM 2026 – MICROSITE & REGISTRATION SYSTEM
**Sekretariat Jenderal Dewan Nasional Kawasan Ekonomi Khusus (Indonesia SEZ)**

Aplikasi resmi microsite satu halaman (One-Page Landing Page) untuk penyelenggaraan forum investasi tingkat tinggi:
*"Ministerial Perspectives on Investment, Economic Growth & Strategic Partnership Signing"*.

Dibangun menggunakan **PHP Laravel** dengan antarmuka **Tailwind CSS**, sistem pendaftaran dual-channel (Umum & Investor VIP), deteksi email ganda otomatis (anti-duplicate), notifikasi email konfirmasi, serta CMS Admin untuk manajemen pendaftar dan penarikan data ke **Excel (.xlsx)**.

---

## 🚀 Fitur Utama

1. **One-Page Interactive Landing Page:**
   - Hero Banner dengan metadata acara (7–8 Desember 2026, Hotel Kempinski / Borobudur Jakarta).
   - Rationale & 4 Output Strategis KEK.
   - 7 Ministerial Notes (Menko Perekonomian, Menteri Investasi/BKPM, Menperin, Menkes, Menpar, MenEkraf, Menaker).
   - 4 Sektor Penandatanganan MoU (Industri, Pariwisata, Kesehatan, Edukasi/Ekraf).
   - Tentative Rundown Acara Interaktif.
   - Dual-Card Gateway Registrasi (Kategori Umum vs Kategori Investor).

2. **Form Registrasi & Anti-Duplikasi:**
   - Formulir pendaftaran terpisah untuk Kategori Umum dan Investor (sesuai referensi `forum-kek.vercel.app`).
   - Pengecekan email ganda (*Duplicate Detection*): Jika email sudah terdaftar, sistem menolak duplikasi dan memunculkan pop-up pemberitahuan serta mengirim email informasi nomor registrasi yang sudah ada.
   - Modal E-Pass dengan ID Registrasi unik (`SEZ-GEN-XXXX` atau `SEZ-INV-XXXX`).
   - Fitur Preview Email Notifikasi interaktif di layar.

3. **CMS Admin Panitia (`/admin`):**
   - Autentikasi aman panitia (Default kata sandi: `admin123`).
   - 6 Kartu Metrik KPI (Total, Umum, Investor, Confirmed, Under Review, Hadir Onsite).
   - Filter pencarian, kategori, dan status verifikasi.
   - Ubah status pendaftar instan via AJAX (*Confirmed, Under Review, Approved, Rejected*).
   - Check-in Onsite instan dengan satu klik untuk meja penerima tamu.
   - **Tarik Data Excel (.xlsx):** Menggunakan `PhpSpreadsheet` dengan styling warna resmi Navy KEK, kolom rapi, dan auto-size.

---

## 🛠️ Cara Menjalankan Aplikasi

1. Masuk ke direktori proyek:
   ```bash
   cd /Users/eulis/.gemini/antigravity/scratch/indonesia-sez-outlook
   ```

2. Jalankan server lokal:
   ```bash
   php artisan serve
   ```

3. Akses melalui browser:
   - **Landing Page & Pendaftaran:** `http://localhost:8000`
   - **Portal CMS Admin:** `http://localhost:8000/admin`
     - *Password Admin:* `admin123`

---

## 📁 Struktur Direktori Penting

- `app/Http/Controllers/RegistrationController.php` — Logika pendaftaran, deteksi duplikasi, dan generate kode.
- `app/Http/Controllers/AdminController.php` — Dashboard CMS, filtering data, dan generator file Excel (.xlsx).
- `resources/views/landing.blade.php` — Halaman utama one-page, rundown, dan modal pendaftaran.
- `resources/views/admin/dashboard.blade.php` — Antarmuka CMS panitia & meja check-in.
- `resources/views/emails/` — Template email konfirmasi E-Pass dan email pemberitahuan pendaftaran ganda.
- `database/database.sqlite` — Database SQLite bawaan yang langsung siap pakai.
