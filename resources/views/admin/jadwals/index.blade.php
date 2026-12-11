@extends('layouts.app')
@section('title', 'Data Jadwal')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-0"><i class="bi bi-table text-sage"></i> Data Jadwal KRL</h1>
        <small class="text-soft">Kelola seluruh jadwal KRL Commuter Line</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.jadwals.export-pdf') }}" target="_blank" class="btn btn-sage"><i class="bi bi-file-earmark-pdf-fill"></i> Export PDF</a>
        <a href="{{ route('admin.jadwals.create') }}" class="btn btn-sage"><i class="bi bi-plus-circle-fill"></i> Tambah Jadwal</a>
    </div>
</div>

<div class="card card-slate p-3">
    <div class="table-responsive">
        <table id="tabelJadwal" class="table table-krl table-hover align-middle w-100">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>ID</th>
                    <th>Nama Kereta</th>
                    <th>Rute</th>
                    <th>Berangkat</th>
                    <th>Tiba</th>
                    <th>Peron</th>
                    <th>Tarif</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($jadwals as $j)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><img src="{{ $j->gambar_url }}" class="thumb" alt="{{ $j->id_jadwal }}"></td>
                        <td><span class="kode-badge">{{ $j->id_jadwal }}</span></td>
                        <td>{{ $j->nama_kereta }}</td>
                        <td>{{ $j->stasiun_awal }} <i class="bi bi-arrow-right text-sage"></i> {{ $j->stasiun_tujuan }}</td>
                        <td class="text-sage fw-bold">{{ $j->jam_berangkat }}</td>
                        <td>{{ $j->jam_tiba }}</td>
                        <td>{{ $j->peron ?? '-' }}</td>
                        <td data-order="{{ $j->tarif }}">{{ $j->tarif_rupiah }}</td>
                        <td><span class="badge-status {{ $j->status_class }}">{{ $j->status }}</span></td>
                        <td class="text-nowrap">
                            <a href="{{ route('admin.jadwals.show', $j) }}" class="btn btn-sm btn-outline-mint" title="Detail"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('admin.jadwals.edit', $j) }}" class="btn btn-sm btn-outline-sage" title="Edit"><i class="bi bi-pencil-square"></i></a>
                            <form action="{{ route('admin.jadwals.destroy', $j) }}" method="POST" class="d-inline form-hapus">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('#tabelJadwal').DataTable({
            pageLength: 10,
            order: [[5, 'asc']],
            columnDefs: [{ orderable: false, targets: [0, 1, 10] }],
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data',
                infoFiltered: '(disaring dari _MAX_ data)',
                zeroRecords: 'Data tidak ditemukan',
                emptyTable: 'Belum ada data jadwal',
                paginate: { first: 'Awal', last: 'Akhir', next: 'Berikut', previous: 'Sebelum' }
            }
        });

        $('.form-hapus').on('submit', function (e) {
            if (!confirm('Yakin ingin menghapus jadwal ini? Foto juga akan ikut terhapus.')) {
                e.preventDefault();
            }
        });
    });
</script>
@endpush

