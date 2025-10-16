@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <!-- Header -->
    <div class="mb-4 text-center">
        <h1 class="h4 fw-bold text-dark mb-1">Edit Pengguna</h1>
        <p class="text-muted">Perbarui informasi pengguna</p>
    </div>

    <!-- Form Card -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('user.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Nama -->
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Mahasiswa</label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama', $user->nama) }}" required
                        class="form-control @error('nama') is-invalid @enderror"
                        placeholder="Masukkan nama lengkap">
                    @error('nama')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- NPM -->
                <div class="mb-3">
                    <label for="nim" class="form-label">NPM</label>
                    <input type="text" name="nim" id="nim" value="{{ old('nim', $user->nim) }}" required
                        class="form-control @error('nim') is-invalid @enderror"
                        placeholder="Masukkan NPM">
                    @error('nim')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Kelas -->
                <div class="mb-4">
                    <label for="kelas_id" class="form-label">Kelas</label>
                    <select name="kelas_id" id="kelas_id" required
                        class="form-select @error('kelas_id') is-invalid @enderror">
                        @foreach ($kelas as $kelasItem)
                            <option value="{{ $kelasItem->id }}"
                                {{ old('kelas_id', $user->kelas_id) == $kelasItem->id ? 'selected' : '' }}>
                                {{ $kelasItem->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                    @error('kelas_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-start gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i> Update
                    </button>
                    <a href="{{ route('user.index') }}" class="btn btn-secondary px-4">
                        <i class="bi bi-arrow-left me-1"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
