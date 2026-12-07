<?php
namespace App\Models;
use CodeIgniter\Model;

class RakModel extends Model
{
    protected $table            = 'rak'; // Sesuai database Anda[cite: 10]
    protected $primaryKey       = 'id_rak';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['kode_rak', 'nama_rak', 'lokasi', 'keterangan', 'status']; //[cite: 10]

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
