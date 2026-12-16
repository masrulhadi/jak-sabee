<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Koordinat Bandara untuk Peta Live Keberangkatan
    |--------------------------------------------------------------------------
    |
    | Peta live menghitung posisi pesawat secara matematis (interpolasi antara
    | koordinat bandara asal dan tujuan). Karena tabel `airports` sengaja tidak
    | menyimpan latitude/longitude, koordinat disimpan di config ini.
    |
    | Format: 'KODE' => ['lat' => ..., 'lng' => ...]
    | Koordinat dalam decimal degree (positif = utara, positif = timur).
    |
    | Penerbangan yang keberangkatannya tidak memiliki koordinat akan dilewati
    | oleh peta (tidak menghasilkan error).
    |
    */

    'coordinates' => [
        // Jawa
        'CGK' => ['lat' => -6.1256, 'lng' => 106.6558], // Soekarno-Hatta, Jakarta
        'HLP' => ['lat' => -6.2666, 'lng' => 106.8910], // Halim, Jakarta
        'BDO' => ['lat' => -6.9006, 'lng' => 107.5763], // Husein Sastranegara, Bandung
        'KJT' => ['lat' => -6.7500, 'lng' => 107.9000], // Kertajati, Majalengka
        'SRG' => ['lat' => -6.9727, 'lng' => 110.3751], // Achmad Yani, Semarang
        'SOC' => ['lat' => -7.5028, 'lng' => 110.7564], // Adi Soemarmo, Solo
        'YIA' => ['lat' => -7.9000, 'lng' => 110.0570], // International, Yogyakarta
        'JOG' => ['lat' => -7.7882, 'lng' => 110.4319], // Adisutjipto, Sleman
        'SUB' => ['lat' => -7.3798, 'lng' => 112.7873], // Juanda, Surabaya
        'MLG' => ['lat' => -7.9265, 'lng' => 112.7146], // Abdul Rachman Saleh, Malang
        'CBN' => ['lat' => -6.7500, 'lng' => 108.5500], // Cakrabhuwana, Cirebon

        // Bali & Nusa Tenggara
        'DPS' => ['lat' => -8.7482, 'lng' => 115.1675], // Ngurah Rai, Denpasar
        'LOP' => ['lat' => -8.7573, 'lng' => 116.2767], // Zainuddin Abdul Madjid, Mataram
        'LBJ' => ['lat' => -8.4866, 'lng' => 119.8890], // Komodo, Labuan Bajo
        'KOE' => ['lat' => -10.1716, 'lng' => 123.6711], // El Tari, Kupang
        'BJU' => ['lat' => -8.8860, 'lng' => 121.6200], // Frans Seda, Bajawa

        // Sumatera
        'BTJ' => ['lat' => 5.5236, 'lng' => 95.4204], // Sultan Iskandar Muda, Banda Aceh
        'KNO' => ['lat' => 2.8786, 'lng' => 98.8876], // Kuala Namu, Medan
        'PDG' => ['lat' => -0.7869, 'lng' => 100.2809], // Minangkabau, Padang
        'PLM' => ['lat' => -2.8983, 'lng' => 104.6999], // Sultan Mahmud Badaruddin, Palembang
        'BTH' => ['lat' => 1.1210, 'lng' => 104.1189], // Hang Nadim, Batam
        'PKU' => ['lat' => 0.4608, 'lng' => 101.4444], // Sultan Syarif Kasim, Pekanbaru
        'TKG' => ['lat' => -5.4211, 'lng' => 105.2570], // Radin Inten, Bandar Lampung

        // Kalimantan
        'BPN' => ['lat' => -3.4423, 'lng' => 116.8959], // Sepinggan, Balikpapan
        'BDJ' => ['lat' => -1.9060, 'lng' => 116.9000], // Juwata, Balikpapan
        'PNK' => ['lat' => 0.1508, 'lng' => 109.4038], // Supadio, Pontianak
        'PKY' => ['lat' => -2.2253, 'lng' => 113.9470], // Tjilik Riwut, Palangka Raya

        // Sulawesi
        'UPG' => ['lat' => -5.0616, 'lng' => 119.5540], // Hasanuddin, Makassar
        'AMQ' => ['lat' => -3.7103, 'lng' => 128.8994], // Pattimura, Ambon
        'BUW' => ['lat' => 0.7371, 'lng' => 121.5410], // Sultan Aji Muhammad Sulaiman, Buol
        'DJJ' => ['lat' => -8.4883, 'lng' => 140.5169], // El Tari, Jayapura
        'KLO' => ['lat' => -1.4872, 'lng' => 120.0619], // Kasiguncu, Luwuk

        // Maluku & Papua
        'SOQ' => ['lat' => -0.9262, 'lng' => 131.2870], // Dominique Edward Osok, Sorong
        'MKQ' => ['lat' => -0.8868, 'lng' => 134.9210], // Moses Kilangin, Merauke
    ],

    /*
    |--------------------------------------------------------------------------
    | Pengaturan Peta Live
    |--------------------------------------------------------------------------
    |
    | - 'airborne_statuses' : status penerbangan yang dianggap sedang terbang.
    | - 'upcoming_minutes'  : berapa menit sebelum keberangkatan penerbangan
    |                          terjadwal masih ditampilkan (masih di darat).
    | - 'poll_seconds'      : interval refresh data dari browser (detik).
    |
    */

    'airborne_statuses' => ['boarding', 'departed'],

    'upcoming_minutes' => 180,

    'poll_seconds' => 10,
];
