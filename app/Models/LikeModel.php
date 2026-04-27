<?php

namespace App\Models;

use CodeIgniter\Model;

class LikeModel extends Model
{
    protected $table            = 'likes';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['image_id', 'kreator_id'];
    protected $useTimestamps    = true;
    protected $updatedField     = ''; // Kita hanya butuh created_at untuk like
}