<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Jadwal;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // 1. LINTAS BOGOR - DEPOK - JAKARTA KOTA (RED LINE)
            ['KA-1041', 'jadwals/krl-bogor.png', 'Commuter Line Bogor', 'Stasiun Bogor', 'Stasiun Jakarta Kota', '05:00:00', '06:28:00', 'Peron 1', 6000, 'Tepat Waktu'],
            ['KA-1042', 'jadwals/krl-bogor.png', 'Commuter Line Bogor', 'Stasiun Jakarta Kota', 'Stasiun Bogor', '05:30:00', '06:58:00', 'Peron 10', 6000, 'Tepat Waktu'],
            ['KA-1055', 'jadwals/krl-bogor.png', 'Commuter Line Bogor', 'Stasiun Depok', 'Stasiun Jakarta Kota', '06:15:00', '07:10:00', 'Peron 1', 4000, 'Persiapan Berangkat'],
            ['KA-1068', 'jadwals/krl-bogor.png', 'Commuter Line Bogor', 'Stasiun Depok Baru', 'Stasiun Manggarai', '06:45:00', '07:22:00', 'Peron 2', 3000, 'Tepat Waktu'],
            ['KA-1102', 'jadwals/krl-bogor.png', 'Commuter Line Bogor', 'Stasiun Manggarai', 'Stasiun Bogor', '07:30:00', '08:35:00', 'Peron 9', 5000, 'Tepat Waktu'],
            ['KA-1140', 'jadwals/krl-bogor.png', 'Commuter Line Bogor', 'Stasiun Citayam', 'Stasiun Tanah Abang', '08:10:00', '09:05:00', 'Peron 1', 4000, 'Terlambat'],

            // 2. LINTAS NAMBO - DEPOK - JAKARTA KOTA (RED LINE CABANG)
            ['KA-1501', 'jadwals/krl-nambo.png', 'Commuter Line Nambo', 'Stasiun Nambo', 'Stasiun Jakarta Kota', '05:10:00', '06:55:00', 'Peron 1', 6000, 'Tepat Waktu'],
            ['KA-1504', 'jadwals/krl-nambo.png', 'Commuter Line Nambo', 'Stasiun Jakarta Kota', 'Stasiun Nambo', '07:15:00', '09:00:00', 'Peron 11', 6000, 'Tepat Waktu'],
            ['KA-1512', 'jadwals/krl-nambo.png', 'Commuter Line Nambo', 'Stasiun Cibinong', 'Stasiun Manggarai', '09:20:00', '10:25:00', 'Peron 2', 4000, 'Persiapan Berangkat'],

            // 3. LINTAS CIKARANG - BEKASI - MANGGARAI - KAMPUNG BANDAN (BLUE LINE)
            ['KA-4011', 'jadwals/krl-cikarang.png', 'Commuter Line Cikarang', 'Stasiun Cikarang', 'Stasiun Kampung Bandan', '05:15:00', '06:48:00', 'Peron 2', 6000, 'Tepat Waktu'],
            ['KA-4024', 'jadwals/krl-cikarang.png', 'Commuter Line Cikarang', 'Stasiun Bekasi', 'Stasiun Tanah Abang', '06:20:00', '07:18:00', 'Peron 3', 4000, 'Tepat Waktu'],
            ['KA-4035', 'jadwals/krl-cikarang.png', 'Commuter Line Cikarang', 'Stasiun Tanah Abang', 'Stasiun Cikarang', '07:45:00', '09:10:00', 'Peron 2', 5000, 'Persiapan Berangkat'],
            ['KA-4050', 'jadwals/krl-cikarang.png', 'Commuter Line Cikarang', 'Stasiun Jatinegara', 'Stasiun Bekasi', '10:05:00', '10:35:00', 'Peron 4', 3000, 'Tepat Waktu'],
            ['KA-4072', 'jadwals/krl-cikarang.png', 'Commuter Line Cikarang', 'Stasiun Angke', 'Stasiun Cikarang', '16:15:00', '17:50:00', 'Peron 1', 6000, 'Terlambat'],

            // 4. LINTAS RANGKASBITUNG - SERPONG - TANAH ABANG (GREEN LINE)
            ['KA-1611', 'jadwals/krl-rangkas.png', 'Commuter Line Rangkasbitung', 'Stasiun Rangkasbitung', 'Stasiun Tanah Abang', '05:05:00', '06:55:00', 'Peron 1', 8000, 'Tepat Waktu'],
            ['KA-1628', 'jadwals/krl-rangkas.png', 'Commuter Line Rangkasbitung', 'Stasiun Parung Panjang', 'Stasiun Tanah Abang', '06:30:00', '07:25:00', 'Peron 2', 4000, 'Tepat Waktu'],
            ['KA-1645', 'jadwals/krl-rangkas.png', 'Commuter Line Rangkasbitung', 'Stasiun Serpong', 'Stasiun Tanah Abang', '07:10:00', '07:50:00', 'Peron 1', 3000, 'Persiapan Berangkat'],
            ['KA-1660', 'jadwals/krl-rangkas.png', 'Commuter Line Rangkasbitung', 'Stasiun Tanah Abang', 'Stasiun Rangkasbitung', '08:30:00', '10:20:00', 'Peron 5', 8000, 'Tepat Waktu'],
            ['KA-1688', 'jadwals/krl-rangkas.png', 'Commuter Line Rangkasbitung', 'Stasiun Sudimara', 'Stasiun Tanah Abang', '11:15:00', '11:45:00', 'Peron 2', 3000, 'Tepat Waktu'],

            // 5. LINTAS TANGERANG - DURI (BROWN LINE)
            ['KA-1905', 'jadwals/krl-tangerang.png', 'Commuter Line Tangerang', 'Stasiun Tangerang', 'Stasiun Duri', '05:40:00', '06:15:00', 'Peron 1', 3000, 'Tepat Waktu'],
            ['KA-1918', 'jadwals/krl-tangerang.png', 'Commuter Line Tangerang', 'Stasiun Duri', 'Stasiun Tangerang', '06:50:00', '07:25:00', 'Peron 3', 3000, 'Persiapan Berangkat'],
            ['KA-1942', 'jadwals/krl-tangerang.png', 'Commuter Line Tangerang', 'Stasiun Rawa Buaya', 'Stasiun Duri', '09:10:00', '09:30:00', 'Peron 2', 3000, 'Tepat Waktu'],

            // 6. LINTAS TANJUNG PRIOK - JAKARTA KOTA (PINK LINE)
            ['KA-2403', 'jadwals/krl-tanjungpriok.png', 'Commuter Line Tanjung Priok', 'Stasiun Jakarta Kota', 'Stasiun Tanjung Priok', '06:00:00', '06:20:00', 'Peron 8', 3000, 'Tepat Waktu'],
            ['KA-2416', 'jadwals/krl-tanjungpriok.png', 'Commuter Line Tanjung Priok', 'Stasiun Tanjung Priok', 'Stasiun Jakarta Kota', '07:00:00', '07:20:00', 'Peron 1', 3000, 'Tepat Waktu'],
        ];

        foreach ($data as $row) {
            Jadwal::updateOrCreate(
                ['id_jadwal' => $row[0]],
                [
                    'gambar'              => $row[1],
                    'nama_kereta'         => $row[2],
                    'stasiun_awal'        => $row[3],
                    'stasiun_tujuan'      => $row[4],
                    'waktu_keberangkatan' => $row[5],
                    'waktu_kedatangan'    => $row[6],
                    'peron'               => $row[7],
                    'tarif'               => $row[8],
                    'status'              => $row[9],
                ]
            );
        }
    }
}
