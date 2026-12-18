<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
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

        return redirect()->to(site_url('login'));
    }
}
