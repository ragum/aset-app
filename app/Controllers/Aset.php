<?php

namespace App\Controllers;

use App\Models\AsetModel;
use App\Models\DetailAsetModel;
use CodeIgniter\Controller;

class Aset extends Controller
{
    protected $asetModel;
    protected $detailModel;

    public function __construct()
    {
        $this->asetModel = new AsetModel();
        $this->detailModel = new DetailAsetModel();
    }

    public function index()
    {
        $asets = $this->asetModel->findAll();
        $totalNilaiBuku = 0;
        $totalPenyusutan = 0;

        foreach ($asets as &$aset) {
            $detail = $this->detailModel->where('kode_aset', $aset['kode_aset'])->first();
            $aset['nilai'] = $detail['nilai'] ?? 0;
            $aset['tanggal_beli'] = $detail['tanggal_beli'] ?? '';
            $aset['masa_manfaat'] = $detail['masa_manfaat'] ?? 1;

            // Hitung penyusutan
            $tahunBeli = date('Y', strtotime($aset['tanggal_beli']));
            $tahunSekarang = date('Y');
            $umur = max(0, $tahunSekarang - $tahunBeli);
            $penyusutanPerTahun = $aset['nilai'] / $aset['masa_manfaat'];
            $penyusutanTotal = min($umur, $aset['masa_manfaat']) * $penyusutanPerTahun;
            $nilaiBuku = max(0, $aset['nilai'] - $penyusutanTotal);

            $aset['penyusutan_total'] = round($penyusutanTotal);
            $aset['nilai_buku'] = round($nilaiBuku);

            $totalPenyusutan += $penyusutanTotal;
            $totalNilaiBuku += $nilaiBuku;
        }

        return view('aset/index', [
            'asets' => $asets,
            'total_nilai_buku' => round($totalNilaiBuku),
            'total_penyusutan' => round($totalPenyusutan),
        ]);
    }

    public function create()
    {
        return view('aset/create');
    }

    public function store()
    {
        $this->asetModel->insert([
            'kode_aset'  => $this->request->getPost('kode_aset'),
            'nama_aset'  => $this->request->getPost('nama_aset'),
            'kategori'   => $this->request->getPost('kategori'),
            'lokasi'     => $this->request->getPost('lokasi'),
            'kondisi'    => $this->request->getPost('kondisi'),
            'foto'       => $this->request->getPost('foto'),
        ]);

        $this->detailModel->insert([
            'kode_aset'     => $this->request->getPost('kode_aset'),
            'nilai'         => $this->request->getPost('nilai'),
            'tanggal_beli'  => $this->request->getPost('tanggal_beli'),
            'masa_manfaat'  => $this->request->getPost('masa_manfaat'),
        ]);

        return redirect()->to('/aset');
    }

    public function edit($kode_aset)
    {
        $data['aset'] = $this->asetModel->find($kode_aset);
        $data['detail'] = $this->detailModel->where('kode_aset', $kode_aset)->first();
        return view('aset/edit', $data);
    }

    public function update($kode_aset)
    {
        // Update tabel aset utama
        $this->asetModel->update($kode_aset, [
            'nama_aset'  => $this->request->getPost('nama_aset'),
            'kategori'   => $this->request->getPost('kategori'),
            'lokasi'     => $this->request->getPost('lokasi'),
            'kondisi'    => $this->request->getPost('kondisi'),
            'foto'       => $this->request->getPost('foto'),
        ]);

        // Cek apakah kode_aset ada di tabel detail_aset
        $detail = $this->detailModel->where('kode_aset', $kode_aset)->first();

        if ($detail) {
            // Jika ada, update
            $this->detailModel
                ->where('kode_aset', $kode_aset)
                ->set([
                    'nilai'         => $this->request->getPost('nilai'),
                    'tanggal_beli'  => $this->request->getPost('tanggal_beli'),
                    'masa_manfaat'  => $this->request->getPost('masa_manfaat'),
                ])
                ->update();
        } else {
            // Jika tidak ada, insert baru (fallback)
            $this->detailModel->insert([
                'kode_aset'     => $kode_aset,
                'nilai'         => $this->request->getPost('nilai'),
                'tanggal_beli'  => $this->request->getPost('tanggal_beli'),
                'masa_manfaat'  => $this->request->getPost('masa_manfaat'),
            ]);
        }

        return redirect()->to('/aset')->with('success', 'Data berhasil diperbarui.');
    }



    public function delete($kode_aset)
    {
        $this->detailModel->where('kode_aset', $kode_aset)->delete();
        $this->asetModel->delete($kode_aset);
        return redirect()->to('/aset');
    }

    public function export()
    {
        $asets = $this->asetModel->findAll();
        $output = fopen('php://output', 'w');

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment;filename="data_aset.csv"');
        fputcsv($output, ['kode_aset', 'nama_aset', 'kategori', 'lokasi', 'kondisi', 'nilai', 'tanggal_beli', 'masa_manfaat']);

        foreach ($asets as $aset) {
            $detail = $this->detailModel->where('kode_aset', $aset['kode_aset'])->first();
            fputcsv($output, [
                $aset['kode_aset'],
                $aset['nama_aset'],
                $aset['kategori'],
                $aset['lokasi'],
                $aset['kondisi'],
                $detail['nilai'] ?? '',
                $detail['tanggal_beli'] ?? '',
                $detail['masa_manfaat'] ?? '',
            ]);
        }

        fclose($output);
        exit;
    }

    public function importForm()
    {
        return view('aset/import');
    }

    public function import()
    {
        $file = $this->request->getFile('file');

        if (!$file->isValid()) {
            return redirect()->back()->with('error', 'File tidak valid');
        }

        $handle = fopen($file->getTempName(), 'r');
        fgetcsv($handle); // skip header

        $successCount = 0;
        $failedCount = 0;
        $errors = [];

        while (($row = fgetcsv($handle, 1000, ",")) !== FALSE) {
            if (count($row) < 8) {
                $failedCount++;
                $errors[] = 'Baris tidak lengkap: ' . implode(",", $row);
                continue;
            }

            [$kode, $nama, $kategori, $lokasi, $kondisi, $nilai, $tanggal, $masa] = $row;

            if ($this->asetModel->find($kode)) {
                $failedCount++;
                $errors[] = "Duplikat kode_aset: $kode";
                continue;
            }

            if (!strtotime($tanggal)) {
                $failedCount++;
                $errors[] = "Tanggal tidak valid untuk aset $kode";
                continue;
            }

            $this->asetModel->insert([
                'kode_aset' => $kode,
                'nama_aset' => $nama,
                'kategori'  => $kategori,
                'lokasi'    => $lokasi,
                'kondisi'   => $kondisi,
            ]);

            $this->detailModel->insert([
                'kode_aset'     => $kode,
                'nilai'         => $nilai,
                'tanggal_beli'  => $tanggal,
                'masa_manfaat'  => $masa,
            ]);

            $successCount++;
        }

        fclose($handle);

        return redirect()
            ->to('/aset')
            ->with('success', "Import selesai: $successCount berhasil, $failedCount gagal.")
            ->with('errors', $errors);
    }
}
