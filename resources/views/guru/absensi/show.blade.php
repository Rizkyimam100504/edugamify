@extends('layouts.plain')

@section('title', 'Detail Absensi')

@section('content')
    <h4 class="fw-bold mb-3" style="color: #455A64;">
        <i class="fas fa-clipboard-check me-2"></i>Detail Absensi
    </h4>

    <div class="card-custom p-3 mb-3">
        <p><strong>Kelas:</strong> {{ $absensi->kelas->nama_kelas }} ({{ $absensi->kelas->kode_kelas }})</p>
        <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($absensi->tanggal_absensi)->format('d M Y') }}</p>
        <p><strong>Jam:</strong> {{ \Carbon\Carbon::parse($absensi->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($absensi->jam_selesai)->format('H:i') }}</p>
        <p><strong>Status:</strong> 
            @if($absensi->isDibuka())
                🟢 Dibuka
                <form method="POST" action="{{ route('guru.absensi.tutup', $absensi->id) }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill ms-2">Tutup</button>
                </form>
            @else
                🔴 Ditutup
            @endif
        </p>
        <p><strong>Link Absensi:</strong> 
            <a href="{{ route('siswa.absensi.checkin', $absensi->token_absensi) }}" target="_blank">
                {{ route('siswa.absensi.checkin', $absensi->token_absensi) }}
            </a>
        </p>
    </div>

    <h5 class="fw-bold" style="color: #455A64;">
        <i class="fas fa-users me-2"></i>Kehadiran Siswa
    </h5>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Status</th>
                    <th>Waktu Check-in</th>
                    <th>Lokasi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($absensi->kelas->siswa as $index => $siswa)
                    @php
                        $checkin = $absensi->absensiSiswa->where('siswa_id', $siswa->id)->first();
                    @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $siswa->name }}</td>
                        <td>
                            @if($checkin)
                                <span class="badge bg-success">✅ Hadir</span>
                            @else
                                <span class="badge bg-danger">❌ Alpha</span>
                            @endif
                        </td>
                        <td>
                            {{ $checkin ? \Carbon\Carbon::parse($checkin->waktu_absensi)->format('H:i') : '-' }}
                        </td>
                        <td>
                            @if($checkin && $checkin->latitude)
                                <a href="https://www.google.com/maps?q={{ $checkin->latitude }},{{ $checkin->longitude }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill">
                                    <i class="fas fa-map-marker-alt me-1"></i> Lihat
                                </a>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <a href="javascript:history.back()" class="btn btn-outline-secondary rounded-pill mt-3">← Kembali</a>
@endsection