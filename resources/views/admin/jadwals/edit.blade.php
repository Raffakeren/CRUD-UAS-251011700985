@extends('layouts.app')
@section('title', 'Edit Jadwal')

@section('content')
<div class="card card-slate">
    <div class="card-header py-3"><h1 class="h5 mb-0"><i class="bi bi-pencil-square text-sage"></i> Edit Jadwal {{ $jadwal->id_jadwal }}</h1></div>
    <div class="card-body">
        <form action="{{ route('admin.jadwals.update', $jadwal) }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf @method('PUT')
            @include('admin.jadwals._form')
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-sage"><i class="bi bi-save-fill"></i> Perbarui</button>
                <a href="{{ route('admin.jadwals.index') }}" class="btn btn-outline-mint">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

