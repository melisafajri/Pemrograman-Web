<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table            = 'mahasiswa';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;

    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    protected $allowedFields    = ['nama', 'nim', 'jurusan', 'email', 'alamat'];

    protected $validationRules = [
        'nama'    => 'required|min_length[3]',
        'nim'     => 'required|min_length[8]|is_unique[mahasiswa.nim,id,{id}]',
        'email'   => 'required|valid_email',
        'jurusan' => 'required'
    ];
}