@extends('layouts.app')
@section('title', 'Papan Jadwal KRL')

@section('content')
<div class="hero-board p-4 mb-4">
    <div class="row align-items-center g-3">
        <div class="col-md-8">
            <h1 class="h3 fw-bold mb-1"><i class="bi bi-signpost-split-fill text-sage"></i> Papan Jadwal KRL Commuter Line</h1>
            <p class="mb-0 text-soft">Informasi keberangkatan KRL Jabodetabek. Tidak perlu booking kursi &mdash; cukup tap-in dengan KMT, kartu uang elektronik, atau QRIS.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <div class="meta-label">Waktu Sekarang (WIB)</div>
            <div class="clock" id="clock">--:--:--</div>
        </div>
    </div>
</div>

<form method="GET" action="{{ route('home') }}" class="card card-slate p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label" for="stasiun_awal">Stasiun Awal</label>
            <input type="text" list="listStasiun" name="stasiun_awal" id="stasiun_awal" class="form-control" placeholder="mis. Depok" value="{{ $awal }}">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="stasiun_tujuan">Stasiun Tujuan</label>
            <input type="text" list="listStasiun" name="stasiun_tujuan" id="stasiun_tujuan" class="form-control" placeholder="mis. Manggarai" value="{{ $tujuan }}">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button class="btn btn-sage flex-fill" type="submit"><i class="bi bi-search"></i> Cari</button>
            <a href="{{ route('home') }}" class="btn btn-outline-mint flex-fill"><i class="bi bi-arrow-counterclockwise"></i> Reset</a>
        </div>
    </div>
    <datalist id="listStasiun">
        @foreach ($daftarStasiun as $s)
            <option value="{{ $s }}">
        @endforeach
    </datalist>
</form>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h5 mb-0">Daftar Keberangkatan</h2>
    <span class="text-soft small">{{ $jadwals->count() }} jadwal ditemukan</span>
</div>

<div class="row g-3">
    @forelse ($jadwals as $j)
        <div class="col-12">
            <div class="card card-slate board-card">
                <div class="row g-0">
                    <div class="col-md-3">
                        <img src="{{ $j->gambar_url }}" alt="Foto {{ $j->nama_kereta }}" class="board-img">
                    </div>
                    <div class="col-md-9">
                        <div class="card-body">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="kode-badge">{{ $j->id_jadwal }}</span>
                                    <span class="fw-semibold fs-5">{{ $j->nama_kereta }}</span>
                                </div>
                                <span class="badge-status {{ $j->status_class }}">{{ $j->status }}</span>
                            </div>
                            <div class="mb-3">
                                <i class="bi bi-geo-alt-fill text-sage"></i> {{ $j->stasiun_awal }}
                                <i class="bi bi-arrow-right-short text-sage fs-4 align-middle"></i>
                                <i class="bi bi-flag-fill text-sage"></i> {{ $j->stasiun_tujuan }}
                            </div>
                            <div class="row g-3 align-items-center">
                                <div class="col-6 col-lg-3">
                                    <div class="meta-label">Berangkat</div>
                                    <div class="depart-time">{{ $j->jam_berangkat }}</div>
                                </div>
                                <div class="col-6 col-lg-3">
                                    <div class="meta-label">Tiba</div>
                                    <div class="arrive-time">{{ $j->jam_tiba }}</div>
                                    <div class="small text-soft"><i class="bi bi-clock"></i> {{ $j->durasi }}</div>
                                </div>
                                <div class="col-6 col-lg-3">
                                    <div class="meta-label">Tarif</div>
                                    <div class="fw-semibold">{{ $j->tarif_rupiah }}</div>
                                </div>
                                <div class="col-6 col-lg-3">
                                    <div class="meta-label">Peron</div>
                                    <div class="fw-semibold"><i class="bi bi-signpost text-sage"></i> {{ $j->peron ?? '-' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card card-slate p-5 text-center">
                <i class="bi bi-emoji-frown fs-1 text-sage"></i>
                <p class="mt-2 mb-0">Tidak ada jadwal yang sesuai dengan pencarian Anda.</p>
            </div>
        </div>
    @endforelse
</div>

    @if(method_exists($jadwals, 'links'))
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 pt-3 border-top border-secondary gap-3">
            <div style="color: #E0F8C7; font-size: 0.9rem;">
                Menampilkan <strong>{{ $jadwals->firstItem() ?? 0 }}</strong> - <strong>{{ $jadwals->lastItem() ?? 0 }}</strong> dari total <strong>{{ $jadwals->total() }}</strong> jadwal (24 Jam)
            </div>
            <div class="krl-pagination">
                {{ $jadwals->links('pagination::bootstrap-5') }}
            </div>
        </div>
        <style>
            .krl-pagination .pagination { margin-bottom: 0; }
            .krl-pagination .page-link { background-color: #36415A; border-color: rgba(183, 216, 148, 0.35); color: #E0F8C7; font-weight: 600; }
            .krl-pagination .page-link:hover { background-color: #B7D894; color: #202734; border-color: #B7D894; }
            .krl-pagination .page-item.active .page-link { background-color: #B7D894; border-color: #B7D894; color: #202734; }
            .krl-pagination .page-item.disabled .page-link { background-color: #202734; border-color: rgba(183, 216, 148, 0.15); color: rgba(224, 248, 199, 0.4); }
        </style>
    @endif
@endsection

@push('scripts')
<script>
    function tick() {
        const t = new Date().toLocaleTimeString('id-ID', { timeZone: 'Asia/Jakarta', hour12: false });
        $('#clock').text(t.replace(/\./g, ':'));
    }
    tick(); setInterval(tick, 1000);
</script>
@endpush

