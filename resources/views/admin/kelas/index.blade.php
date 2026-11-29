@extends('layouts.admin')
@section('title', 'Data Kelas')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold" style="color: #455A64;">
            <i class="fas fa-door-open me-2"></i>Data Kelas
        </h4>
        <a href="{{ route('admin.kelas.create') }}" class="btn-edu-primary">
            <i class="fas fa-plus me-1"></i> Buat Kelas
        </a>
    </div>

    @forelse($kelas as $k)
        <div class="card border-0 shadow-sm rounded-4 p-3 mb-2">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold">{{ $k->nama_kelas }}
                        <span class="badge bg-primary ms-2">{{ $k->kode_kelas }}</span>
                    </h6>
                    <p class="text-muted small mb-0">
                        Guru: {{ $k->guru->name ?? '-' }} | Tahun: {{ $k->tahun_ajaran }}
                    </p>
                </div>
                <form method="POST" action="{{ route('admin.kelas.destroy', $k->id) }}" onsubmit="return confirm('Yakin hapus kelas ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill">
                        <i class="fas fa-trash me-1"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="card border-0 shadow-sm rounded-4 p-4 text-center">
            <p class="text-muted">Belum ada kelas.</p>
        </div>
    @endforelse
@endsection