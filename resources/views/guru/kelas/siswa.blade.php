@extends('layouts.plain')

@section('title', 'Daftar Siswa - ' . $kelas->nama_kelas)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold" style="color: #455A64;">
            <i class="fas fa-users me-2"></i>Daftar Siswa
        </h4>
        <a href="javascript:history.back()" class="btn btn-outline-secondary rounded-pill">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card-custom p-3 mb-3">
        <h5 class="fw-bold">{{ $kelas->nama_kelas }} 
            <span class="badge bg-primary ms-2">{{ $kelas->kode_kelas }}</span>
        </h5>
        <p class="text-muted small">Tahun Ajaran: {{ $kelas->tahun_ajaran }} | Total Siswa: {{ $kelas->siswa->count() }}</p>
    </div>

    @if($kelas->siswa->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Bergabung Pada</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kelas->siswa as $index => $siswa)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $siswa->name }}</td>
                            <td>{{ $siswa->email }}</td>
                            <td>{{ \Carbon\Carbon::parse($siswa->pivot->bergabung_pada)->format('d M Y, H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="card-custom p-4 text-center">
            <p class="text-muted">Belum ada siswa yang bergabung di kelas ini.</p>
        </div>
    @endif
@endsection