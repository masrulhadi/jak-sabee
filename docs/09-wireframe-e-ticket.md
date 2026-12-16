# Wireframe — E-Ticket Digital Siap Cetak

**Rute:** `/booking/{id}/ticket`

> [!NOTE]
> **QR Code di wireframe ini belum diimplementasikan sebagai QR yang bisa dipindai.**
> Implementasi saat ini hanya menampilkan kotak teks "QR Code / Simulasi" beserta kode booking.
> QR sungguhan tetap backlog; jangan mengklaim E-Ticket sudah punya QR fungsional.

```text
+---------------------------------------------------+-------------------+
| JAK SABEE E-TICKET / BOARDING PASS [Status: PAID] | KODE BOOKING      |
| Maskapai: Garuda Indonesia (GA-143)               | #JSB-8924AX       |
|                                                   |                   |
| KEBERANGKATAN             TUJUAN                  | [   QR CODE   ]   |
| BTJ (Banda Aceh)   --->   CGK (Jakarta)           |                   |
| Jam: 08:30 WIB            Jam: 11:15 WIB          | Penumpang & Kursi |
|                                                   | - Budi S. (2B)    |
| Tanggal Terbang: 20 Desember 2026                 | [Cetak E-Ticket]  |
+---------------------------------------------------+-------------------+
```

## Informasi yang ditampilkan

- Status tiket: `PAID`.
- Nama maskapai dan nomor penerbangan.
- Kode booking/PNR dengan pola `JSB-XXXXXX`.
- Bandara keberangkatan dan tujuan.
- Jam keberangkatan dan kedatangan.
- Tanggal penerbangan.
- Placeholder QR Code (belum bisa dipindai).
- Nama penumpang dan nomor kursi.
- Tombol cetak E-Ticket.

Rancangan mind map menyebut pencetakan menggunakan `window.print()`.
