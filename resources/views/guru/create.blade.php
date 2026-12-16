{{-- resources/views/guru/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Tambah Data Guru')

@section('content')
    <h1 style="font-size:24px; margin-bottom:16px;">Tambah Data Guru</h1>

    <form action="{{ route('guru.store') }}" method="POST" style="max-width:460px;">
        @csrf
        <div style="margin-bottom:14px;">
            <label style="display:block; font-size:13px; font-weight:bold; margin-bottom:5px;">Nama Guru</label>
            <input type="text" name="nama_guru" value="{{ old('nama_guru') }}" required style="width:100%; padding:9px; border:1px solid #9ca3af; border-radius:5px;">
        </div>

        <div style="margin-bottom:16px;">
            <label style="display:block; font-size:13px; font-weight:bold; margin-bottom:5px;">Mata Pelajaran</label>
            <input type="text" name="mata_pelajaran" value="{{ old('mata_pelajaran') }}" required style="width:100%; padding:9px; border:1px solid #9ca3af; border-radius:5px;">
        </div>

        <button type="submit" style="padding:9px 18px; background:#4dd0f1; border:none; border-radius:5px; font-weight:bold; cursor:pointer;">Simpan</button>
        <a href="{{ route('guru.index') }}" style="margin-left:10px; font-size:13px; color:#374151;">Batal</a>
    </form>
@endsection