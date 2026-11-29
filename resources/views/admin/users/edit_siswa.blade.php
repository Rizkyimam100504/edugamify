@extends('layouts.admin')
@section('title', 'Edit Siswa')
@section('content')
    <h4 class="fw-bold mb-3" style="color: #455A64;">Edit Siswa</h4>
    <div class="card-custom p-4" style="max-width: 500px;">
        <form method="POST" action="{{ route('admin.siswa.update', $user->id) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password Baru (kosongkan jika tidak diganti)</label>
                <input type="password" name="password" class="form-control">
            </div>
            <button type="submit" class="btn-edu-primary">Simpan Perubahan</button>
            <a href="{{ route('admin.siswa') }}" class="btn btn-outline-secondary rounded-pill ms-2">Batal</a>
        </form>
    </div>
@endsection