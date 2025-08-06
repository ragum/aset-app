<?php
namespace App\Models;

use CodeIgniter\Model;

class DetailAsetModel extends Model
{
    protected $table            = 'detail_aset';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'kode_aset', 'nilai', 'tanggal_beli', 'masa_manfaat'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = ''; // tidak pakai updated_at
}
?>