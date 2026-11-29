@extends('layouts.app')

@section('title', 'Leaderboard')

@section('content')
    <h4 class="fw-bold mb-3" style="color: #455A64;">
        🏆 Leaderboard {{ $kelas->nama_kelas }}
    </h4>
    
    <div class="card-custom p-3">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Nama</th>
                    <th>Total Poin</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leaderboard as $index => $row)
                    <tr class="{{ $row->siswa_id == Auth::id() ? 'table-primary' : '' }}">
                        <td>
                            @if($index == 0) 🥇
                            @elseif($index == 1) 🥈
                            @elseif($index == 2) 🥉
                            @else {{ $index + 1 }}
                            @endif
                        </td>
                        <td>{{ $row->siswa->name ?? '-' }}</td>
                        <td><strong>{{ $row->total_poin }}</strong></td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection