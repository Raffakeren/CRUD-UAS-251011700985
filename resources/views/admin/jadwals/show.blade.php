@extends('layouts.app')
@section('title', 'Detail Jadwal')

@section('content')
<div class="card card-slate">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h1 class="h5 mb-0"><i class="bi bi-eye-fill text-sage"></i> Detail Jadwal <span class="kode-badge">{{ $jadwal->id_jadwal }}</span></h1>
        <span class="badge-status {{ $jadwal->status_class }}">{{ $jadwal->status }}</span>
    </div>
    <div class="card-body">
        <div class="row g-4">
            <div class="col-md-5">
                <img src="{{ $jadwal->gambar_url }}" alt="Foto {{ $jadwal->nama_kereta }}" class="img-fluid rounded border">
            </div>
            <div class="col-md-7">
                <div class="detail-row"><div class="k">Nama Kereta</div><div>{{ $jadwal->nama_kereta }}</div></div>
                <div class="detail-row"><div class="k">Stasiun Awal</div><div>{{ $jadwal->stasiun_awal }}</div></div>
                <div class="detail-row"><div class="k">Stasiun Tujuan</div><div>{{ $jadwal->stasiun_tujuan }}</div></div>
                <div class="detail-row"><div class="k">Waktu Berangkat</div><div class="text-sage fw-bold">{{ $jadwal->jam_berangkat }}</div></div>
                <div class="detail-row"><div class="k">Waktu Tiba</div><div>{{ $jadwal->jam_tiba }}</div></div>
                <div class="detail-row"><div class="k">Estimasi Durasi</div><div>{{ $jadwal->durasi }}</div></div>
                <div class="detail-row"><div class="k">Peron</div><div>{{ $jadwal->peron ?? '-' }}</div></div>
                <div class="detail-row"><div class="k">Tarif</div><div>{{ $jadwal->tarif_rupiah }}</div></div>
                <div class="detail-row"><div class="k">Dibuat</div><div>{{ $jadwal->created_at?->format('d/m/Y H:i') }}</div></div>
                <div class="detail-row"><div class="k">Diperbarui</div><div>{{ $jadwal->updated_at?->format('d/m/Y H:i') }}</div></div>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <a href="{{ route('admin.jadwals.edit', $jadwal) }}" class="btn btn-sage"><i class="bi bi-pencil-square"></i> Edit</a>
            <a href="{{ route('admin.jadwals.index') }}" class="btn btn-outline-mint">Kembali</a>
        </div>
    </div>
</div>
@endsection

