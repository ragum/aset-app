<?php
namespace App\Models;

use CodeIgniter\Model;

class AsetModel extends Model
{
    protected $table            = 'aset';
    protected $primaryKey       = 'kode_aset';
    protected $useAutoIncrement = false;
    protected $allowedFields    = [
        'kode_aset', 'nama_aset', 'kategori', 'lokasi', 'kondisi', 'foto'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
?>