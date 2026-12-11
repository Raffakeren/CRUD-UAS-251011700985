<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $table = 'jadwals';
    protected $primaryKey = 'id_jadwal';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_jadwal', 'gambar', 'nama_kereta', 'stasiun_awal', 'stasiun_tujuan',
        'waktu_keberangkatan', 'waktu_kedatangan', 'peron', 'tarif', 'status',
    ];

    public const STATUSES = ['Tepat Waktu', 'Persiapan Berangkat', 'Terlambat'];

    public function getGambarUrlAttribute(): string
    {
        return asset('storage/' . $this->gambar);
    }

    public function getJamBerangkatAttribute(): string
    {
        return substr($this->waktu_keberangkatan, 0, 5);
    }

    public function getJamTibaAttribute(): string
    {
        return substr($this->waktu_kedatangan, 0, 5);
    }

    public function getDurasiMenitAttribute(): int
    {
        $menit = (strtotime($this->waktu_kedatangan) - strtotime($this->waktu_keberangkatan)) / 60;
        if ($menit < 0) {
            $menit += 1440; // melewati tengah malam
        }
        return (int) $menit;
    }

    public function getDurasiAttribute(): string
    {
        $m = $this->durasi_menit;
        $jam = intdiv($m, 60);
        $sisa = $m % 60;
        return ($jam > 0 ? $jam . ' jam ' : '') . $sisa . ' menit';
    }

    public function getTarifRupiahAttribute(): string
    {
        return 'Rp ' . number_format($this->tarif, 0, ',', '.');
    }

    public function getStatusClassAttribute(): string
    {
        return match ($this->status) {
            'Tepat Waktu' => 'status-ok',
            'Persiapan Berangkat' => 'status-ready',
            'Terlambat' => 'status-late',
            default => 'status-ok',
        };
    }
}
