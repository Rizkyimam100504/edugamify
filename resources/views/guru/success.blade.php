@extends('layouts.plain')

@section('content')
<div class="text-center mt-5">
    <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
    <h4 class="fw-bold">Berhasil!</h4>
    <p>{{ session('success') ?? 'Aksi berhasil dilakukan.' }}</p>
    <a href="javascript:void(0)" onclick="window.parent.location.href='{{ route('guru.dashboard') }}'" class="btn btn-primary rounded-pill mt-3">Kembali ke Dashboard</a>
</div>
@endsection