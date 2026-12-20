@extends('layouts.guru')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-file-alt text-primary"></i>
        <b>Buat Laporan Mengajar</b>
    </h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Form Laporan Mengajar
            </h6>
        </div>

        <div class="card-body">

            {{-- Informasi Jadwal --}}
            <div class="alert alert-info">
                <h6 class="font-weight-bold">
                    Informasi Jadwal
                </h6>

                <p class="mb-1">
                    <strong>Nama Murid:</strong>
                    {{ $jadwal->murid->nama_murid ?? '-' }}
                </p>

                <p class="mb-1">
                    <strong>Mata Pelajaran:</strong>
                    {{ $jadwal->mata_pelajaran }}
                </p>

                <p class="mb-1">
                    <strong>Hari:</strong>
                    {{ $jadwal->hari }}
                </p>

                <p class="mb-0">
                    <strong>Jam Jadwal:</strong>
                    {{ \Carbon\Carbon::parse($jadwal->jam)->format('H:i') }}
                </p>
            </div>

            <form action="{{ route('guru.laporan.store', $jadwal->id) }}" method="POST">

                @csrf

                {{-- Tanggal --}}
                <div class="form-group mb-3">
                    <label for="tanggal">
                        Tanggal Mengajar
                    </label>

                    <input type="date" name="tanggal" id="tanggal"
                        class="form-control @error('tanggal') is-invalid @enderror"
                        value="{{ old('tanggal', date('Y-m-d')) }}" required>

                    @error('tanggal')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Jam Mulai --}}
                <div class="form-group mb-3">
                    <label for="jam_mulai">
                        Jam Mulai
                    </label>

                    <input type="time" name="jam_mulai" id="jam_mulai"
                        class="form-control @error('jam_mulai') is-invalid @enderror"
                        value="{{ old('jam_mulai', \Carbon\Carbon::parse($jadwal->jam)->format('H:i')) }}" required>

                    @error('jam_mulai')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Jam Selesai --}}
                <div class="form-group mb-3">
                    <label for="jam_selesai">
                        Jam Selesai
                    </label>

                    <input type="time" name="jam_selesai" id="jam_selesai"
                        class="form-control @error('jam_selesai') is-invalid @enderror" value="{{ old('jam_selesai') }}"
                        required>

                    @error('jam_selesai')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Materi --}}
                <div class="form-group mb-3">
                    <label for="materi">
                        Materi yang Diajarkan
                    </label>

                    <textarea name="materi" id="materi" rows="4" class="form-control @error('materi') is-invalid @enderror"
                        placeholder="Tuliskan materi yang diajarkan..." required>{{ old('materi') }}</textarea>

                    @error('materi')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Catatan --}}
                <div class="form-group mb-4">
                    <label for="catatan">
                        Catatan Mengajar
                    </label>

                    <textarea name="catatan" id="catatan" rows="4" class="form-control @error('catatan') is-invalid @enderror"
                        placeholder="Tuliskan perkembangan atau catatan murid...">{{ old('catatan') }}</textarea>

                    @error('catatan')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-between">
                    <a href="{{ route('guru.laporan.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i>
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i>
                        Kirim Laporan
                    </button>
                </div>

            </form>
        </div>
    </div>
@endsection
