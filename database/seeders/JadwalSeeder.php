<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        $dir = storage_path('app/public/jadwals');
        File::ensureDirectoryExists($dir);

        $data = [
            ['KA-1042', 'Commuter Line Bogor', 'Stasiun Bogor', 'Stasiun Jakarta Kota', '05:30', '07:02', 'Peron 1', 6000, 'Tepat Waktu'],
            ['KA-1108', 'Commuter Line Bekasi', 'Stasiun Bekasi', 'Stasiun Jakarta Kota', '06:10', '07:05', 'Peron 2', 4000, 'Tepat Waktu'],
            ['KA-1215', 'Commuter Line Bogor', 'Stasiun Depok', 'Stasiun Manggarai', '06:45', '07:22', 'Peron 3', 3000, 'Persiapan Berangkat'],
            ['KA-2031', 'Commuter Line Cikarang', 'Stasiun Cikarang', 'Stasiun Angke', '07:05', '08:40', 'Peron 4', 6000, 'Terlambat'],
            ['KA-3077', 'Commuter Line Tangerang', 'Stasiun Tangerang', 'Stasiun Duri', '06:30', '07:15', 'Peron 5', 3000, 'Tepat Waktu'],
            ['KA-4120', 'Commuter Line Rangkasbitung', 'Stasiun Rangkasbitung', 'Stasiun Tanah Abang', '06:00', '07:58', 'Peron 6', 8000, 'Persiapan Berangkat'],
        ];

        foreach ($data as $i => $row) {
            [$id, $nama, $awal, $tujuan, $berangkat, $tiba, $peron, $tarif, $status] = $row;

            $file = 'jadwals/' . strtolower($id) . '.png';
            $this->buatGambarPlaceholder(storage_path('app/public/' . $file), $id, $nama, $i);

            Jadwal::updateOrCreate(['id_jadwal' => $id], [
                'gambar' => $file,
                'nama_kereta' => $nama,
                'stasiun_awal' => $awal,
                'stasiun_tujuan' => $tujuan,
                'waktu_keberangkatan' => $berangkat . ':00',
                'waktu_kedatangan' => $tiba . ':00',
                'peron' => $peron,
                'tarif' => $tarif,
                'status' => $status,
            ]);
        }
    }

    /**
     * Membuat gambar dummy rangkaian KRL (PNG) dengan GD.
     * Jika ekstensi GD tidak aktif, dipakai PNG 1x1 sebagai cadangan.
     */
    private function buatGambarPlaceholder(string $path, string $kode, string $nama, int $i): void
    {
        if (File::exists($path)) {
            return;
        }

        if (!function_exists('imagecreatetruecolor')) {
            File::put($path, base64_decode(
                'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mM8c+bMfwAHbwNHLwuk0QAAAABJRU5ErkJggg=='
            ));
            return;
        }

        $w = 640; $h = 360;
        $im = imagecreatetruecolor($w, $h);
        $navy  = imagecolorallocate($im, 0x20, 0x27, 0x34);
        $slate = imagecolorallocate($im, 0x36, 0x41, 0x5A);
        $sage  = imagecolorallocate($im, 0xB7, 0xD8, 0x94);
        $mint  = imagecolorallocate($im, 0xE0, 0xF8, 0xC7);

        imagefilledrectangle($im, 0, 0, $w, $h, $slate);
        imagefilledrectangle($im, 0, 270, $w, $h, $navy);          // tanah
        imagefilledrectangle($im, 0, 292, $w, 296, $sage);         // rel
        imagefilledrectangle($im, 0, 306, $w, 310, $sage);

        // Badan gerbong (3 gerbong, geser sedikit per gambar agar bervariasi)
        $offset = ($i % 3) * 6;
        for ($g = 0; $g < 3; $g++) {
            $x1 = 30 + $g * 200 + $offset;
            $x2 = $x1 + 190;
            imagefilledrectangle($im, $x1, 140, $x2, 270, $mint);
            imagefilledrectangle($im, $x1, 215, $x2, 232, $sage);  // strip
            for ($j = 0; $j < 4; $j++) {                             // jendela
                $wx = $x1 + 12 + $j * 44;
                imagefilledrectangle($im, $wx, 158, $wx + 32, 198, $navy);
            }
            imagefilledellipse($im, $x1 + 40, 272, 24, 24, $navy);
            imagefilledellipse($im, $x2 - 40, 272, 24, 24, $navy);
            imagefilledellipse($im, $x1 + 40, 272, 10, 10, $sage);
            imagefilledellipse($im, $x2 - 40, 272, 10, 10, $sage);
        }

        imagestring($im, 5, 20, 20, 'KRL COMMUTER LINE', $mint);
        imagestring($im, 5, 20, 45, $kode, $sage);
        imagestring($im, 3, 20, 330, $nama, $mint);

        imagepng($im, $path);
        imagedestroy($im);
    }
}
