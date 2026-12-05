@extends('layouts.app')

@section('title', 'Beranda - TATU Data Mahasiswa TA')

@push('styles')
<style>
    .card { background: white; padding: 24px; border-radius: 8px; border: 1px solid #e5e5e5; }
    .header-section { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px; }
    .btn { padding: 8px 14px; border-radius: 6px; font-size: 13px; font-weight: bold; cursor: pointer; text-decoration: none; display: inline-block; border: none; }
    .btn-tambah { background-color: #b00f0f; color: white; }
    .btn-edit { background-color: #ffc107; color: #000; margin-right: 4px; }
    .btn-hapus { background-color: #dc3545; color: white; }
    .table-responsive { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; font-size: 14px; margin-top: 10px; }
    th, td { padding: 12px; border: 1px solid #e5e5e5; text-align: left; }
    th { background-color: #f1f3f5; font-weight: 600; white-space: nowrap; }
    tr:hover { background-color: #f8f9fa; }
</style>
@endpush

@section('content')
<div class="card">
    <div class="header-section">
        <h2>Daftar Mahasiswa Peserta TA</h2>
        
        {{-- Tombol Tambah HANYA untuk Admin --}}
        @if(auth()->check() && auth()->user()->role === 'admin')
            <a href="{{ route('mahasiswa.create') }}" class="btn btn-tambah">+ Tambah Mahasiswa</a>
        @endif
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama Lengkap</th>
                    <th>Fakultas</th>
                    <th>Jurusan</th>
                    <th>Angkatan</th>
                    <th>SKS Lulus</th>
                    <th>Judul TA</th>
                    <th>Status</th>
                    {{-- Kolom Aksi HANYA untuk Admin --}}
                    @if(auth()->check() && auth()->user()->role === 'admin')
                        <th>Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($mahasiswa as $index => $row)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $row->nim }}</td>
                        <td>{{ $row->nama }}</td>
                        <td>{{ $row->fakultas }}</td>
                        <td>{{ $row->jurusan }}</td>
                        <td>{{ $row->angkatan }}</td>
                        <td>{{ $row->sks_lulus }}</td>
                        <td>{{ $row->judul_ta }}</td>
                        <td>{{ ucfirst($row->status) }}</td>
                        
                        {{-- Tombol Edit & Hapus HANYA untuk Admin --}}
                        @if(auth()->check() && auth()->user()->role === 'admin')
                            <td style="white-space: nowrap;">
                                <a href="{{ route('mahasiswa.edit', $row->id) }}" class="btn btn-edit">Edit</a>
                                <form action="{{ route('mahasiswa.destroy', $row->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-hapus">Hapus</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        {{-- Colspan menyesuaikan: 10 jika admin, 9 jika user biasa --}}
                        <td colspan="{{ auth()->check() && auth()->user()->role === 'admin' ? 10 : 9 }}" style="text-align: center; color: #777;">
                            @if(auth()->check() && auth()->user()->role === 'admin')
                                Belum ada data di database. Klik tombol <b>+ Tambah Mahasiswa</b> di atas.
                            @else
                                Belum ada data di database.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection