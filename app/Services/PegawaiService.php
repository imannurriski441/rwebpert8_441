<?php

namespace App\Services;

use App\Models\Pegawai;

class PegawaiService
{
    public function getAll()
    {
        return Pegawai::all();
    }

    public function getById($id)
    {
        return Pegawai::findOrFail($id);
    }

    public function create(array $data)
    {
        return Pegawai::create($data);
    }

    public function update($id, array $data)
    {
        $pegawai = Pegawai::findOrFail($id);
        $pegawai->update($data);

        return $pegawai;
    }

    public function delete($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        return $pegawai->delete();
    }
}