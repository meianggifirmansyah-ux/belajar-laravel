<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SuratKeluarController extends Controller
{
    private function dataSurat(): array
    {
        return [
            1 => [
                'id' => 1,
                'nomor_surat' => '001/FT-KEL/X/2026',
                'tanggal' => '2026-10-04',
                'tujuan' => 'Rektorat',
                'perihal' => 'Laporan Kegiatan',
                'keterangan' => 'Pengiriman laporan kegiatan'
            ],
            2 => [
                'id' => 2,
                'nomor_surat' => '002/FT-KEL/X/2026',
                'tanggal' => '2026-10-05',
                'tujuan' => 'Dinas Pendidikan',
                'perihal' => 'Permohonan Kerja Sama',
                'keterangan' => 'Pengajuan kerja sama magang mahasiswa'
            ],
            3 => [
                'id' => 3,
                'nomor_surat' => '003/FT-KEL/X/2026',
                'tanggal' => '2026-10-06',
                'tujuan' => 'PT Telkom Indonesia',
                'perihal' => 'Undangan Kuliah Tamu',
                'keterangan' => 'Permohonan narasumber seminar teknologi'
            ],
        ];
    }

    public function index()
    {
        $suratKeluar = array_values($this->dataSurat());
        return view('surat-keluar.index', compact('suratKeluar'));
    }

    public function show($id)
    {
        $surat = $this->dataSurat()[$id] ?? null;
        return view('surat-keluar.show', compact('surat'));
    }
}