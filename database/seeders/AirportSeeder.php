<?php

namespace Database\Seeders;

use App\Models\Airport;
use Illuminate\Database\Seeder;

class AirportSeeder extends Seeder
{
    public function run(): void
    {
        $airports = [
            ['code' => 'BTJ', 'name' => 'Bandara Internasional Sultan Iskandar Muda', 'city' => 'Banda Aceh', 'province' => 'Aceh'],
            ['code' => 'KNO', 'name' => 'Bandara Internasional Kualanamu', 'city' => 'Medan', 'province' => 'Sumatera Utara'],
            ['code' => 'PDG', 'name' => 'Bandara Internasional Minangkabau', 'city' => 'Padang', 'province' => 'Sumatera Barat'],
            ['code' => 'PKU', 'name' => 'Bandara Internasional Sultan Syarif Kasim II', 'city' => 'Pekanbaru', 'province' => 'Riau'],
            ['code' => 'BTH', 'name' => 'Bandara Internasional Hang Nadim', 'city' => 'Batam', 'province' => 'Kepulauan Riau'],
            ['code' => 'DJB', 'name' => 'Bandara Sultan Thaha', 'city' => 'Jambi', 'province' => 'Jambi'],
            ['code' => 'PLM', 'name' => 'Bandara Internasional Sultan Mahmud Badaruddin II', 'city' => 'Palembang', 'province' => 'Sumatera Selatan'],
            ['code' => 'PGK', 'name' => 'Bandara Depati Amir', 'city' => 'Pangkal Pinang', 'province' => 'Kepulauan Bangka Belitung'],
            ['code' => 'BKS', 'name' => 'Bandara Fatmawati Soekarno', 'city' => 'Bengkulu', 'province' => 'Bengkulu'],
            ['code' => 'TKG', 'name' => 'Bandara Radin Inten II', 'city' => 'Bandar Lampung', 'province' => 'Lampung'],
            ['code' => 'HLP', 'name' => 'Bandara Internasional Halim Perdanakusuma', 'city' => 'Jakarta', 'province' => 'DKI Jakarta'],
            ['code' => 'CGK', 'name' => 'Bandara Internasional Soekarno-Hatta', 'city' => 'Tangerang', 'province' => 'Banten'],
            ['code' => 'BDO', 'name' => 'Bandara Husein Sastranegara', 'city' => 'Bandung', 'province' => 'Jawa Barat'],
            ['code' => 'SRG', 'name' => 'Bandara Internasional Jenderal Ahmad Yani', 'city' => 'Semarang', 'province' => 'Jawa Tengah'],
            ['code' => 'YIA', 'name' => 'Bandara Internasional Yogyakarta', 'city' => 'Yogyakarta', 'province' => 'DI Yogyakarta'],
            ['code' => 'SUB', 'name' => 'Bandara Internasional Juanda', 'city' => 'Surabaya', 'province' => 'Jawa Timur'],
            ['code' => 'DPS', 'name' => 'Bandara Internasional I Gusti Ngurah Rai', 'city' => 'Denpasar', 'province' => 'Bali'],
            ['code' => 'LOP', 'name' => 'Bandara Internasional Zainuddin Abdul Madjid', 'city' => 'Mataram', 'province' => 'Nusa Tenggara Barat'],
            ['code' => 'KOE', 'name' => 'Bandara El Tari', 'city' => 'Kupang', 'province' => 'Nusa Tenggara Timur'],
            ['code' => 'PNK', 'name' => 'Bandara Supadio', 'city' => 'Pontianak', 'province' => 'Kalimantan Barat'],
            ['code' => 'PKY', 'name' => 'Bandara Tjilik Riwut', 'city' => 'Palangka Raya', 'province' => 'Kalimantan Tengah'],
            ['code' => 'BDJ', 'name' => 'Bandara Internasional Syamsudin Noor', 'city' => 'Banjarmasin', 'province' => 'Kalimantan Selatan'],
            ['code' => 'BPN', 'name' => 'Bandara Internasional Sultan Aji Muhammad Sulaiman', 'city' => 'Balikpapan', 'province' => 'Kalimantan Timur'],
            ['code' => 'TRK', 'name' => 'Bandara Juwata', 'city' => 'Tarakan', 'province' => 'Kalimantan Utara'],
            ['code' => 'MDC', 'name' => 'Bandara Internasional Sam Ratulangi', 'city' => 'Manado', 'province' => 'Sulawesi Utara'],
            ['code' => 'GTO', 'name' => 'Bandara Djalaluddin', 'city' => 'Gorontalo', 'province' => 'Gorontalo'],
            ['code' => 'PLW', 'name' => 'Bandara Mutiara SIS Al-Jufrie', 'city' => 'Palu', 'province' => 'Sulawesi Tengah'],
            ['code' => 'MJU', 'name' => 'Bandara Tampa Padang', 'city' => 'Mamuju', 'province' => 'Sulawesi Barat'],
            ['code' => 'UPG', 'name' => 'Bandara Internasional Sultan Hasanuddin', 'city' => 'Makassar', 'province' => 'Sulawesi Selatan'],
            ['code' => 'KDI', 'name' => 'Bandara Haluoleo', 'city' => 'Kendari', 'province' => 'Sulawesi Tenggara'],
            ['code' => 'AMQ', 'name' => 'Bandara Pattimura', 'city' => 'Ambon', 'province' => 'Maluku'],
            ['code' => 'TTE', 'name' => 'Bandara Sultan Babullah', 'city' => 'Ternate', 'province' => 'Maluku Utara'],
            ['code' => 'DJJ', 'name' => 'Bandara Sentani', 'city' => 'Jayapura', 'province' => 'Papua'],
            ['code' => 'MKW', 'name' => 'Bandara Rendani', 'city' => 'Manokwari', 'province' => 'Papua Barat'],
            ['code' => 'SOQ', 'name' => 'Bandara Domine Eduard Osok', 'city' => 'Sorong', 'province' => 'Papua Barat Daya'],
            ['code' => 'TIM', 'name' => 'Bandara Mozes Kilangin', 'city' => 'Timika', 'province' => 'Papua Tengah'],
            ['code' => 'WMX', 'name' => 'Bandara Wamena', 'city' => 'Wamena', 'province' => 'Papua Pegunungan'],
            ['code' => 'MKQ', 'name' => 'Bandara Mopah', 'city' => 'Merauke', 'province' => 'Papua Selatan'],
        ];

        foreach ($airports as $airport) {
            Airport::create($airport);
        }
    }
}