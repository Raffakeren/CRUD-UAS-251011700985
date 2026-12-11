@extends('layouts.app')
@section('title', 'Tambah Jadwal')

@section('content')
<div class="card card-slate">
    <div class="card-header py-3"><h1 class="h5 mb-0"><i class="bi bi-plus-circle-fill text-sage"></i> Tambah Jadwal KRL</h1></div>
    <div class="card-body">
        <form action="{{ route('admin.jadwals.store') }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @include('admin.jadwals._form')
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-sage"><i class="bi bi-save-fill"></i> Simpan</button>
                <a href="{{ route('admin.jadwals.index') }}" class="btn btn-outline-mint">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

