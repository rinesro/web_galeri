<?php

namespace App\Controllers;

use App\Models\CommentModel;

class CommentController extends BaseController
{
    public function store()
    {
        $model = new CommentModel();
        
        // Cek apakah yang komen adalah Kreator (login) atau Guest
        $isKreator = session()->get('is_kreator');
        $kreatorId = $isKreator ? session()->get('kreator_id') : null;
        
        // Jika Guest, ambil nama dari input form. Jika kosong, beri nama 'Anonim'
        $namaGuest = !$isKreator ? $this->request->getPost('nama_guest') : null;
        if (!$isKreator && empty(trim((string)$namaGuest))) {
            $namaGuest = 'Anonim';
        }

        $model->save([
            'image_id'     => $this->request->getPost('image_id'),
            'kreator_id'   => $kreatorId,
            'nama_guest'   => $namaGuest,
            'parent_id'    => $this->request->getPost('parent_id') ?: null,
            'isi_komentar' => $this->request->getPost('isi_komentar')
        ]);

        return redirect()->back(); 
    }
}