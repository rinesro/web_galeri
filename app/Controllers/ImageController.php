<?php

namespace App\Controllers;

use App\Models\ImageModel;
use CodeIgniter\Controller;

class ImageController extends BaseController
{
    protected $imageModel;
    protected $uploadPath;

    public function __construct()
    {
        $this->imageModel  = new ImageModel();
        $this->uploadPath  = ROOTPATH . 'public/uploads/';
    }

    /**
     * INDEX - Tampilkan semua gambar
     */
    public function index()
    {
        // Ambil kreator_id dari session (null jika guest)
        $currentKreatorId = session()->get('kreator_id') ?? null;

        // Gunakan getImagesWithLikes agar total_likes & is_liked selalu tersedia
        $images = $this->imageModel->getImagesWithLikes($currentKreatorId);

        return view('images/index', [
            'title'  => 'Galeri Utama',
            'images' => $images,
        ]);
    }
    /**
     * MY GALLERY - Tampilkan gambar KREATOR (Galeriku)
     */
    public function myGallery()
    {
        if (!session()->get('is_kreator')) {
            return redirect()->to('/login');
        }

        $kreatorId = session()->get('kreator_id');
        // getImagesWithLikes dengan filterKreatorId agar total_likes tersedia di my_gallery
        $images = $this->imageModel->getImagesWithLikes($kreatorId, $kreatorId);

        return view('images/my_gallery', [
            'title'  => 'Galeriku',
            'images' => $images,
        ]);
    }

    /**
     * CREATE - Form tambah gambar
     */
    public function create()
    {
        // Cegat jika bukan kreator atau session kreator_id hilang
        if (!session()->get('is_kreator') || !session()->get('kreator_id')) {
            return redirect()->to('/login')->with('error', 'Sesi telah habis, silakan login kembali.');
        }

        return view('images/create', [
            'title'      => 'Upload Gambar',
            'validation' => \Config\Services::validation(),
        ]);
    }
    /**
     * STORE - Simpan gambar baru
     */
    public function store()
    {
        if (!session()->get('is_kreator') || !session()->get('kreator_id')) {
            return redirect()->to('/login')->with('error', 'Sesi telah habis, silakan login kembali.');
        }
        
        // Validasi form
        $rules = [
            'title'       => 'required|min_length[3]|max_length[255]',
            'description' => 'permit_empty|max_length[1000]',
            'image'       => [
                'label' => 'Gambar',
                'rules' => 'uploaded[image]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/gif,image/webp]|max_size[image,5120]',
            ],
        ];

        if (!$this->validate($rules)) {
            return view('images/create', [
                'title'      => 'Upload Gambar',
                'validation' => $this->validator,
            ]);
        }

        $file = $this->request->getFile('image');
        $newName = $file->getRandomName();

        $file->move($this->uploadPath, $newName);

        $imageService = \Config\Services::image();
        $imageService->withFile($this->uploadPath . $newName)
            ->resize(400, 400, true, 'height') 
            ->save($this->uploadPath . 'thumbs/' . $newName);

        // Hapus pemanggilan save() yang pertama dan gunakan yang ini saja
        $this->imageModel->save([
            'kreator_id'    => session()->get('kreator_id'), // Pastikan baris ini ada
            'title'         => $this->request->getPost('title'),
            'description'   => $this->request->getPost('description'),
            'filename'      => $newName,
            'original_name' => $file->getClientName(),
            'file_size'     => $file->getSize(),
            'mime_type'     => $file->getClientMimeType(),
        ]);

        return redirect()->to('/images/myGallery')->with('success', 'Gambar berhasil diupload ke Galeriku!');
    }
    /**
     * SHOW - Tampilkan detail gambar
     */
    public function show($id)
    {
        $image = $this->imageModel->getImage($id);

        if (!$image) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Gambar tidak ditemukan!');
        }

        // --- AMBIL DATA KOMENTAR ---
        $commentModel = new \App\Models\CommentModel();
        $comments = $commentModel->getCommentsTree($id);

        // --- AMBIL DATA LIKE UNTUK HALAMAN DETAIL ---
        $db = \Config\Database::connect();
        
        // 1. Hitung ulang total likes untuk memastikan data akurat
        $image['total_likes'] = $db->table('likes')->where('image_id', $id)->countAllResults();
        
        // 2. Cek apakah pengunjung/kreator ini sudah menekan tombol like
        $isKreator = session()->get('is_kreator');
        $kreatorId = $isKreator ? session()->get('kreator_id') : null;
        $ipAddress = $this->request->getIPAddress();

        $builder = $db->table('likes')->where('image_id', $id);
        if ($isKreator) {
            $builder->where('kreator_id', $kreatorId);
        } else {
            $builder->where('ip_address', $ipAddress)->where('kreator_id', null);
        }
        
        // Jika ada datanya di tabel likes, ubah is_liked menjadi true
        $image['is_liked'] = $builder->get()->getRowArray() ? true : false;
        // -------------------------------------------

