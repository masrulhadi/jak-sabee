# Kriteria Selesai (Definition of Done)

> Sebuah tugas **belum selesai** hanya karena kodenya "jalan di browser".
> Centang semua baris di sini, lalu tempelkan buktinya di deskripsi PR.

## 1. Checklist universal (berlaku untuk semua tugas)

- [ ] Sudah `git pull origin main` dan bekerja di branch sendiri (`<tipe>/<deskripsi>`).
- [ ] `composer verify` **lulus tanpa error** (format + analisis statis + test).
- [ ] Jumlah test **tidak berkurang** dari baseline (saat ini **99 test / 294 assertion**). Kalau ada fitur baru, jumlahnya **naik**.
- [ ] Tidak ada test yang dihapus/di-*skip* untuk membuat suite hijau.
- [ ] Tidak ada dependency baru (`composer.json` / `package.json`) tanpa persetujuan ketua.
- [ ] Tidak ada `.env`, password, token, atau kunci API yang ikut ter-*commit*.
- [ ] Tidak ada nama penumpang, NIK, atau nomor VA yang ditulis ke log.
- [ ] `git diff` hanya menyentuh file yang relevan dengan tugas (tidak ada file acak).
- [ ] Tidak ada `migrate:fresh` / `db:wipe` yang dijalankan ke database bersama.

## 2. Checklist per jenis perubahan

### A. Perubahan tampilan (Blade/Tailwind/Alpine)

- [ ] Halaman bisa dibuka tanpa error 500 (cek juga saat *guest*, bukan hanya login).
- [ ] Data yang ditampilkan berasal dari variabel yang benar-benar dikirim controller.
- [ ] Teks berbahasa Indonesia, konsisten dengan halaman lain.
- [ ] Tampilan tidak rusak di layar kecil (cek 375px).
- [ ] `npm run build` sukses (tidak ada kelas Tailwind/import yang hilang).

### B. Perubahan logika (Service/Model/Controller)

- [ ] Logika status booking diletakkan di `BookingService`, **bukan** di controller.
- [ ] Ada test baru yang **gagal sebelum** perubahan dan **lulus sesudahnya**.
- [ ] Skenario negatif ikut diuji (bukan hanya happy path): data tidak valid,
      bukan pemilik, sudah kadaluarsa, kursi sudah diambil.
- [ ] Angka ajaib memakai konstanta (`Booking::LOCK_MINUTES`, `Flight::MIN_LEAD_MINUTES`,
      `BookingService::MAX_SEATS_PER_BOOKING`) — tidak di-*hardcode*.
- [ ] Tidak ada `DB::raw`/fungsi khusus satu database (`DATE_FORMAT`, `IFNULL`, `ILIKE`).

### C. Perubahan skema database

- [ ] Migrasi **aditif** (tambah kolom/tabel), bukan rename kolom yang sudah ada.
- [ ] Migrasi bisa di-`rollback` (`down()` diisi).
- [ ] Ada `default` atau kolom `nullable` sehingga data lama tetap aman.
- [ ] `php artisan migrate` dan `php artisan migrate:rollback` sudah dicoba di database lokal sendiri.
- [ ] Model/factory/seeder yang terkait ikut diperbarui.

### D. Perubahan rute / hak akses

- [ ] Rute baru berada di grup middleware yang benar (`auth`, `verified`, `AdminMiddleware`).
- [ ] Halaman milik user lain menghasilkan **403**, bukan menampilkan data orang lain.
- [ ] `php artisan route:list --except-vendor` sudah dicek, tidak ada rute ganda/typo.

### E. Perubahan khusus area admin

- [ ] Tamu (belum login) dan user biasa **ditolak** — diuji, bukan hanya diasumsikan.
- [ ] Validasi input duplikat (mis. kode bandara/maskapai) tetap berjalan.
- [ ] Data yang dihapus tidak meninggalkan relasi menggantung (atau sudah dicegah).

## 3. Bukti yang wajib ditempel di PR

```text
Perintah : composer verify
Hasil    : PASS (99 → 101 test, 294 → 306 assertion)
Test baru: BookingFlowTest::test_kursi_terkunci_tidak_bisa_diambil_dua_kali
File     : BookingService.php, tests/Feature/BookingFlowTest.php
```

- [ ] Output `composer verify` ditempel (bukan hanya ditulis "sudah hijau").
- [ ] Nama test baru disebutkan.
- [ ] Daftar file yang diubah disebutkan.
- [ ] Bila ada keputusan desain yang tidak jelas di tiket: jelaskan **kenapa** dalam 1–3 baris.

## 4. Yang membatalkan "selesai"

| Kondisi | Alasan |
|---|---|
| Test hijau tapi ada test yang dihapus | Menyembunyikan regresi |
| `composer verify` tidak dijalankan | Klaim tidak bisa diverifikasi |
| Perubahan menyentuh file di luar rencana | Membuat review & merge berisiko |
| Status booking ditulis di luar `BookingService` | Audit log bolong |
| Migrasi rename kolom | Merusak relasi seluruh tim |
| Menambah entri `phpstan-baseline.neon` tanpa persetujuan | Menyembunyikan error baru |
| Ada PII di log | Pelanggaran privasi |

> Kalau salah satu poin di atas tidak bisa dipenuhi, **jangan buka PR** —
> laporkan hambatannya ke ketua lebih dulu.
