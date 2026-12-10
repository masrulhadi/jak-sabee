<?php

namespace Database\Seeders;

use App\Models\Airport;
use Illuminate\Database\Seeder;

class AirportSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $airports = [
            // 1. ACEH (8 Bandara)
            ['code' => 'BTJ', 'name' => 'Bandara Internasional Sultan Iskandar Muda', 'city' => 'Banda Aceh', 'province' => 'Aceh'],
            ['code' => 'LSW', 'name' => 'Bandara Malikus Saleh', 'city' => 'Lhokseumawe', 'province' => 'Aceh'],
            ['code' => 'MEQ', 'name' => 'Bandara Cut Nyak Dhien', 'city' => 'Meulaboh', 'province' => 'Aceh'],
            ['code' => 'SBG', 'name' => 'Bandara Maimun Saleh', 'city' => 'Sabang', 'province' => 'Aceh'],
            ['code' => 'TXE', 'name' => 'Bandara Rembele', 'city' => 'Takengon', 'province' => 'Aceh'],
            ['code' => 'TPK', 'name' => 'Bandara Teuku Cut Ali', 'city' => 'Tapaktuan', 'province' => 'Aceh'],
            ['code' => 'SNX', 'name' => 'Bandara Lasikin', 'city' => 'Sinabang', 'province' => 'Aceh'],
            ['code' => 'SKL', 'name' => 'Bandara Syekh Hamzah Fansury', 'city' => 'Singkil', 'province' => 'Aceh'],

            // 2. SUMATERA UTARA (6 Bandara)
            ['code' => 'KNO', 'name' => 'Bandara Internasional Kualanamu', 'city' => 'Medan', 'province' => 'Sumatera Utara'],
            ['code' => 'DTB', 'name' => 'Bandara Internasional Sisingamangaraja XII (Silangit)', 'city' => 'Siborong-borong', 'province' => 'Sumatera Utara'],
            ['code' => 'FLZ', 'name' => 'Bandara Ferdinand Lumban Tobing', 'city' => 'Sibolga', 'province' => 'Sumatera Utara'],
            ['code' => 'GNS', 'name' => 'Bandara Binaka', 'city' => 'Gunungsitoli', 'province' => 'Sumatera Utara'],
            ['code' => 'AEG', 'name' => 'Bandara Aek Godang', 'city' => 'Padang Sidempuan', 'province' => 'Sumatera Utara'],
            ['code' => 'SIW', 'name' => 'Bandara Sibisa', 'city' => 'Parapat', 'province' => 'Sumatera Utara'],

            // 3. SUMATERA BARAT (2 Bandara)
            ['code' => 'PDG', 'name' => 'Bandara Internasional Minangkabau', 'city' => 'Padang', 'province' => 'Sumatera Barat'],
            ['code' => 'RKI', 'name' => 'Bandara Rokot Sipora', 'city' => 'Kepulauan Mentawai', 'province' => 'Sumatera Barat'],

            // 4. RIAU (3 Bandara)
            ['code' => 'PKU', 'name' => 'Bandara Internasional Sultan Syarif Kasim II', 'city' => 'Pekanbaru', 'province' => 'Riau'],
            ['code' => 'DUM', 'name' => 'Bandara Pinang Kampai', 'city' => 'Dumai', 'province' => 'Riau'],
            ['code' => 'PPR', 'name' => 'Bandara Tuanku Tambusai', 'city' => 'Pasir Pengaraian', 'province' => 'Riau'],

            // 5. KEPULAUAN RIAU (6 Bandara)
            ['code' => 'BTH', 'name' => 'Bandara Internasional Hang Nadim', 'city' => 'Batam', 'province' => 'Kepulauan Riau'],
            ['code' => 'TNJ', 'name' => 'Bandara Raja Haji Fisabilillah', 'city' => 'Tanjung Pinang', 'province' => 'Kepulauan Riau'],
            ['code' => 'NTX', 'name' => 'Bandara Raden Sadjad', 'city' => 'Ranai (Natuna)', 'province' => 'Kepulauan Riau'],
            ['code' => 'LMU', 'name' => 'Bandara Letung', 'city' => 'Kepulauan Anambas', 'province' => 'Kepulauan Riau'],
            ['code' => 'DBO', 'name' => 'Bandara Dabo', 'city' => 'Singkep (Lingga)', 'province' => 'Kepulauan Riau'],
            ['code' => 'TJB', 'name' => 'Bandara Raja Haji Abdullah', 'city' => 'Tanjung Balai Karimun', 'province' => 'Kepulauan Riau'],

            // 6. JAMBI (3 Bandara)
            ['code' => 'DJB', 'name' => 'Bandara Sultan Thaha', 'city' => 'Jambi', 'province' => 'Jambi'],
            ['code' => 'KRC', 'name' => 'Bandara Depati Parbo', 'city' => 'Kerinci', 'province' => 'Jambi'],
            ['code' => 'BBU', 'name' => 'Bandara Muara Bungo', 'city' => 'Muara Bungo', 'province' => 'Jambi'],

            // 7. SUMATERA SELATAN (3 Bandara)
            ['code' => 'PLM', 'name' => 'Bandara Internasional Sultan Mahmud Badaruddin II', 'city' => 'Palembang', 'province' => 'Sumatera Selatan'],
            ['code' => 'LLG', 'name' => 'Bandara Silampari', 'city' => 'Lubuklinggau', 'province' => 'Sumatera Selatan'],
            ['code' => 'PXA', 'name' => 'Bandara Atung Bungsu', 'city' => 'Pagar Alam', 'province' => 'Sumatera Selatan'],

            // 8. KEPULAUAN BANGKA BELITUNG (2 Bandara)
            ['code' => 'PGK', 'name' => 'Bandara Depati Amir', 'city' => 'Pangkal Pinang', 'province' => 'Kepulauan Bangka Belitung'],
            ['code' => 'TJQ', 'name' => 'Bandara Internasional H.A.S. Hanandjoeddin', 'city' => 'Tanjung Pandan (Belitung)', 'province' => 'Kepulauan Bangka Belitung'],

            // 9. BENGKULU (2 Bandara)
            ['code' => 'BKS', 'name' => 'Bandara Fatmawati Soekarno', 'city' => 'Bengkulu', 'province' => 'Bengkulu'],
            ['code' => 'MPC', 'name' => 'Bandara Mukomuko', 'city' => 'Mukomuko', 'province' => 'Bengkulu'],

            // 10. LAMPUNG (2 Bandara)
            ['code' => 'TKG', 'name' => 'Bandara Radin Inten II', 'city' => 'Bandar Lampung', 'province' => 'Lampung'],
            ['code' => 'TFY', 'name' => 'Bandara Muhammad Taufiq Kiemas', 'city' => 'Krui (Pesisir Barat)', 'province' => 'Lampung'],

            // 11. DKI JAKARTA (1 Bandara)
            ['code' => 'HLP', 'name' => 'Bandara Internasional Halim Perdanakusuma', 'city' => 'Jakarta Timur', 'province' => 'DKI Jakarta'],

            // 12. BANTEN (2 Bandara)
            ['code' => 'CGK', 'name' => 'Bandara Internasional Soekarno-Hatta', 'city' => 'Tangerang', 'province' => 'Banten'],
            ['code' => 'PCB', 'name' => 'Bandara Pondok Cabe', 'city' => 'Tangerang Selatan', 'province' => 'Banten'],

            // 13. JAWA BARAT (4 Bandara)
            ['code' => 'BDO', 'name' => 'Bandara Husein Sastranegara', 'city' => 'Bandung', 'province' => 'Jawa Barat'],
            ['code' => 'KJT', 'name' => 'Bandara Internasional Kertajati', 'city' => 'Majalengka', 'province' => 'Jawa Barat'],
            ['code' => 'CBN', 'name' => 'Bandara Cakrabhuwana', 'city' => 'Cirebon', 'province' => 'Jawa Barat'],
            ['code' => 'TSY', 'name' => 'Bandara Wiriadinata', 'city' => 'Tasikmalaya', 'province' => 'Jawa Barat'],

            // 14. JAWA TENGAH (6 Bandara)
            ['code' => 'SRG', 'name' => 'Bandara Internasional Jenderal Ahmad Yani', 'city' => 'Semarang', 'province' => 'Jawa Tengah'],
            ['code' => 'SOC', 'name' => 'Bandara Internasional Adi Soemarmo', 'city' => 'Solo', 'province' => 'Jawa Tengah'],
            ['code' => 'CXP', 'name' => 'Bandara Tunggul Wulung', 'city' => 'Cilacap', 'province' => 'Jawa Tengah'],
            ['code' => 'PWL', 'name' => 'Bandara Jenderal Besar Soedirman', 'city' => 'Purbalingga', 'province' => 'Jawa Tengah'],
            ['code' => 'KWB', 'name' => 'Bandara Dewadaru', 'city' => 'Karimunjawa (Jepara)', 'province' => 'Jawa Tengah'],
            ['code' => 'CPF', 'name' => 'Bandara Ngloram', 'city' => 'Cepu (Blora)', 'province' => 'Jawa Tengah'],

            // 15. DI YOGYAKARTA (2 Bandara)
            ['code' => 'YIA', 'name' => 'Bandara Internasional Yogyakarta', 'city' => 'Kulon Progo (Yogyakarta)', 'province' => 'DI Yogyakarta'],
            ['code' => 'JOG', 'name' => 'Bandara Adisutjipto', 'city' => 'Sleman (Yogyakarta)', 'province' => 'DI Yogyakarta'],

            // 16. JAWA TIMUR (7 Bandara)
            ['code' => 'SUB', 'name' => 'Bandara Internasional Juanda', 'city' => 'Surabaya', 'province' => 'Jawa Timur'],
            ['code' => 'MLG', 'name' => 'Bandara Abdul Rachman Saleh', 'city' => 'Malang', 'province' => 'Jawa Timur'],
            ['code' => 'BWX', 'name' => 'Bandara Banyuwangi', 'city' => 'Banyuwangi', 'province' => 'Jawa Timur'],
            ['code' => 'SUP', 'name' => 'Bandara Trunojoyo', 'city' => 'Sumenep (Madura)', 'province' => 'Jawa Timur'],
            ['code' => 'JBB', 'name' => 'Bandara Notohadinegoro', 'city' => 'Jember', 'province' => 'Jawa Timur'],
            ['code' => 'DHX', 'name' => 'Bandara Dhoho', 'city' => 'Kediri', 'province' => 'Jawa Timur'],
            ['code' => 'BWE', 'name' => 'Bandara Harun Thohir', 'city' => 'Bawean (Gresik)', 'province' => 'Jawa Timur'],

            // 17. BALI (1 Bandara)
            ['code' => 'DPS', 'name' => 'Bandara Internasional I Gusti Ngurah Rai', 'city' => 'Denpasar', 'province' => 'Bali'],

            // 18. NUSA TENGGARA BARAT (3 Bandara)
            ['code' => 'LOP', 'name' => 'Bandara Internasional Zainuddin Abdul Madjid', 'city' => 'Mataram (Lombok)', 'province' => 'Nusa Tenggara Barat'],
            ['code' => 'BMU', 'name' => 'Bandara Sultan Muhammad Salahuddin', 'city' => 'Bima', 'province' => 'Nusa Tenggara Barat'],
            ['code' => 'SWQ', 'name' => 'Bandara Sultan Muhammad Kaharuddin III', 'city' => 'Sumbawa Besar', 'province' => 'Nusa Tenggara Barat'],

            // 19. NUSA TENGGARA TIMUR (13 Bandara)
            ['code' => 'KOE', 'name' => 'Bandara El Tari', 'city' => 'Kupang', 'province' => 'Nusa Tenggara Timur'],
            ['code' => 'LBJ', 'name' => 'Bandara Internasional Komodo', 'city' => 'Labuan Bajo', 'province' => 'Nusa Tenggara Timur'],
            ['code' => 'ENE', 'name' => 'Bandara H. Hasan Aroeboesman', 'city' => 'Ende', 'province' => 'Nusa Tenggara Timur'],
            ['code' => 'MOF', 'name' => 'Bandara Frans Xavier Seda', 'city' => 'Maumere', 'province' => 'Nusa Tenggara Timur'],
            ['code' => 'TMC', 'name' => 'Bandara Lede Kalumbang (Tambolaka)', 'city' => 'Sumba Barat Daya', 'province' => 'Nusa Tenggara Timur'],
            ['code' => 'WGP', 'name' => 'Bandara Umbu Mehang Kunda', 'city' => 'Waingapu (Sumba Timur)', 'province' => 'Nusa Tenggara Timur'],
            ['code' => 'BJW', 'name' => 'Bandara Turelelo Soa', 'city' => 'Bajawa', 'province' => 'Nusa Tenggara Timur'],
            ['code' => 'RTG', 'name' => 'Bandara Frans Sales Lega', 'city' => 'Ruteng', 'province' => 'Nusa Tenggara Timur'],
            ['code' => 'LKA', 'name' => 'Bandara Gewayantana', 'city' => 'Larantuka', 'province' => 'Nusa Tenggara Timur'],
            ['code' => 'ARD', 'name' => 'Bandara Mali', 'city' => 'Alor', 'province' => 'Nusa Tenggara Timur'],
            ['code' => 'RTI', 'name' => 'Bandara David Constantijn Saudale', 'city' => 'Rote Ndao', 'province' => 'Nusa Tenggara Timur'],
            ['code' => 'SAU', 'name' => 'Bandara Tardamu', 'city' => 'Sabu Raijua', 'province' => 'Nusa Tenggara Timur'],
            ['code' => 'LWE', 'name' => 'Bandara Wonopito', 'city' => 'Lewoleba (Lembata)', 'province' => 'Nusa Tenggara Timur'],

            // 20. KALIMANTAN BARAT (6 Bandara)
            ['code' => 'PNK', 'name' => 'Bandara Supadio', 'city' => 'Pontianak', 'province' => 'Kalimantan Barat'],
            ['code' => 'KTG', 'name' => 'Bandara Rahadi Oesman', 'city' => 'Ketapang', 'province' => 'Kalimantan Barat'],
            ['code' => 'SQG', 'name' => 'Bandara Tebelian', 'city' => 'Sintang', 'province' => 'Kalimantan Barat'],
            ['code' => 'PSU', 'name' => 'Bandara Pangsuma', 'city' => 'Putussibau', 'province' => 'Kalimantan Barat'],
            ['code' => 'NPO', 'name' => 'Bandara Nanga Pinoh', 'city' => 'Melawi', 'province' => 'Kalimantan Barat'],
            ['code' => 'SKJ', 'name' => 'Bandara Singkawang', 'city' => 'Singkawang', 'province' => 'Kalimantan Barat'],

            // 21. KALIMANTAN TENGAH (5 Bandara)
            ['code' => 'PKY', 'name' => 'Bandara Tjilik Riwut', 'city' => 'Palangka Raya', 'province' => 'Kalimantan Tengah'],
            ['code' => 'PKN', 'name' => 'Bandara Iskandar', 'city' => 'Pangkalan Bun', 'province' => 'Kalimantan Tengah'],
            ['code' => 'SMQ', 'name' => 'Bandara H. Asan', 'city' => 'Sampit', 'province' => 'Kalimantan Tengah'],
            ['code' => 'HMS', 'name' => 'Bandara Haji Muhammad Sidik', 'city' => 'Muara Teweh', 'province' => 'Kalimantan Tengah'],
            ['code' => 'TMB', 'name' => 'Bandara Tumbang Samba', 'city' => 'Katingan', 'province' => 'Kalimantan Tengah'],

            // 22. KALIMANTAN SELATAN (3 Bandara)
            ['code' => 'BDJ', 'name' => 'Bandara Internasional Syamsudin Noor', 'city' => 'Banjarmasin', 'province' => 'Kalimantan Selatan'],
            ['code' => 'KBU', 'name' => 'Bandara Gusti Sjamsir Alam', 'city' => 'Kotabaru', 'province' => 'Kalimantan Selatan'],
            ['code' => 'BTW', 'name' => 'Bandara Bersujud', 'city' => 'Batulicin', 'province' => 'Kalimantan Selatan'],

            // 23. KALIMANTAN TIMUR (6 Bandara)
            ['code' => 'BPN', 'name' => 'Bandara Internasional Sultan Aji Muhammad Sulaiman Sepinggan', 'city' => 'Balikpapan', 'province' => 'Kalimantan Timur'],
            ['code' => 'AAP', 'name' => 'Bandara Aji Pangeran Tumenggung Pranoto', 'city' => 'Samarinda', 'province' => 'Kalimantan Timur'],
            ['code' => 'BEJ', 'name' => 'Bandara Kalimarau', 'city' => 'Berau', 'province' => 'Kalimantan Timur'],
            ['code' => 'SGQ', 'name' => 'Bandara Tanjung Bara', 'city' => 'Sangatta', 'province' => 'Kalimantan Timur'],
            ['code' => 'MLK', 'name' => 'Bandara Melalan', 'city' => 'Melak (Kutai Barat)', 'province' => 'Kalimantan Timur'],
            ['code' => 'DTD', 'name' => 'Bandara Datah Dawai', 'city' => 'Mahakam Ulu', 'province' => 'Kalimantan Timur'],

            // 24. KALIMANTAN UTARA (6 Bandara)
            ['code' => 'TRK', 'name' => 'Bandara Internasional Juwata', 'city' => 'Tarakan', 'province' => 'Kalimantan Utara'],
            ['code' => 'TJS', 'name' => 'Bandara Tanjung Harapan', 'city' => 'Tanjung Selor', 'province' => 'Kalimantan Utara'],
            ['code' => 'NNX', 'name' => 'Bandara Nunukan', 'city' => 'Nunukan', 'province' => 'Kalimantan Utara'],
            ['code' => 'LPU', 'name' => 'Bandara Robert Atty Bessing', 'city' => 'Malinau', 'province' => 'Kalimantan Utara'],
            ['code' => 'BYQ', 'name' => 'Bandara Bunyu', 'city' => 'Pulau Bunyu', 'province' => 'Kalimantan Utara'],
            ['code' => 'LBW', 'name' => 'Bandara Yuvai Semaring', 'city' => 'Long Bawan (Krayan)', 'province' => 'Kalimantan Utara'],

            // 25. SULAWESI UTARA (5 Bandara)
            ['code' => 'MDC', 'name' => 'Bandara Internasional Sam Ratulangi', 'city' => 'Manado', 'province' => 'Sulawesi Utara'],
            ['code' => 'NAH', 'name' => 'Bandara Naha', 'city' => 'Tahuna (Sangihe)', 'province' => 'Sulawesi Utara'],
            ['code' => 'MNA', 'name' => 'Bandara Melonguane', 'city' => 'Kepulauan Talaud', 'province' => 'Sulawesi Utara'],
            ['code' => 'BJG', 'name' => 'Bandara Bolaang Mongondow', 'city' => 'Bolaang Mongondow', 'province' => 'Sulawesi Utara'],
            ['code' => 'MKF', 'name' => 'Bandara Miangas', 'city' => 'Pulau Miangas', 'province' => 'Sulawesi Utara'],

            // 26. GORONTALO (1 Bandara)
            ['code' => 'GTO', 'name' => 'Bandara Djalaluddin', 'city' => 'Gorontalo', 'province' => 'Gorontalo'],

            // 27. SULAWESI TENGAH (6 Bandara)
            ['code' => 'PLW', 'name' => 'Bandara Mutiara SIS Al-Jufrie', 'city' => 'Palu', 'province' => 'Sulawesi Tengah'],
            ['code' => 'LUW', 'name' => 'Bandara Syukuran Aminuddin Amir', 'city' => 'Luwuk (Banggai)', 'province' => 'Sulawesi Tengah'],
            ['code' => 'TLI', 'name' => 'Bandara Sultan Bantilan', 'city' => 'Tolitoli', 'province' => 'Sulawesi Tengah'],
            ['code' => 'UOL', 'name' => 'Bandara Pogogul', 'city' => 'Buol', 'province' => 'Sulawesi Tengah'],
            ['code' => 'PSO', 'name' => 'Bandara Kasiguncu', 'city' => 'Poso', 'province' => 'Sulawesi Tengah'],
            ['code' => 'OJU', 'name' => 'Bandara Morowali', 'city' => 'Morowali', 'province' => 'Sulawesi Tengah'],

            // 28. SULAWESI BARAT (2 Bandara)
            ['code' => 'MJU', 'name' => 'Bandara Tampa Padang', 'city' => 'Mamuju', 'province' => 'Sulawesi Barat'],
            ['code' => 'MSA', 'name' => 'Bandara Sumarorong', 'city' => 'Mamasa', 'province' => 'Sulawesi Barat'],

            // 29. SULAWESI SELATAN (7 Bandara)
            ['code' => 'UPG', 'name' => 'Bandara Internasional Sultan Hasanuddin', 'city' => 'Makassar', 'province' => 'Sulawesi Selatan'],
            ['code' => 'LLO', 'name' => 'Bandara Lagaligo (Bua)', 'city' => 'Palopo (Luwu)', 'province' => 'Sulawesi Selatan'],
            ['code' => 'MXB', 'name' => 'Bandara Andi Jemma', 'city' => 'Masamba (Luwu Utara)', 'province' => 'Sulawesi Selatan'],
            ['code' => 'SQR', 'name' => 'Bandara Soroako', 'city' => 'Luwu Timur', 'province' => 'Sulawesi Selatan'],
            ['code' => 'KSR', 'name' => 'Bandara H. Aroeppala', 'city' => 'Kepulauan Selayar', 'province' => 'Sulawesi Selatan'],
            ['code' => 'TRT', 'name' => 'Bandara Toraja (Buntu Kunik)', 'city' => 'Tana Toraja', 'province' => 'Sulawesi Selatan'],
            ['code' => 'BNE', 'name' => 'Bandara Arung Palakka', 'city' => 'Bone', 'province' => 'Sulawesi Selatan'],

            // 30. SULAWESI TENGGARA (5 Bandara)
            ['code' => 'KDI', 'name' => 'Bandara Haluoleo', 'city' => 'Kendari', 'province' => 'Sulawesi Tenggara'],
            ['code' => 'BUW', 'name' => 'Bandara Betoambari', 'city' => 'Baubau (Buton)', 'province' => 'Sulawesi Tenggara'],
            ['code' => 'WNI', 'name' => 'Bandara Matahora', 'city' => 'Wakatobi', 'province' => 'Sulawesi Tenggara'],
            ['code' => 'PUM', 'name' => 'Bandara Sangia Nibandera', 'city' => 'Kolaka', 'province' => 'Sulawesi Tenggara'],
            ['code' => 'RAQ', 'name' => 'Bandara Sugimanuru', 'city' => 'Raha (Muna)', 'province' => 'Sulawesi Tenggara'],

            // 31. MALUKU (10 Bandara)
            ['code' => 'AMQ', 'name' => 'Bandara Pattimura', 'city' => 'Ambon', 'province' => 'Maluku'],
            ['code' => 'LUV', 'name' => 'Bandara Karel Sadsuitubun', 'city' => 'Tual / Langgur', 'province' => 'Maluku'],
            ['code' => 'SXK', 'name' => 'Bandara Mathilda Batlayeri', 'city' => 'Saumlaki (Tanimbar)', 'province' => 'Maluku'],
            ['code' => 'NAM', 'name' => 'Bandara Namlea', 'city' => 'Buru', 'province' => 'Maluku'],
            ['code' => 'NRE', 'name' => 'Bandara Namrole', 'city' => 'Buru Selatan', 'province' => 'Maluku'],
            ['code' => 'DOB', 'name' => 'Bandara Rar Gwamar', 'city' => 'Dobo (Kepulauan Aru)', 'province' => 'Maluku'],
            ['code' => 'BJK', 'name' => 'Bandara Benjina', 'city' => 'Kepulauan Aru', 'province' => 'Maluku'],
            ['code' => 'KSX', 'name' => 'Bandara John Becker', 'city' => 'Pulau Kisar', 'province' => 'Maluku'],
            ['code' => 'NDA', 'name' => 'Bandara Bandaneira', 'city' => 'Banda Neira', 'province' => 'Maluku'],
            ['code' => 'JIO', 'name' => 'Bandara Jos Orno Imsula', 'city' => 'Pulau Moa', 'province' => 'Maluku'],

            // 32. MALUKU UTARA (8 Bandara)
            ['code' => 'TTE', 'name' => 'Bandara Sultan Babullah', 'city' => 'Ternate', 'province' => 'Maluku Utara'],
            ['code' => 'KAZ', 'name' => 'Bandara Kuabang', 'city' => 'Kao (Halmahera Utara)', 'province' => 'Maluku Utara'],
            ['code' => 'GLX', 'name' => 'Bandara Gamar Malamo', 'city' => 'Galela (Halmahera Utara)', 'province' => 'Maluku Utara'],
            ['code' => 'OTI', 'name' => 'Bandara Leo Wattimena', 'city' => 'Pulau Morotai', 'province' => 'Maluku Utara'],
            ['code' => 'LAH', 'name' => 'Bandara Oesman Sadik', 'city' => 'Labuha (Bacan)', 'province' => 'Maluku Utara'],
            ['code' => 'SQN', 'name' => 'Bandara Emalamo', 'city' => 'Sanana (Kepulauan Sula)', 'province' => 'Maluku Utara'],
            ['code' => 'GEB', 'name' => 'Bandara Gebe', 'city' => 'Pulau Gebe', 'province' => 'Maluku Utara'],
            ['code' => 'PGQ', 'name' => 'Bandara Buli', 'city' => 'Maba (Halmahera Timur)', 'province' => 'Maluku Utara'],

            // 33. PAPUA (4 Bandara)
            ['code' => 'DJJ', 'name' => 'Bandara Internasional Sentani', 'city' => 'Jayapura', 'province' => 'Papua'],
            ['code' => 'BIK', 'name' => 'Bandara Frans Kaisiepo', 'city' => 'Biak', 'province' => 'Papua'],
            ['code' => 'ZRI', 'name' => 'Bandara Sudjarwo Tjondronegoro', 'city' => 'Serui (Kepulauan Yapen)', 'province' => 'Papua'],
            ['code' => 'ZRM', 'name' => 'Bandara Mararena', 'city' => 'Sarmi', 'province' => 'Papua'],

            // 34. PAPUA BARAT (6 Bandara)
            ['code' => 'MKW', 'name' => 'Bandara Rendani', 'city' => 'Manokwari', 'province' => 'Papua Barat'],
            ['code' => 'FKQ', 'name' => 'Bandara Siboru', 'city' => 'Fakfak', 'province' => 'Papua Barat'],
            ['code' => 'KNG', 'name' => 'Bandara Utarom', 'city' => 'Kaimana', 'province' => 'Papua Barat'],
            ['code' => 'BXB', 'name' => 'Bandara Babo', 'city' => 'Teluk Bintuni', 'province' => 'Papua Barat'],
            ['code' => 'NTI', 'name' => 'Bandara Stenkol', 'city' => 'Bintuni', 'province' => 'Papua Barat'],
            ['code' => 'WAS', 'name' => 'Bandara Wasior', 'city' => 'Teluk Wondama', 'province' => 'Papua Barat'],

            // 35. PAPUA BARAT DAYA (4 Bandara)
            ['code' => 'SOQ', 'name' => 'Bandara Domine Eduard Osok', 'city' => 'Sorong', 'province' => 'Papua Barat Daya'],
            ['code' => 'RJM', 'name' => 'Bandara Marinda', 'city' => 'Waisai (Raja Ampat)', 'province' => 'Papua Barat Daya'],
            ['code' => 'TXM', 'name' => 'Bandara Teminabuan', 'city' => 'Sorong Selatan', 'province' => 'Papua Barat Daya'],
            ['code' => 'AYW', 'name' => 'Bandara Ayawasi', 'city' => 'Maybrat', 'province' => 'Papua Barat Daya'],

            // 36. PAPUA TENGAH (7 Bandara)
            ['code' => 'TIM', 'name' => 'Bandara Mozes Kilangin', 'city' => 'Timika (Mimika)', 'province' => 'Papua Tengah'],
            ['code' => 'NBX', 'name' => 'Bandara Douw Aturure', 'city' => 'Nabire', 'province' => 'Papua Tengah'],
            ['code' => 'EWI', 'name' => 'Bandara Enarotali', 'city' => 'Paniai', 'province' => 'Papua Tengah'],
            ['code' => 'ILA', 'name' => 'Bandara Ilaga', 'city' => 'Puncak', 'province' => 'Papua Tengah'],
            ['code' => 'ONI', 'name' => 'Bandara Moanamani', 'city' => 'Dogiyai', 'province' => 'Papua Tengah'],
            ['code' => 'WET', 'name' => 'Bandara Waghete', 'city' => 'Deiyai', 'province' => 'Papua Tengah'],
            ['code' => 'UGU', 'name' => 'Bandara Sugapa', 'city' => 'Intan Jaya', 'province' => 'Papua Tengah'],

            // 37. PAPUA PEGUNUNGAN (5 Bandara)
            ['code' => 'WMX', 'name' => 'Bandara Wamena', 'city' => 'Wamena (Jayawijaya)', 'province' => 'Papua Pegunungan'],
            ['code' => 'OKL', 'name' => 'Bandara Oksibil', 'city' => 'Pegunungan Bintang', 'province' => 'Papua Pegunungan'],
            ['code' => 'DEX', 'name' => 'Bandara Nop Goliat Dekai', 'city' => 'Yahukimo', 'province' => 'Papua Pegunungan'],
            ['code' => 'ELR', 'name' => 'Bandara Elelim', 'city' => 'Yalimo', 'province' => 'Papua Pegunungan'],
            ['code' => 'KBF', 'name' => 'Bandara Karubaga', 'city' => 'Tolikara', 'province' => 'Papua Pegunungan'],

            // 38. PAPUA SELATAN (6 Bandara)
            ['code' => 'MKQ', 'name' => 'Bandara Mopah', 'city' => 'Merauke', 'province' => 'Papua Selatan'],
            ['code' => 'TMH', 'name' => 'Bandara Tanah Merah', 'city' => 'Boven Digoel', 'province' => 'Papua Selatan'],
            ['code' => 'KEQ', 'name' => 'Bandara Kepi', 'city' => 'Mappi', 'province' => 'Papua Selatan'],
            ['code' => 'EWE', 'name' => 'Bandara Ewer', 'city' => 'Agats (Asmat)', 'province' => 'Papua Selatan'],
            ['code' => 'BXD', 'name' => 'Bandara Bade', 'city' => 'Mappi', 'province' => 'Papua Selatan'],
            ['code' => 'OKQ', 'name' => 'Bandara Okaba', 'city' => 'Merauke', 'province' => 'Papua Selatan'],
        ];

        // Provinsi → zona waktu. Indonesia hanya punya 3 zona resmi.
        $witaProvinces = [
            'Bali', 'Nusa Tenggara Barat', 'Nusa Tenggara Timur',
            'Kalimantan Selatan', 'Kalimantan Timur', 'Kalimantan Utara',
            'Sulawesi Utara', 'Gorontalo', 'Sulawesi Tengah', 'Sulawesi Barat',
            'Sulawesi Selatan', 'Sulawesi Tenggara',
        ];
        $witProvinces = [
            'Maluku', 'Maluku Utara',
            'Papua', 'Papua Barat', 'Papua Barat Daya', 'Papua Tengah',
            'Papua Pegunungan', 'Papua Selatan',
        ];

        $records = array_map(function ($item) use ($now, $witaProvinces, $witProvinces) {
            $tz = in_array($item['province'], $witProvinces, true)
                ? 'Asia/Jayapura'
                : (in_array($item['province'], $witaProvinces, true) ? 'Asia/Makassar' : 'Asia/Jakarta');

            return array_merge($item, [
                'timezone' => $tz,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }, $airports);

        Airport::insert($records);
    }
}
