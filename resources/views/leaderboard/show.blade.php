@extends('layouts.app')

@section('title', 'Leaderboard - ' . $kelas->nama_kelas)

@section('content')
    <h4 class="fw-bold mb-3" style="color: #455A64;">
        <i class="fas fa-trophy me-2"></i>Leaderboard {{ $kelas->nama_kelas }}
    </h4>
    <p class="text-muted">Kode: {{ $kelas->kode_kelas }} | Tahun: {{ $kelas->tahun_ajaran }}</p>

    <div class="card-custom p-3">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Peringkat</th>
                    <th>Nama Siswa</th>
                    <th>Total Poin</th>
                    <th>Kuis Selesai</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leaderboard as $index => $row)
                    <tr class="{{ $index == 0 ? 'table-warning' : '' }}">
                        <td>
                            @if($index == 0) 🥇
                            @elseif($index == 1) 🥈
                            @elseif($index == 2) 🥉
                            @else {{ $index + 1 }}
                            @endif
                        </td>
                        <td>{{ $row->name }}</td>
                        <td><strong>{{ $row->total_poin }}</strong></td>
                        <td>{{ $row->total_kuis }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Belum ada data kuis.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary rounded-pill mt-3">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
@endsection