<?php

namespace App\Models;

use CodeIgniter\Model;

class KreatorModel extends Model
{
    protected $table            = 'kreators';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    // Field apa saja yang boleh diisi melalui form
    protected $allowedFields    = [
        'nama_kreator', 
        'username', 
        'email', 
        'nomor_hp', 
        'password'
    ];

    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
}