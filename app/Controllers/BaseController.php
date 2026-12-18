<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    protected $helpers = ['url', 'form', 'text'];
    protected $db;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        // Informasi slip dan identitas karyawan tidak boleh tersimpan pada cache browser.
        $this->response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $this->response->setHeader('Pragma', 'no-cache');
        $this->response->setHeader('Expires', '0');

        $this->db = db_connect();
    }

    protected function currentAdminId(): int
    {
        return (int) session()->get('admin_id');
    }

    protected function audit(int $slipId, string $action, ?string $before, ?string $after, ?string $note = null): void
    {
        $this->db->table('riwayat_perubahan_slip')->insert([
            'id_slip' => $slipId,
            'id_pengguna' => $this->currentAdminId(),
            'aksi' => $action,
            'status_sebelum' => $before,
            'status_sesudah' => $after,
            'keterangan' => $note,
        ]);
    }
}
