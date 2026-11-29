@extends('layouts.plain')

@section('title', 'Buat Absensi')

@section('content')
    <h4 class="fw-bold mb-3" style="color: #455A64;">
        <i class="fas fa-clipboard-list me-2"></i>Buat Absensi Baru
    </h4>

    <div class="card-custom p-4" style="max-width: 600px;">
        <form method="POST" action="{{ route('guru.absensi.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Pilih Kelas</label>
                <select name="kelas_id" class="form-select" required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kelas }} ({{ $k->kode_kelas }})</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Jam Mulai</label>
                <input type="datetime-local" name="jam_mulai" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Jam Selesai</label>
                <input type="datetime-local" name="jam_selesai" class="form-control" required>
            </div>
            <button type="submit" class="btn-edu-primary"><i class="fas fa-save me-1"></i> Buat Absensi</button>
            <a href="javascript:history.back()" class="btn btn-outline-secondary rounded-pill ms-2">Batal</a>
        </form>
    </div>
@endsection