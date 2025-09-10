<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table            = 'mahasiswa'; 
    protected $primaryKey       = 'NIM'; 
    protected $allowedFields    = ['NIM', 'Nama', 'Umur']; 
    protected $useAutoIncrement = false; 
    protected $returnType       = 'array';
}