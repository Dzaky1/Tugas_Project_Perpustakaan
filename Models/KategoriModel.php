<?php
namespace App\Models;
use CodeIgniter\Model;

class KategoriModel extends Model
{
    protected $table            = 'kategori_buku'; // Sesuai database Anda[cite: 10]
    protected $primaryKey       = 'id_kategori_buku';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['nama_kategori', 'deskripsi', 'status']; //[cite: 10]

    // Timestamps diatur true karena di database ada created_at dan updated_at
    protected $useTimestamps = true; 
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