        return view('images/show', [
            'title'    => $image['title'],
            'image'    => $image,
            'comments' => $comments,
        ]);
    }

    

    /**
     * EDIT - Form edit gambar
     */
    public function edit($id)
    {
        $image = $this->imageModel->getImage($id);

        if (!$image) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Gambar tidak ditemukan!');
        }

        return view('images/edit', [
            'title'      => 'Edit Gambar',
            'image'      => $image,
            'validation' => \Config\Services::validation(),
        ]);
    }

    /**
     * UPDATE - Perbarui data gambar
     */
    public function update($id)
    {
        $image = $this->imageModel->getImage($id);

        if (!$image) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Gambar tidak ditemukan!');
        }

        $rules = [
            'title'       => 'required|min_length[3]|max_length[255]',
            'description' => 'permit_empty|max_length[1000]',
        ];

        $newImageFile = $this->request->getFile('image');
        $hasNewImage  = $newImageFile && $newImageFile->isValid() && !$newImageFile->hasMoved();

        if ($hasNewImage) {
            $rules['image'] = [
                'label' => 'Gambar Baru',
                'rules' => 'is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/gif,image/webp]|max_size[image,5120]',
            ];
        }

        if (!$this->validate($rules)) {
            return view('images/edit', [
                'title'      => 'Edit Gambar',
                'image'      => $image,
                'validation' => $this->validator,
            ]);
        }

        $updateData = [
            'title'       => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
        ];

        // Jika ada gambar baru
        if ($hasNewImage) {
            $newName = $newImageFile->getRandomName();

            if (!$newImageFile->move($this->uploadPath, $newName)) {
                return redirect()->back()->with('error', 'Gagal mengupload gambar baru!');
            }

            // Hapus file lama
            $oldFile = $this->uploadPath . $image['filename'];
            if (file_exists($oldFile)) {
                unlink($oldFile);
            }

            $updateData['filename']      = $newName;
            $updateData['original_name'] = $newImageFile->getClientName();
            $updateData['file_size']     = $newImageFile->getSize();
            $updateData['mime_type']     = $newImageFile->getClientMimeType();
        }

        $this->imageModel->update($id, $updateData);

        return redirect()->to('/images')->with('success', 'Gambar berhasil diperbarui!');
    }

    /**
     * DELETE - Hapus gambar
     */
    public function delete($id)
    {
        $image = $this->imageModel->getImage($id);

        if (!$image) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Gambar tidak ditemukan!');
        }

        // Hapus file dari server
        unlink($this->uploadPath . $image['filename']);
        if (file_exists($this->uploadPath . 'thumbs/' . $image['filename'])) {
            unlink($this->uploadPath . 'thumbs/' . $image['filename']);
        }

        // Hapus dari database (soft delete)
        $this->imageModel->delete($id);

        return redirect()->to('/images')->with('success', 'Gambar berhasil dihapus!');
    }
    public function like($imageId)
    {
        $db = \Config\Database::connect();
        
        $isKreator = session()->get('is_kreator');
        $kreatorId = $isKreator ? session()->get('kreator_id') : null;
        $ipAddress = $this->request->getIPAddress();

        $builder = $db->table('likes')->where('image_id', $imageId);
        if ($isKreator) {
            $builder->where('kreator_id', $kreatorId);
        } else {
            $builder->where('ip_address', $ipAddress)->where('kreator_id', null);
        }
        $existingLike = $builder->get()->getRowArray();

        $isLikedNow = false; // Variabel penanda status akhir

        if ($existingLike) {
            // HAPUS like (Batal Suka)
            if ($isKreator) {
                $db->table('likes')->where('image_id', $imageId)->where('kreator_id', $kreatorId)->delete();
            } else {
                $db->table('likes')->where('image_id', $imageId)->where('ip_address', $ipAddress)->where('kreator_id', null)->delete();
            }
            $isLikedNow = false;
        } else {
            // TAMBAHKAN like
            $db->table('likes')->insert([
                'image_id'   => $imageId,
                'kreator_id' => $kreatorId,
                'ip_address' => $isKreator ? null : $ipAddress
            ]);
            $isLikedNow = true;
        }

        // Hitung total like terbaru untuk gambar ini
        $totalLikes = $db->table('likes')->where('image_id', $imageId)->countAllResults();

        // KEMBALIKAN DALAM BENTUK JSON (Bukan Redirect)
        return $this->response->setJSON([
            'status' => 'success',
            'is_liked' => $isLikedNow,
            'total_likes' => $totalLikes
        ]);
    }
    public function buy($id)
    {
        $image = $this->imageModel->find($id);
        if (!$image) return $this->response->setJSON(['status' => 'error']);

        // Ambil data dari Modal
        $nama = $this->request->getPost('nama');
        $no_hp = $this->request->getPost('no_hp');

        $db = \Config\Database::connect();
        
        // Simpan ke tabel pembelian
        $db->table('pembelian')->insert([
            'image_id'     => $id,
            'nama_pembeli' => $nama ?: 'Anonim',
            'no_hp'        => $no_hp ?: '-'
        ]);

        // Tambahkan jumlah terjual
        $this->imageModel->update($id, ['terjual' => $image['terjual'] + 1]);

        return $this->response->setJSON([
            'status' => 'success',
            'filename' => $image['filename'],
            'title'    => $image['title']
        ]);
    }

    public function buyers($id)
    {
        $db = \Config\Database::connect();
        // Ambil riwayat pembeli berdasarkan gambar
        $buyers = $db->table('pembelian')
                     ->where('image_id', $id)
                     ->orderBy('created_at', 'DESC')
                     ->get()->getResultArray();

        return $this->response->setJSON([
            'status' => 'success',
            'data' => $buyers
        ]);
    }
}