@extends('layouts.guru')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-file-alt text-primary"></i>
        <b>Laporan Mengajar</b>
    </h1>

    {{-- Pesan sukses --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pesan error --}}
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Daftar Jadwal --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Daftar Jadwal Mengajar
            </h6>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>Hari</th>
                            <th>Jam</th>
                            <th>Murid</th>
                            <th>Mata Pelajaran</th>
                            <th>Status Laporan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($jadwals as $jadwal)
                            <tr>
                                <td>
                                    <span class="badge badge-primary px-3 py-2">
                                        {{ $jadwal->hari }}
                                    </span>
                                </td>

                                <td>
                                    <i class="fas fa-clock text-warning"></i>
                                    {{ \Carbon\Carbon::parse($jadwal->jam)->format('H:i') }}
                                </td>

                                <td>
                                    <i class="fas fa-user-graduate text-success"></i>
                                    {{ $jadwal->murid->nama_murid ?? '-' }}
                                </td>

                                <td>
                                    <span class="badge badge-info px-3 py-2">
                                        {{ $jadwal->mata_pelajaran }}
                                    </span>
                                </td>

                                <td>
                                    @if ($jadwal->laporanMengajar)
                                        <span class="badge badge-success px-3 py-2">
                                            Sudah Dilaporkan
                                        </span>
                                    @else
                                        <span class="badge badge-warning px-3 py-2">
                                            Belum Dilaporkan
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if (!$jadwal->laporanMengajar)
                                        <a href="{{ route('guru.laporan.create', $jadwal->id) }}"
                                            class="btn btn-sm btn-primary">
                                            <i class="fas fa-plus"></i>
                                            Buat Laporan
                                        </a>
                                    @else
                                        <button class="btn btn-sm btn-secondary" disabled>
                                            <i class="fas fa-check"></i>
                                            Selesai
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <i class="fas fa-calendar-times fa-2x text-secondary mb-2"></i>
                                    <br>
                                    Belum ada jadwal mengajar
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Riwayat Laporan --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Riwayat Laporan Mengajar
            </h6>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>Tanggal</th>
                            <th>Murid</th>
                            <th>Mata Pelajaran</th>
                            <th>Materi</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($laporans as $laporan)
                            <tr>
                                <td>
                                    {{ \Carbon\Carbon::parse($laporan->tanggal)->format('d-m-Y') }}
                                </td>

                                <td>
                                    {{ $laporan->murid->nama_murid ?? '-' }}
                                </td>

                                <td>
                                    {{ $laporan->jadwal->mata_pelajaran ?? '-' }}
                                </td>

                                <td>
                                    {{ $laporan->materi ?? '-' }}
                                </td>

                                <td>
                                    @if ($laporan->status == 'Selesai')
                                        <span class="badge badge-success px-3 py-2">
                                            Selesai
                                        </span>
                                    @else
                                        <span class="badge badge-warning px-3 py-2">
                                            {{ $laporan->status }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    Belum ada riwayat laporan mengajar
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-3">
                {{ $laporans->links() }}
            </div>
        </div>
    </div>
@endsection
