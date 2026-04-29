<?php

namespace App\Models;

use CodeIgniter\Model;

class ImageModel extends Model
{
    protected $table            = 'images';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;

    protected $allowedFields = [
        'kreator_id', // Tambahkan field ini
        'title',
        'description',
        'filename',
        'original_name',
        'file_size',
        'mime_type',
        'terjual',
    ];

    // Fungsi baru untuk mengambil foto berdasarkan kreator
    public function getImagesByKreator($kreatorId)
    {
        return $this->where('kreator_id', $kreatorId)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }
    

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'title' => 'required|min_length[3]|max_length[255]',
    ];

    protected $validationMessages = [
        'title' => [
            'required'   => 'Judul gambar wajib diisi.',
            'min_length' => 'Judul minimal 3 karakter.',
            'max_length' => 'Judul maksimal 255 karakter.',
        ],
    ];

    /**
     * Get all images ordered by newest first
     */
    public function getAllImages()
    {
        return $this->orderBy('created_at', 'DESC')->findAll();
    }

    public function getImagesWithLikes($currentKreatorId = null, $filterKreatorId = null)
    {
        $builder = $this->db->table($this->table);
        
        // Hitung total like menggunakan Subquery
        $builder->select('images.*, (SELECT COUNT(id) FROM likes WHERE image_id = images.id) as total_likes');

        // Cek apakah kreator yg login sudah like gambar ini
        if ($currentKreatorId) {
            $builder->select("(SELECT COUNT(id) FROM likes WHERE image_id = images.id AND kreator_id = $currentKreatorId) as is_liked");
        } else {
            $builder->select('0 as is_liked'); // Jika guest, pasti 0
        }

        // Jika dipanggil dari "Galeriku", filter berdasarkan pemiliknya
        if ($filterKreatorId) {
            $builder->where('images.kreator_id', $filterKreatorId);
        }

        $builder->orderBy('images.created_at', 'DESC');
        return $builder->get()->getResultArray();
    }

    /**
     * Get image by ID
     */
    public function getImage($id)
    {
        return $this->find($id);
    }

    /**
     * Format file size to human readable
     */
    public static function formatSize($bytes)
    {
        if ($bytes < 1024) return $bytes . ' B';
        if ($bytes < 1048576) return round($bytes / 1024, 2) . ' KB';
        return round($bytes / 1048576, 2) . ' MB';
    }
}
