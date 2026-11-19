
@extends('layouts.app')

@section('title', 'Daftar Topik')

@section('content')

<div class="container">

    {{-- Form Pencarian --}}
    <form action="{{ route('topik.index') }}" method="GET">
        <input
            type="text"
            name="cari"
            placeholder="Cari topik..."
            value="{{ request('cari') }}"
        >
        <button type="submit" class="btn-cari">Cari</button>
    </form>

    {{-- Tombol Tambah di sebelah kanan --}}
    <div class="tambah-container">
        <a href="{{ route('topik.create') }}" class="btn-tambah">
            + Tambah Topik
        </a>
    </div>

    {{-- Tabel Daftar Topik --}}
    @if ($daftarTopik->isEmpty())
        <p>Tidak ada topik yang ditemukan.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Nama Topik</th>
                    <th>Rumpun Ilmu</th>
                    <th>Kata Kunci</th>
                    <th>Fokus Penelitian</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($daftarTopik as $topik)
                    <tr>
                        <td>{{ $topik->nama_topik }}</td>
                        <td>{{ $topik->rumpun_ilmu }}</td>
                        <td>{{ $topik->kata_kunci }}</td>
                        <td>{{ $topik->fokus_penelitian }}</td>
                        <td>
                            <a
                                href="{{ route('topik.edit', $topik->id) }}"
                                class="buttonedit"
                            >Edit</a>

                            <form action="{{ route('topik.destroy', $topik->id) }}"
                                method="POST"
                                style="display: inline;"
                                onsubmit="return confirm('Yakin ingin menghapus topik ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="buttonhapus">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</div>

@endsection
