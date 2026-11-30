@extends('layouts.app')

@section('title', 'Tambah Topik')

@section('content')
<div class="card">
    <a href="{{ route('topik.index') }}" class="back-arrow" title="Kembali ke daftar topik">←</a>

    <h3>Form Tambah Topik</h3>

    <form action="{{ route('topik.store') }}" method="POST">
        @csrf
        @include('topik._form')
    </form>
</div>
@endsection