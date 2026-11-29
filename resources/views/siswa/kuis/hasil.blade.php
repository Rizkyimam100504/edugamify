@extends('layouts.app')

@section('title', 'Hasil Kuis')

@section('content')
    <div class="text-center">
        <h4 class="fw-bold mb-2" style="color: #455A64;">🎉 Kuis Selesai!</h4>
        <p class="text-muted">{{ $kuis->judul }}</p>
        <div style="width: 120px; height: 120px; border-radius: 50%; background: linear-gradient(135deg, #1a73e8, #0f9d58); color: white; display: inline-flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: 700; margin: 15px;">
            {{ $totalPoin }}
        </div>
        <h5 class="fw-bold" style="color: #0f9d58;">Nilai: {{ $totalPoin >= 90 ? 'Memuaskan' : ($totalPoin >= 75 ? 'Bagus' : ($totalPoin >= 60 ? 'Cukup' : 'Kurang')) }}</h5>
        <div class="row mt-4 text-start justify-content-center">
            <div class="col-md-6">
                <table class="table table-bordered">
                    <tr><td><strong>Benar</strong></td><td>{{ $totalBenar }} / {{ $totalSoal }}</td></tr>
                    <tr><td><strong>Poin</strong></td><td>{{ $totalPoin }}</td></tr>
                </table>
                <a href="{{ route('siswa.dashboard') }}" class="btn-edu-primary">Kembali ke Dashboard</a>
            </div>
        </div>
    </div>
@endsection