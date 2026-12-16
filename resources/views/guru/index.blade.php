@extends('layouts.app')

@section('title', 'Kelola Data Guru')

@push('styles')
<style>
    .toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin: 16px 0;
    }
    .btn {
        display: inline-block;
        padding: 7px 14px;
        border-radius: 5px;
        font-size: 13px;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }
    .btn-add {
        background-color: #4dd0f1;
        color: #111111;
        font-weight: bold;
    }
    .btn-edit {
        background-color: #fde047;
        color: #111111;
    }
    .btn-delete {
        background-color: #ef4444;
        color: #ffffff;
    }
    .admin-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    .admin-table th {
        background-color: #53d2f2;
        padding: 10px;
        text-align: left;
    }
    .admin-table td {
        padding: 10px;
        border-bottom: 1px solid #e5e7eb;
    }
    .admin-table tr:nth-child(even) {
        background-color: #f3f4f6;
    }
</style>
@endpush

@section('content')
    <h1 style="font-size:26px; margin-bottom:4px;">Kelola Data Guru</h1>
    <p style="font-size:13px; color:#4b5563;">Halo, {{ auth()->user()->name }} — kelola daftar guru PPLG di sini.</p>

    <div class="toolbar">
        <form action="{{ route('guru.index') }}" method="GET" style="display:flex; gap:8px;">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama/mapel..." style="padding:7px 12px; border:1px solid #9ca3af; border-radius:5px; font-size:13px;">
            <button type="submit" class="btn" style="background:#e5e7eb;">Cari</button>
        </form>

        <a href="{{ route('guru.create') }}" class="btn btn-add">+ Tambah Guru</a>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Guru</th>
                <th>Mata Pelajaran</th>
                <th style="width:160px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($gurus as $index => $guru)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $guru->nama_guru }}</td>
                    <td>{{ $guru->mata_pelajaran }}</td>
                    <td>
                        <a href="{{ route('guru.edit', $guru) }}" class="btn btn-edit">Edit</a>
                        <form action="{{ route('guru.destroy', $guru) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data guru ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;">Belum ada data guru.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection