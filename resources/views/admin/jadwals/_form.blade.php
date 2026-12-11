@php $edit = isset($jadwal); @endphp

@if ($errors->any())
    <div class="alert alert-krl-error">
        <strong><i class="bi bi-exclamation-triangle-fill"></i> Terdapat kesalahan input:</strong>
        <ul class="mb-0 mt-1 small">
            @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label" for="id_jadwal">ID Jadwal <span class="text-sage">*</span></label>
        @if ($edit)
            <input type="text" id="id_jadwal" class="form-control" value="{{ $jadwal->id_jadwal }}" readonly>
        @else
            <input type="text" name="id_jadwal" id="id_jadwal" class="form-control text-uppercase @error('id_jadwal') is-invalid @enderror" value="{{ old('id_jadwal') }}" placeholder="KA-1042" maxlength="20">
            @error('id_jadwal') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @endif
    </div>
    <div class="col-md-8">
        <label class="form-label" for="nama_kereta">Nama Kereta <span class="text-sage">*</span></label>
        <input type="text" name="nama_kereta" id="nama_kereta" class="form-control @error('nama_kereta') is-invalid @enderror" value="{{ old('nama_kereta', $jadwal->nama_kereta ?? '') }}" placeholder="Commuter Line Bogor">
        @error('nama_kereta') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="stasiun_awal">Stasiun Awal <span class="text-sage">*</span></label>
        <input type="text" name="stasiun_awal" id="stasiun_awal" class="form-control @error('stasiun_awal') is-invalid @enderror" value="{{ old('stasiun_awal', $jadwal->stasiun_awal ?? '') }}" placeholder="Stasiun Depok">
        @error('stasiun_awal') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="stasiun_tujuan">Stasiun Tujuan <span class="text-sage">*</span></label>
        <input type="text" name="stasiun_tujuan" id="stasiun_tujuan" class="form-control @error('stasiun_tujuan') is-invalid @enderror" value="{{ old('stasiun_tujuan', $jadwal->stasiun_tujuan ?? '') }}" placeholder="Stasiun Jakarta Kota">
        @error('stasiun_tujuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label" for="waktu_keberangkatan">Waktu Berangkat <span class="text-sage">*</span></label>
        <input type="time" name="waktu_keberangkatan" id="waktu_keberangkatan" class="form-control @error('waktu_keberangkatan') is-invalid @enderror" value="{{ old('waktu_keberangkatan', isset($jadwal) ? $jadwal->jam_berangkat : '') }}">
        @error('waktu_keberangkatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3">
        <label class="form-label" for="waktu_kedatangan">Waktu Tiba <span class="text-sage">*</span></label>
        <input type="time" name="waktu_kedatangan" id="waktu_kedatangan" class="form-control @error('waktu_kedatangan') is-invalid @enderror" value="{{ old('waktu_kedatangan', isset($jadwal) ? $jadwal->jam_tiba : '') }}">
        @error('waktu_kedatangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-2">
        <label class="form-label" for="peron">Peron</label>
        <input type="text" name="peron" id="peron" class="form-control @error('peron') is-invalid @enderror" value="{{ old('peron', $jadwal->peron ?? '') }}" placeholder="Peron 1">
        @error('peron') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="tarif">Tarif (Rp) <span class="text-sage">*</span></label>
        <input type="number" name="tarif" id="tarif" min="0" class="form-control @error('tarif') is-invalid @enderror" value="{{ old('tarif', $jadwal->tarif ?? 3000) }}">
        @error('tarif') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label" for="status">Status <span class="text-sage">*</span></label>
        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
            @foreach (\App\Models\Jadwal::STATUSES as $s)
                <option value="{{ $s }}" @selected(old('status', $jadwal->status ?? 'Tepat Waktu') === $s)>{{ $s }}</option>
            @endforeach
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-8">
        <label class="form-label" for="gambar">Foto Rangkaian KRL @unless($edit)<span class="text-sage">*</span>@endunless</label>
        <input type="file" name="gambar" id="gambar" accept=".jpg,.jpeg,.png" class="form-control @error('gambar') is-invalid @enderror">
        <div class="form-text text-soft">Format JPG/JPEG/PNG, maksimal 2 MB.{{ $edit ? ' Kosongkan jika tidak ingin mengganti foto.' : '' }}</div>
        @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <div class="meta-label mb-1">{{ $edit ? 'Foto saat ini / pratinjau foto baru' : 'Pratinjau foto' }}</div>
        <img id="preview" src="{{ $edit ? $jadwal->gambar_url : '' }}" alt="Pratinjau" class="rounded border" style="max-height:180px; {{ $edit ? '' : 'display:none;' }}">
    </div>
</div>

@push('scripts')
<script>
    $('#gambar').on('change', function () {
        const f = this.files[0];
        if (f) {
            $('#preview').attr('src', URL.createObjectURL(f)).show();
        }
    });
</script>
@endpush

