# Wireframe — Form Penumpang & Denah Kursi

**Rute:** `/booking/{flight}`

> Rancangan lama menyebut `/booking/create`; implementasi memakai `/booking/{flight}`.

```text
+---------------------------------------------------+-------------------+
| 1. PILIH KURSI KABIN (Pilih sesuai jml tiket)     | RINGKASAN PESANAN |
| [ ] Tersedia   [X] Terisi/Terkunci   [*] Pilihan  |                   |
|                                                   | Garuda Indonesia  |
|        A    B    C         D    E    F            | BTJ  --->  CGK    |
|   1   [ ]  [ ]  [X]       [ ]  [ ]  [ ]           | 20 Des 2026       |
|   2   [ ]  [*]  [ ]       [X]  [X]  [ ]           | 08:30 - 11:15 WIB |
|  ...  (Auto-generate hingga baris 10)             | Kursi: 2B         |
|                                                   | ----------------- |
| 2. DATA PENUMPANG (Render dinamis sesuai jml)     | Total Bayar:      |
| Penumpang 1:                                      | Rp 1.450.000      |
| Nama Lengkap (Sesuai KTP) : [___________________] |                   |
| Nomor Induk Kependudukan  : [___________________] | [Lanjut Bayar ->] |
+---------------------------------------------------+-------------------+
```

## Perilaku yang dirancang

- Denah kursi dibuat dari baris 1 sampai 10 dengan enam posisi per baris (`A–F`).
- Customer memilih kursi sesuai jumlah tiket.
- Form penumpang dirender dinamis sesuai jumlah penumpang.
- Data yang diminta mencakup nama sesuai KTP dan NIK.
- Ringkasan menampilkan maskapai, rute, jadwal, kursi, dan total pembayaran.
- Checkout mengunci kursi selama 15 menit.
