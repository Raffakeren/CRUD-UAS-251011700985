<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Jadwal KRL Commuter Line</title>
    <style>
        @page { margin: 28px 30px 60px 30px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #202734; }
        .kop { background: #202734; color: #E0F8C7; padding: 12px 16px; border-bottom: 4px solid #B7D894; }
        .kop h1 { margin: 0; font-size: 17px; color: #B7D894; }
        .kop p { margin: 2px 0 0; font-size: 9px; }
        .meta { width: 100%; margin: 10px 0; font-size: 9px; }
        .meta td { padding: 2px 0; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #36415A; color: #E0F8C7; border: 1px solid #202734; border-bottom: 3px solid #B7D894; padding: 6px 4px; text-align: left; font-size: 8.5px; }
        table.data td { border: 1px solid #b9c0cf; padding: 4px; vertical-align: middle; }
        table.data tr.alt td { background: #f2fae8; }
        .thumb { width: 54px; height: 31px; }
        .jam { font-weight: bold; color: #36415A; }
        .center { text-align: center; }
        .footer { position: fixed; bottom: -38px; left: 0; right: 0; border-top: 2px solid #B7D894; padding-top: 5px; font-size: 8.5px; color: #36415A; text-align: center; }
        .page:after { content: counter(page); }
    </style>
    <link rel="stylesheet" href="{{ asset('fix-admin.css') }}">
    <link rel="stylesheet" href="{{ asset('public-interactive.css?v=7') }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon-krl.png?v=2') }}">
</head>
<body>
<div class="footer">
    Dibuat oleh: Raffa Fauzan Akbar (251011700985) - 03SIFM03 &nbsp;|&nbsp; Rekayasa Web - Universitas Pamulang &nbsp;|&nbsp; Halaman <span class="page"></span>
</div>

<div class="kop">
    <h1>LAPORAN JADWAL KRL COMMUTER LINE</h1>
    <p>Sistem Informasi Jadwal KRL Jabodetabek &mdash; UAS Rekayasa Web, Universitas Pamulang</p>
</div>

<table class="meta">
    <tr>
        <td width="50%"><strong>Nama</strong>: Raffa Fauzan Akbar &nbsp; <strong>NIM</strong>: 251011700985 &nbsp; <strong>Kelas</strong>: 03SIFM03</td>
        <td width="50%" style="text-align:right"><strong>Tanggal Cetak</strong>: {{ $tanggalCetak }} &nbsp; <strong>Total Jadwal</strong>: {{ $jadwals->count() }}</td>
    </tr>
</table>

<table class="data">
    <thead>
        <tr>
            <th class="center" width="3%">No</th>
            <th width="7%">Foto</th>
            <th width="7%">ID</th>
            <th width="14%">Nama Kereta</th>
            <th width="14%">Stasiun Awal</th>
            <th width="14%">Stasiun Tujuan</th>
            <th class="center" width="6%">Berangkat</th>
            <th class="center" width="6%">Tiba</th>
            <th width="8%">Durasi</th>
            <th width="6%">Peron</th>
            <th width="7%">Tarif</th>
            <th width="8%">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($jadwals as $j)
            @php
                $path = storage_path('app/public/' . $j->gambar);
                $img = null;
                if (is_file($path)) {
                    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION)) === 'png' ? 'png' : 'jpeg';
                    $img = 'data:image/' . $ext . ';base64,' . base64_encode(file_get_contents($path));
                }
            @endphp
            <tr class="{{ $loop->even ? 'alt' : '' }}">
                <td class="center">{{ $loop->iteration }}</td>
                <td>@if ($img)<img src="{{ $img }}" class="thumb">@else - @endif</td>
                <td><strong>{{ $j->id_jadwal }}</strong></td>
                <td>{{ $j->nama_kereta }}</td>
                <td>{{ $j->stasiun_awal }}</td>
                <td>{{ $j->stasiun_tujuan }}</td>
                <td class="center jam">{{ $j->jam_berangkat }}</td>
                <td class="center">{{ $j->jam_tiba }}</td>
                <td>{{ $j->durasi }}</td>
                <td>{{ $j->peron ?? '-' }}</td>
                <td>{{ $j->tarif_rupiah }}</td>
                <td>{{ $j->status }}</td>
            </tr>
        @empty
            <tr><td colspan="12" class="center">Belum ada data jadwal.</td></tr>
        @endforelse
    </tbody>
</table>
    <script src="{{ asset('public-interactive.js?v=11') }}"></script>
    <script src="{{ asset('fix-krl-images.js?v=5') }}"></script>
</body>
</html>






