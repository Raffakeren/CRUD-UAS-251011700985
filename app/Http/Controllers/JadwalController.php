<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwals = Jadwal::orderBy('waktu_keberangkatan')->get();
        return view('admin.jadwals.index', compact('jadwals'));
    }

    public function create()
    {
        return view('admin.jadwals.create');
    }

    public function store(Request $request)
    {
        $request->merge(['id_jadwal' => strtoupper(trim((string) $request->input('id_jadwal')))]);

        $data = $request->validate(
            $this->rules(),
            $this->messages(),
            $this->attributes()
        );

        $data['gambar'] = $request->file('gambar')->store('jadwals', 'public');

        Jadwal::create($data);

        return redirect()->route('admin.jadwals.index')
            ->with('success', 'Jadwal ' . $data['id_jadwal'] . ' berhasil ditambahkan.');
    }

    public function show(Jadwal $jadwal)
    {
        return view('admin.jadwals.show', compact('jadwal'));
    }

    public function edit(Jadwal $jadwal)
    {
        return view('admin.jadwals.edit', compact('jadwal'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $data = $request->validate(
            $this->rules($jadwal),
            $this->messages(),
            $this->attributes()
        );

        if ($request->hasFile('gambar')) {
            // hapus gambar lama, simpan yang baru
            if ($jadwal->gambar) {
                Storage::disk('public')->delete($jadwal->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('jadwals', 'public');
        } else {
            unset($data['gambar']);
        }

        $jadwal->update($data);

        return redirect()->route('admin.jadwals.index')
            ->with('success', 'Jadwal ' . $jadwal->id_jadwal . ' berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal)
    {
        if ($jadwal->gambar) {
            Storage::disk('public')->delete($jadwal->gambar);
        }
        $kode = $jadwal->id_jadwal;
        $jadwal->delete();

        return redirect()->route('admin.jadwals.index')
            ->with('success', 'Jadwal ' . $kode . ' berhasil dihapus.');
    }

    public function exportPdf()
    {
        $jadwals = Jadwal::orderBy('waktu_keberangkatan')->get();
        $tanggalCetak = now('Asia/Jakarta')->translatedFormat('d F Y, H:i') . ' WIB';

        $pdf = Pdf::loadView('admin.jadwals.pdf', compact('jadwals', 'tanggalCetak'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-jadwal-krl.pdf');
    }

    private function rules(?Jadwal $jadwal = null): array
    {
        $rules = [
            'gambar' => [$jadwal ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'nama_kereta' => ['required', 'string', 'max:100'],
            'stasiun_awal' => ['required', 'string', 'max:100'],
            'stasiun_tujuan' => ['required', 'string', 'max:100', 'different:stasiun_awal'],
            'waktu_keberangkatan' => ['required', 'date_format:H:i'],
            'waktu_kedatangan' => ['required', 'date_format:H:i'],
            'peron' => ['nullable', 'string', 'max:30'],
            'tarif' => ['required', 'integer', 'min:0', 'max:1000000'],
            'status' => ['required', Rule::in(Jadwal::STATUSES)],
        ];

        if (!$jadwal) {
            $rules['id_jadwal'] = ['required', 'string', 'max:20', 'regex:/^[A-Z0-9\-]+$/', 'unique:jadwals,id_jadwal'];
        }

        return $rules;
    }

    private function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max.string' => ':attribute maksimal :max karakter.',
            'max.file' => 'Ukuran :attribute maksimal 2 MB.',
            'max.numeric' => ':attribute maksimal :max.',
            'min.numeric' => ':attribute minimal :min.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => ':attribute harus berformat JPG, JPEG, atau PNG.',
            'uploaded' => ':attribute gagal diunggah (maks. 2 MB).',
            'unique' => ':attribute sudah digunakan.',
            'regex' => ':attribute hanya boleh huruf, angka, dan tanda minus (contoh: KA-1042).',
            'integer' => ':attribute harus berupa angka bulat.',
            'in' => ':attribute tidak valid.',
            'date_format' => ':attribute harus berformat jam:menit (HH:MM).',
            'different' => 'Stasiun tujuan tidak boleh sama dengan stasiun awal.',
        ];
    }

    private function attributes(): array
    {
        return [
            'id_jadwal' => 'ID Jadwal',
            'gambar' => 'Foto kereta',
            'nama_kereta' => 'Nama kereta',
            'stasiun_awal' => 'Stasiun awal',
            'stasiun_tujuan' => 'Stasiun tujuan',
            'waktu_keberangkatan' => 'Waktu keberangkatan',
            'waktu_kedatangan' => 'Waktu kedatangan',
            'peron' => 'Peron',
            'tarif' => 'Tarif',
            'status' => 'Status',
        ];
    }
}
