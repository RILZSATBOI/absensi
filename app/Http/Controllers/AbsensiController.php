<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Models\Siswa;
use App\Models\Kelas;
// 1. Validasi token sudah dihapus dari 'use'
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AbsensiController extends Controller
{
    /**
     * Menampilkan daftar absensi siswa (untuk Admin/Guru)
     */
    public function index(Request $request)
    {
        $query = Absensi::with('siswa.kelas')->latest('tanggal');

        if ($request->filled('search')) {
            $query->whereHas('siswa', function($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%');
            });
        }

        $absensis = $query->paginate(15)->withQueryString();

        return view('absensis.index', compact('absensis'));
    }

    /**
     * Menampilkan form untuk menambah satu absensi (manual oleh Admin)
     */
    public function create()
    {
        $siswa = Siswa::orderBy('nama')->get();
        return view('absensis.create', compact('siswa'));
    }

    /**
     * Menyimpan satu data absensi (manual oleh Admin)
     */
    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'tanggal' => 'required|date|before_or_equal:today', 
            'status' => 'required|in:Hadir,Izin,Sakit,Alpa',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'tanggal.before_or_equal' => 'Anda tidak bisa memasukkan absensi untuk tanggal di masa depan.'
        ]);

        $tanggalInput = Carbon::parse($request->tanggal);
        $today = Carbon::today('Asia/Jakarta'); 

        $existingAttendance = Absensi::where('siswa_id', $request->siswa_id)
                                        ->where('tanggal', $tanggalInput)
                                        ->first();
        
        if ($existingAttendance) {
            return back()->withInput()->with('error', 'Siswa ini sudah diabsen pada tanggal tersebut.');
        }

        if ($tanggalInput->isSameDay($today) && $request->status == 'Hadir') {
            $now = Carbon::now('Asia/Jakarta');
            $startTime = $today->copy()->setTime(7, 0, 0); 
            $endTime = $today->copy()->setTime(8, 0, 0);   

            if (!$now->between($startTime, $endTime, true)) {
                return back()->withInput()->with('error', 'Absensi "Hadir" untuk HARI INI hanya bisa diinput antara pukul 07:00 dan 08:00.');
            }
        }

        Absensi::create($request->all());

        return redirect()->route('absensis.index')->with('success', 'Absensi berhasil ditambahkan!');
    }

    /**
     * Menampilkan halaman untuk memilih kelas (Absensi per Kelas oleh Guru)
     */
    public function createByClass(Request $request)
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $siswaDiKelas = collect();
        $selectedKelasId = $request->kelas_id;
        $selectedTanggal = $request->tanggal ?? Carbon::today('Asia/Jakarta')->format('Y-m-d');

        if ($selectedKelasId && $selectedTanggal) {
            if (Carbon::parse($selectedTanggal)->isFuture()) {
                 return back()->with('error', 'Anda tidak bisa melihat absensi untuk tanggal di masa depan.');
            }

            $siswaDiKelas = Siswa::where('kelas_id', $selectedKelasId)
                                ->with(['absensi' => function($query) use ($selectedTanggal) {
                                    $query->where('tanggal', $selectedTanggal);
                                }])
                                ->orderBy('nama')->get();
        }

        return view('absensis.create-by-class', compact('kelas', 'siswaDiKelas', 'selectedKelasId', 'selectedTanggal'));
    }

    /**
     * Menyimpan data absensi untuk satu kelas penuh (oleh Guru)
     */
    public function storeByClass(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date|before_or_equal:today',
            'kelas_id' => 'required|exists:kelas,id',
            'siswa' => 'required|array',
            'siswa.*.status' => 'required|in:Hadir,Izin,Sakit,Alpa',
            'siswa.*.keterangan' => 'nullable|string|max:255',
        ], [
            'tanggal.before_or_equal' => 'Anda tidak bisa memasukkan absensi untuk tanggal di masa depan.'
        ]);

        $tanggalInput = Carbon::parse($request->tanggal);
        $today = Carbon::today('Asia/Jakarta');

        if ($tanggalInput->isSameDay($today)) {
            $now = Carbon::now('Asia/Jakarta');
            $startTime = $today->copy()->setTime(7, 0, 0);
            $endTime = $today->copy()->setTime(8, 0, 0);

            if (!$now->between($startTime, $endTime, true)) {
                return back()->withInput()->with('error', 'Absensi untuk HARI INI hanya bisa dilakukan antara pukul 07:00 dan 08:00.');
            }
        }

        $skippedCount = 0;
        $successCount = 0;
        DB::beginTransaction();
        try {
            foreach ($request->siswa as $siswa_id => $data) {
                $existingAttendance = Absensi::where('siswa_id', $siswa_id)
                                            ->where('tanggal', $request->tanggal)
                                            ->first();
                
                if ($existingAttendance) {
                    $skippedCount++;
                    continue; 
                }

                Absensi::create([
                    'siswa_id' => $siswa_id,
                    'tanggal' => $request->tanggal,
                    'status' => $data['status'],
                    'keterangan' => $data['keterangan'],
                ]);
                $successCount++;
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }

        $message = "Berhasil menyimpan absensi untuk {$successCount} siswa.";
        if ($skippedCount > 0) {
            $message .= " {$skippedCount} siswa dilewati karena sudah diabsen sebelumnya pada tanggal ini.";
        }

        return redirect()->route('absensis.index')->with('success', $message);
    }

    /**
     * Menampilkan halaman absensi mandiri untuk SISWA
     */
    public function createMandiri()
    {
        $user = Auth::user();
        if (!$user->siswa) {
            return redirect()->route('dashboard')->with('error', 'Akun Anda tidak terhubung dengan data siswa.');
        }

        $siswa = $user->siswa;
        $today = Carbon::today('Asia/Jakarta');
        $now = Carbon::now('Asia/Jakarta');

        $startTime = $today->copy()->setTime(7, 0, 0);
        $endTime = $today->copy()->setTime(8, 0, 0);
        
        $isWithinTime = $now->between($startTime, $endTime, true);

        $existingAbsensi = Absensi::where('siswa_id', $siswa->id)
            ->where('tanggal', $today)
            ->first();

        return view('absensis.mandiri', [
            'siswa' => $siswa,
            'today' => $today->format('Y-m-d'),
            'isWithinTime' => $isWithinTime,
            'alreadyCheckedIn' => $existingAbsensi,
            'existingAbsensi' => $existingAbsensi,
        ]);
    }

    /**
     * Menyimpan data absensi mandiri dari SISWA
     */
    public function storeMandiri(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today('Asia/Jakarta');
        $now = Carbon::now('Asia/Jakarta');

        if (!$user->siswa) {
             return back()->with('error', 'Akun Anda tidak terhubung dengan profil siswa.');
        }
        $secure_siswa_id = $user->siswa->id;
        
        $startTime = $today->copy()->setTime(7, 0, 0);
        $endTime = $today->copy()->setTime(8, 0, 0);
        if (!$now->between($startTime, $endTime, true)) {
            return back()->with('error', 'Waktu absensi sudah habis (07:00 - 08:00).');
        }

        $existingAbsensi = Absensi::where('siswa_id', $secure_siswa_id)
                                ->where('tanggal', $today)
                                ->first();
        if ($existingAbsensi) {
            return back()->with('error', 'Anda sudah melakukan absensi hari ini.');
        }

        // --- VALIDASI TELAH DIPERBARUI (TOKEN DIHAPUS) ---
        $request->validate([
            'status' => 'required|in:Hadir,Izin,Sakit',
            'keterangan' => 'nullable|string|max:255',
            // Baris validasi token sudah dihapus
        ]);
        // --- SELESAI ---

        Absensi::create([
            'siswa_id' => $secure_siswa_id, 
            'tanggal' => $today,
            'status' => $request->status,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('absensi.create.mandiri')->with('success', 'Absensi berhasil dicatat!');
    }

    /**
     * Menghapus data absensi (Hanya Admin)
     */
    public function destroy(Absensi $absensi)
    {
        $absensi->delete();
        return redirect()->route('absensis.index')->with('success', 'Data absensi berhasil dihapus.');
    }
}


