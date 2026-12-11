@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0" style="color: #B7D894;">Pengaturan Panduan, Tarif & Tentang Kami</h3>
        <a href="{{ route('jadwals.index') }}" class="btn btn-outline-light btn-sm">Kembali ke Jadwal</a>
    </div>
    @if(session('success'))
        <div class="alert alert-success fw-semibold">{{ session('success') }}</div>
    @endif
    <div class="card border-0 shadow" style="background-color: #36415A; color: #E0F8C7; border-radius: 16px;">
        <div class="card-body p-4">
            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-semibold">Sistem Pembayaran KRL</label>
                    <textarea name="panduan_pembayaran" rows="3" class="form-control" style="background-color:#202734; color:#E0F8C7; border-color:#B7D894;" required>{{ $settings['panduan_pembayaran'] ?? '' }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Rincian Tarif (1 baris = 1 poin)</label>
                    <textarea name="panduan_tarif" rows="3" class="form-control" style="background-color:#202734; color:#E0F8C7; border-color:#B7D894;" required>{{ $settings['panduan_tarif'] ?? '' }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi Tentang Kami</label>
                    <textarea name="tentang_deskripsi" rows="3" class="form-control" style="background-color:#202734; color:#E0F8C7; border-color:#B7D894;" required>{{ $settings['tentang_deskripsi'] ?? '' }}</textarea>
                </div>
                <div class="row g-3 mb-4">
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Nama Pengembang</label>
                        <input type="text" name="tentang_pengembang" class="form-control" style="background-color:#202734; color:#E0F8C7; border-color:#B7D894;" value="{{ $settings['tentang_pengembang'] ?? '' }}" required>
                    </div>
                    <div class="col-md-7">
                        <label class="form-label fw-semibold">NIM, Kelas & Kampus</label>
                        <input type="text" name="tentang_kampus" class="form-control" style="background-color:#202734; color:#E0F8C7; border-color:#B7D894;" value="{{ $settings['tentang_kampus'] ?? '' }}" required>
                    </div>
                </div>
                <button type="submit" class="btn fw-bold px-4" style="background-color: #B7D894; color: #202734;">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
@endsection