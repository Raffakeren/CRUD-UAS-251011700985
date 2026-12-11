<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Jadwal;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // DINI HARI & SUBUH (00:00 - 05:59)
            ['KA-1001', 'jadwals/krl-bogor.png', 'Commuter Line Bogor', 'Stasiun Bogor', 'Stasiun Jakarta Kota', '00:15:00', '01:40:00', 'Peron 1', 6000, 'Tepat Waktu'],
            ['KA-4002', 'jadwals/krl-cikarang.png', 'Commuter Line Cikarang', 'Stasiun Cikarang', 'Stasiun Kampung Bandan', '01:20:00', '02:50:00', 'Peron 2', 6000, 'Tepat Waktu'],
            ['KA-1603', 'jadwals/krl-rangkas.png', 'Commuter Line Rangkasbitung', 'Stasiun Rangkasbitung', 'Stasiun Tanah Abang', '03:45:00', '05:35:00', 'Peron 1', 8000, 'Tepat Waktu'],
            ['KA-1015', 'jadwals/krl-bogor.png', 'Commuter Line Bogor', 'Stasiun Depok', 'Stasiun Jakarta Kota', '04:30:00', '05:25:00', 'Peron 1', 4000, 'Persiapan Berangkat'],
            ['KA-1501', 'jadwals/krl-nambo.png', 'Commuter Line Nambo', 'Stasiun Nambo', 'Stasiun Jakarta Kota', '05:10:00', '06:55:00', 'Peron 1', 6000, 'Tepat Waktu'],
            ['KA-1905', 'jadwals/krl-tangerang.png', 'Commuter Line Tangerang', 'Stasiun Tangerang', 'Stasiun Duri', '05:40:00', '06:15:00', 'Peron 1', 3000, 'Tepat Waktu'],

            // PAGI SIBUK (06:00 - 11:59)
            ['KA-2403', 'jadwals/krl-tanjungpriok.png', 'Commuter Line Tanjung Priok', 'Stasiun Jakarta Kota', 'Stasiun Tanjung Priok', '06:15:00', '06:35:00', 'Peron 8', 3000, 'Tepat Waktu'],
            ['KA-1068', 'jadwals/krl-bogor.png', 'Commuter Line Bogor', 'Stasiun Depok Baru', 'Stasiun Manggarai', '07:05:00', '07:42:00', 'Peron 2', 3000, 'Persiapan Berangkat'],
            ['KA-4024', 'jadwals/krl-cikarang.png', 'Commuter Line Cikarang', 'Stasiun Bekasi', 'Stasiun Tanah Abang', '08:10:00', '09:08:00', 'Peron 3', 4000, 'Tepat Waktu'],
            ['KA-1645', 'jadwals/krl-rangkas.png', 'Commuter Line Rangkasbitung', 'Stasiun Serpong', 'Stasiun Tanah Abang', '09:15:00', '09:55:00', 'Peron 1', 3000, 'Tepat Waktu'],
            ['KA-1918', 'jadwals/krl-tangerang.png', 'Commuter Line Tangerang', 'Stasiun Duri', 'Stasiun Tangerang', '10:20:00', '10:55:00', 'Peron 3', 3000, 'Terlambat'],
            ['KA-1512', 'jadwals/krl-nambo.png', 'Commuter Line Nambo', 'Stasiun Cibinong', 'Stasiun Manggarai', '11:30:00', '12:35:00', 'Peron 2', 4000, 'Tepat Waktu'],

            // SIANG & SORE (12:00 - 17:59)
            ['KA-1120', 'jadwals/krl-bogor.png', 'Commuter Line Bogor', 'Stasiun Jakarta Kota', 'Stasiun Bogor', '12:25:00', '13:52:00', 'Peron 10', 6000, 'Tepat Waktu'],
            ['KA-4050', 'jadwals/krl-cikarang.png', 'Commuter Line Cikarang', 'Stasiun Jatinegara', 'Stasiun Bekasi', '13:30:00', '14:00:00', 'Peron 4', 3000, 'Tepat Waktu'],
            ['KA-1660', 'jadwals/krl-rangkas.png', 'Commuter Line Rangkasbitung', 'Stasiun Tanah Abang', 'Stasiun Rangkasbitung', '14:40:00', '16:30:00', 'Peron 5', 8000, 'Persiapan Berangkat'],
            ['KA-2416', 'jadwals/krl-tanjungpriok.png', 'Commuter Line Tanjung Priok', 'Stasiun Tanjung Priok', 'Stasiun Jakarta Kota', '15:45:00', '16:05:00', 'Peron 1', 3000, 'Tepat Waktu'],
            ['KA-4072', 'jadwals/krl-cikarang.png', 'Commuter Line Cikarang', 'Stasiun Angke', 'Stasiun Cikarang', '16:50:00', '18:25:00', 'Peron 1', 6000, 'Terlambat'],
            ['KA-1188', 'jadwals/krl-bogor.png', 'Commuter Line Bogor', 'Stasiun Manggarai', 'Stasiun Depok', '17:55:00', '18:30:00', 'Peron 9', 3000, 'Tepat Waktu'],

            // MALAM HINGGA TENGAH MALAM (18:00 - 23:59)
            ['KA-1688', 'jadwals/krl-rangkas.png', 'Commuter Line Rangkasbitung', 'Stasiun Sudimara', 'Stasiun Tanah Abang', '18:45:00', '19:15:00', 'Peron 2', 3000, 'Tepat Waktu'],
            ['KA-1942', 'jadwals/krl-tangerang.png', 'Commuter Line Tangerang', 'Stasiun Rawa Buaya', 'Stasiun Duri', '19:50:00', '20:10:00', 'Peron 2', 3000, 'Persiapan Berangkat'],
            ['KA-1528', 'jadwals/krl-nambo.png', 'Commuter Line Nambo', 'Stasiun Jakarta Kota', 'Stasiun Nambo', '20:40:00', '22:25:00', 'Peron 11', 6000, 'Tepat Waktu'],
            ['KA-4095', 'jadwals/krl-cikarang.png', 'Commuter Line Cikarang', 'Stasiun Tanah Abang', 'Stasiun Cikarang', '21:35:00', '23:00:00', 'Peron 2', 5000, 'Tepat Waktu'],
            ['KA-1230', 'jadwals/krl-bogor.png', 'Commuter Line Bogor', 'Stasiun Citayam', 'Stasiun Bogor', '22:40:00', '23:05:00', 'Peron 2', 3000, 'Tepat Waktu'],
            ['KA-1248', 'jadwals/krl-bogor.png', 'Commuter Line Bogor', 'Stasiun Jakarta Kota', 'Stasiun Depok', '23:35:00', '00:30:00', 'Peron 10', 4000, 'Tepat Waktu'],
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