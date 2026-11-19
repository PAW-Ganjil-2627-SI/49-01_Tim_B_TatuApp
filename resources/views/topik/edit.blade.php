@extends('layouts.app')

@section('title', 'Edit Topik')

@section('content')
<div class="card">
    <a href="{{ route('topik.index') }}" class="back-arrow" title="Kembali ke daftar topik">←</a>

    <h3>Form Edit Topik</h3>

    <form action="{{ route('topik.update', $topik) }}" method="POST">
        @csrf
        @method('PUT')
        @include('topik._form')
    </form>
</div>
@endsection