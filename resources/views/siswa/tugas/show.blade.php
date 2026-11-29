@extends('layouts.app')

@section('title', 'Kumpulkan Tugas')

@section('content')
    <h4 class="fw-bold mb-3" style="color: #455A64;">
        <i class="fas fa-upload me-2"></i>Kumpulkan Tugas
    </h4>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card-custom p-4" style="max-width: 600px;">
        <h5 class="fw-bold">{{ $tugas->judul }}</h5>
        <p class="text-muted mb-1">Deadline: {{ \Carbon\Carbon::parse($tugas->deadline)->format('d M Y, H:i') }}</p>
        <p class="text-muted mb-3">Poin Maksimal: {{ $tugas->poin_max }}</p>

        @if($tugas->deskripsi)
            <div class="alert alert-info">{{ $tugas->deskripsi }}</div>
        @endif

        <form method="POST" action="{{ route('siswa.tugas.store', $tugas->id) }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">File Jawaban</label>
                <input type="file" name="file_jawaban" class="form-control" required>
                <small class="text-muted">Format: PDF, DOC, JPG, PNG (Max 10MB)</small>
            </div>

            <button type="submit" class="btn-edu-primary"><i class="fas fa-paper-plane me-1"></i> Kumpulkan</button>
            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary rounded-pill ms-2">Batal</a>
        </form>
    </div>
@endsection