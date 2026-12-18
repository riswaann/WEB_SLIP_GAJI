<?php

namespace App\Controllers;

class Settings extends BaseController
{
    public function index()
    {
        $user = $this->db->table('pengguna')->where('id_pengguna', $this->currentAdminId())->get()->getRowArray();
        return view('settings/index', ['user' => $user]);
    }

    public function profile()
    {
        $user = $this->db->table('pengguna')->where('id_pengguna', $this->currentAdminId())->get()->getRowArray();
        if (! $user) return redirect()->to(site_url('login'));
        $name = trim((string) $this->request->getPost('nama'));
        $username = trim((string) $this->request->getPost('username'));
        if (strlen($name) < 3 || strlen($name) > 100 || strlen($username) < 4 || strlen($username) > 50) return redirect()->back()->with('error', 'Nama minimal 3 karakter dan username 4–50 karakter.');
        $exists = $this->db->table('pengguna')->where('username', $username)->where('id_pengguna !=', $this->currentAdminId())->countAllResults();
        if ($exists) return redirect()->back()->with('error', 'Username sudah digunakan akun lain.');
        $this->db->table('pengguna')->where('id_pengguna', $this->currentAdminId())->update(['nama' => $name, 'username' => $username]);
        session()->set(['admin_name' => $name, 'admin_username' => $username]);
        return redirect()->to(site_url('pengaturan'))->with('success', 'Profil Admin berhasil diperbarui.');
    }

    public function password()
    {
        $user = $this->db->table('pengguna')->where('id_pengguna', $this->currentAdminId())->get()->getRowArray();
        if (! $user || ! password_verify((string) $this->request->getPost('password_lama'), $user['password_hash'])) return redirect()->back()->with('error', 'Password lama tidak sesuai.');
        $new = (string) $this->request->getPost('password_baru');
        if (strlen($new) < 10 || strlen($new) > 72 || $new !== (string) $this->request->getPost('password_konfirmasi')) return redirect()->back()->with('error', 'Password baru minimal 10 karakter dan konfirmasi harus sama.');
        $this->db->table('pengguna')->where('id_pengguna', $this->currentAdminId())->update(['password_hash' => password_hash($new, PASSWORD_DEFAULT)]);
        session()->regenerate(true);
        return redirect()->to(site_url('pengaturan'))->with('success', 'Password berhasil diganti.');
    }
}
