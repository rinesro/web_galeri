<?php

namespace App\Controllers;

use App\Models\KreatorModel;
use CodeIgniter\Controller;

class AuthController extends BaseController
{
    protected $kreatorModel;

    public function __construct()
    {
        $this->kreatorModel = new KreatorModel();
    }

    /**
     * Tampilkan Halaman Login
     */
    public function login()
    {
        // Jika sudah login, langsung arahkan ke galeri
        if (session()->get('is_kreator')) {
            return redirect()->to('/images');
        }
        return view('auth/login', ['title' => 'Login Kreator']);
    }

    /**
     * Tampilkan Halaman Register
     */
    public function register()
    {
        if (session()->get('is_kreator')) {
            return redirect()->to('/images');
        }
        return view('auth/register', ['title' => 'Daftar Kreator']);
    }

    /**
     * Proses Pendaftaran (Register)
     */
    public function attemptRegister()
    {
        // Ambil data dari form
        $data = [
            'nama_kreator' => $this->request->getPost('nama_kreator'),
            'username'     => $this->request->getPost('username'),
            'email'        => $this->request->getPost('email'),
            'nomor_hp'     => $this->request->getPost('nomor_hp'),
            // Enkripsi password menggunakan fungsi bawaan PHP yang aman
            'password'     => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
        ];

        // Simpan ke database
        if ($this->kreatorModel->save($data)) {
            return redirect()->to('/login')->with('success', 'Akun berhasil dibuat! Silakan login.');
        } else {
            return redirect()->back()->with('error', 'Gagal mendaftar. Pastikan username/email belum digunakan.');
        }
    }

    /**
     * Proses Masuk (Login)
     */
    public function attemptLogin()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Cari user berdasarkan username
        $kreator = $this->kreatorModel->where('username', $username)->first();

        // Jika user ditemukan
        if ($kreator) {
            // Cek apakah password yang diinput cocok dengan password di database
            if (password_verify($password, $kreator['password'])) {
                
                // Jika cocok, buat sesi (session)
                $sessionData = [
                    'kreator_id'   => $kreator['id'],
                    'nama_kreator' => $kreator['nama_kreator'],
                    'username'     => $kreator['username'],
                    'is_kreator'   => true, // Penanda bahwa ini adalah pengelola
                ];
                session()->set($sessionData);

                return redirect()->to('/images')
                    ->with('success', 'Selamat datang kembali, ' . $kreator['nama_kreator'] . '!')
                    ->with('set_session_storage', true); // trigger JS sessionStorage
            }
        }

        // Jika tidak ditemukan atau password salah
        return redirect()->back()->with('error', 'Username atau Password salah!');
    }

    /**
     * Proses Keluar (Logout)
     */
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('success', 'Anda telah berhasil keluar.');
    }
}