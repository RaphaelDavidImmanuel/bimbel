<?php
namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\LaporanMengajar;
use Illuminate\Http\Request;
use Carbon\Carbon;

class GuruLaporanController extends Controller
{
    private function getGuru()
    {
        return Guru::where('user_id', auth()->id())->firstOrFail();
    }

    // Menampilkan daftar jadwal dan laporan milik guru
    public function index()
    {
        $guru = $this->getGuru();

        $jadwals = Jadwal::with(['murid', 'laporanMengajar'])
            ->where('guru_id', $guru->id)
            ->latest()
            ->get();

        $laporans = LaporanMengajar::with(['murid', 'jadwal'])
            ->where('guru_id', $guru->id)
            ->latest()
            ->paginate(10);

        return view('guru.laporan.index', compact(
            'guru',
            'jadwals',
            'laporans'
        ));
    }

    // Menampilkan form laporan
    public function create($jadwalId)
    {
        $guru = $this->getGuru();

        $jadwal = Jadwal::with('murid')
            ->where('guru_id', $guru->id)
            ->findOrFail($jadwalId);

        if ($jadwal->laporanMengajar()->exists()) {
            return redirect()
                ->route('guru.laporan.index')
                ->with('error', 'Jadwal ini sudah memiliki laporan.');
        }

        return view('guru.laporan.create', compact('jadwal'));
    }

    // Menyimpan laporan mengajar
    public function store(Request $request, $jadwalId)
    {
        $guru = $this->getGuru();

        $jadwal = Jadwal::where('guru_id', $guru->id)
            ->findOrFail($jadwalId);

        if ($jadwal->laporanMengajar()->exists()) {
            return redirect()
                ->route('guru.laporan.index')
                ->with('error', 'Jadwal ini sudah memiliki laporan.');
        }

        $validated = $request->validate([
        'tanggal' => 'required|date',
        'jam_mulai' => 'required|date_format:H:i',
        'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
        'materi' => 'required|string',
        'catatan' => 'nullable|string',
    ], [
        'tanggal.required' => 'Tanggal mengajar wajib diisi.',
        'jam_mulai.required' => 'Jam mulai wajib diisi.',
        'jam_selesai.required' => 'Jam selesai wajib diisi.',
        'jam_selesai.after' => 'Jam selesai harus lebih besar daripada jam mulai.',
        'materi.required' => 'Materi pembelajaran wajib diisi.',
    ]);

        return redirect()
            ->route('guru.laporan.index')
            ->with('success', 'Laporan mengajar berhasil dikirim.');
    }
}
