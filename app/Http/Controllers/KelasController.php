<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Dosen;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil semua data kelas beserta relasi dosen dan mata kuliahnya
        return view('kelas.index', [
            'data_kelas' => Kelas::with(['dosen', 'mataKuliah'])->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kelas.create', [
            'dosen' => Dosen::all(),
            'mata_kuliah' => MataKuliah::all(),
            'hari' => ['senin', 'selasa', 'rabu', 'kamis', 'jumat'],
            'jam' => ['08:00 - 09:40', '09:50 - 11:30', '12:30 - 14:10', '17:00 - 18:40', '19:00 - 20:40']
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input wajib sesuai blueprint tabel
        $request->validate([
            'kode_kelas' => 'required',
            'kode_mata_kuliah' => 'required',
            'kode_dosen' => 'required',
            'hari' => 'required',
            'jam' => 'required',
            'tahun_ajaran' => 'required',
            'ruang_kelas' => 'required',
            'jumlah_max' => 'required|integer',
            'semester' => 'required',
        ]);

        // Cek double jadwal untuk Dosen (Unique Constraint)
        $cekDosen = Kelas::where('kode_dosen', $request->kode_dosen)
            ->where('hari', $request->hari)
            ->where('jam', $request->jam)
            ->where('tahun_ajaran', $request->tahun_ajaran)
            ->where('semester', $request->semester)
            ->exists();

        // Cek double jadwal untuk Ruangan (Unique Constraint)
        $cekRuangan = Kelas::where('ruang_kelas', $request->ruang_kelas)
            ->where('hari', $request->hari)
            ->where('jam', $request->jam)
            ->where('tahun_ajaran', $request->tahun_ajaran)
            ->where('semester', $request->semester)
            ->exists();

        if ($cekDosen) {
            return redirect()->back()->withInput()->withErrors(['error' => 'Dosen sudah memiliki jadwal di waktu tersebut!']);
        }

        if ($cekRuangan) {
            return redirect()->back()->withInput()->withErrors(['error' => 'Ruangan sudah terpakai di waktu tersebut!']);
        }

        // Ambil semua data input kecuali token (sama seperti gaya codingmu)
        $data = $request->except('_token');

        Kelas::create($data);

        // Redirect menggunakan action ke halaman index kelas
        return redirect()->action([KelasController::class, 'index'])->with('success', 'Kelas berhasil ditambahkan.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Kelas::find($id)->delete();

        return redirect()->action([KelasController::class, 'index'])->with('success', 'Kelas berhasil dihapus.');
    }
}