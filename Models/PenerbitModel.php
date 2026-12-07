<?php
namespace App\Models;
use CodeIgniter\Model;

class PenerbitModel extends Model
{
    protected $table            = 'penerbit'; // Sesuai database Anda[cite: 10]
    protected $primaryKey       = 'id_penerbit';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['nama_penerbit', 'kota', 'status']; //[cite: 10]

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
