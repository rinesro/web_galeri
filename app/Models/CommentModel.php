<?php

namespace App\Models;

use CodeIgniter\Model;

class CommentModel extends Model
{
    protected $table            = 'comments';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['image_id', 'kreator_id', 'nama_guest', 'parent_id', 'isi_komentar'];
    protected $useTimestamps    = true;
    protected $updatedField     = ''; 

    /**
     * Mengambil komentar dan merapikannya menjadi Induk dan Balasan
     */
    public function getCommentsTree($imageId)
    {
        $builder = $this->db->table($this->table);
        
        // Gunakan IFNULL untuk menggabungkan nama (Jika kreator_id null, pakai nama_guest)
        $builder->select('comments.*, kreators.nama_kreator, IFNULL(kreators.nama_kreator, comments.nama_guest) as nama_penulis');
        // Gunakan LEFT JOIN agar komentar guest tidak hilang
        $builder->join('kreators', 'kreators.id = comments.kreator_id', 'left');
        $builder->where('image_id', $imageId);
        $builder->orderBy('created_at', 'DESC'); 
        
        $comments = $builder->get()->getResultArray();

        $tree = ['parents' => [], 'replies' => []];
        foreach ($comments as $c) {
            if ($c['parent_id']) {
                $tree['replies'][$c['parent_id']][] = $c;
            } else {
                $tree['parents'][] = $c;
            }
        }
        return $tree;
    }
}