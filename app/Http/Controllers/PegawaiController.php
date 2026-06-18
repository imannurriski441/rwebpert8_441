<?php

namespace App\Http\Controllers;

use App\Services\PegawaiService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PegawaiController extends Controller
{
    protected $pegawaiService;

    // Menghubungkan Controller dengan PegawaiService
    public function __construct(PegawaiService $pegawaiService)
    {
        $this->pegawaiService = $pegawaiService;
    }

    // Mengambil semua data pegawai dari database
    public function index()
    {
        return response()->json($this->pegawaiService->getAll(), 200);
    }

    // Menyimpan data pegawai baru dengan VALIDASI ketat sesuai modul
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip'          => 'required|numeric|digits_between:8,18|unique:pegawais,nip',
            'nama_lengkap' => 'required|string|min:3|max:100',
            'jabatan'      => 'required|string|min:3|max:50',
            'email'        => 'required|email|unique:pegawais,email',
        ]);

        $pegawai = $this->pegawaiService->create($validated);
        return response()->json(['message' => 'Pegawai berhasil ditambahkan', 'data' => $pegawai], 201);
    }

    // Mengambil satu data pegawai berdasarkan ID
    public function show($id)
    {
        return response()->json($this->pegawaiService->getById($id), 200);
    }

    // Mengupdate data pegawai berdasarkan ID
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nip'          => ['required', 'numeric', 'digits_between:8,18', Rule::unique('pegawais')->ignore($id)],
            'nama_lengkap' => 'required|string|min:3|max:100',
            'jabatan'      => 'required|string|min:3|max:50',
            'email'        => ['required', 'email', Rule::unique('pegawais')->ignore($id)],
        ]);

        $pegawai = $this->pegawaiService->update($id, $validated);
        return response()->json(['message' => 'Pegawai berhasil diupdate', 'data' => $pegawai], 200);
    }

    // Menghapus data pegawai
    public function destroy($id)
    {
        $this->pegawaiService->delete($id);
        return response()->json(['message' => 'Pegawai berhasil dihapus'], 200);
    }
}