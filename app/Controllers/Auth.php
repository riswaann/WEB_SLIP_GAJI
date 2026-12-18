<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(site_url('dashboard'));
        }
        try {
            if ($this->db->table('pengguna')->countAllResults() === 0) {
                return redirect()->to(site_url('setup'));
            }
        } catch (\Throwable $e) {
            return view('auth/database_error');
        }
        return view('auth/login', ['title' => 'Login Admin']);
    }

    public function attempt()
    {
        $rules = ['username' => 'required|max_length[50]', 'password' => 'required|max_length[255]'];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Username dan password wajib diisi.');
        }
        $user = $this->db->table('pengguna')->where('username', trim((string) $this->request->getPost('username')))->get()->getRowArray();
        if (! $user || (int) $user['status_aktif'] !== 1 || ! password_verify((string) $this->request->getPost('password'), $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau password tidak sesuai.');
        }
        session()->regenerate(true);
        session()->set(['isLoggedIn' => true, 'admin_id' => (int) $user['id_pengguna'], 'admin_name' => $user['nama'], 'admin_username' => $user['username']]);
        $this->db->table('pengguna')->where('id_pengguna', $user['id_pengguna'])->update(['terakhir_login' => date('Y-m-d H:i:s')]);
        return redirect()->to(site_url('dashboard'))->with('success', 'Selamat datang, ' . $user['nama'] . '.');
    }

    public function setup()
    {
        try {
            if ($this->db->table('pengguna')->countAllResults() > 0) {
                return redirect()->to(site_url('login'));
            }
        } catch (\Throwable $e) {
            return view('auth/database_error');
        }
        return view('auth/setup', ['title' => 'Buat Admin Pertama']);
    }

    public function createAdmin()
    {
        try {
            if ($this->db->table('pengguna')->countAllResults() > 0) {
                return redirect()->to(site_url('login'))->with('error', 'Admin pertama sudah dibuat. Silakan login.');
            }
        } catch (\Throwable $e) {
            return view('auth/database_error');
        }
        $rules = [
            'nama' => 'required|min_length[3]|max_length[100]',
            'username' => 'required|min_length[4]|max_length[50]|alpha_numeric_punct',
            'password' => 'required|min_length[10]|max_length[72]',
            'password_confirm' => 'required|matches[password]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }
        $this->db->table('pengguna')->insert([
            'nama' => trim((string) $this->request->getPost('nama')),
            'username' => trim((string) $this->request->getPost('username')),
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'status_aktif' => 1,
        ]);
        return redirect()->to(site_url('login'))->with('success', 'Admin berhasil dibuat. Silakan login.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(site_url('login'))->with('success', 'Kamu berhasil keluar.');
    }
}
