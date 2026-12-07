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
    // Helper dipakai pada semua view form yang disediakan pengguna.
    protected $helpers = ['url', 'form', 'perpus_nav'];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }

    /**
     * Perlindungan berlapis untuk setiap aksi administrasi, termasuk bila
     * konfigurasi route proyek lama mengizinkan pemanggilan controller langsung.
     */
    protected function adminOnly()
    {
        $session = session();

        if (! $session->get('isLoggedIn')) {
            return redirect()->to(base_url('login'))
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        if ($session->get('role') !== 'admin') {
            return redirect()->to(base_url('katalog'))
                ->with('error', 'Halaman ini hanya untuk administrator.');
        }

        return null;
    }

    /** ID konteks dari tautan GET; bukan otorisasi atau data transaksi. */
    protected function contextId(string $key): int
    {
        $value = $this->request->getGet($key);
        return is_string($value) && preg_match('/^[1-9][0-9]{0,9}$/D', $value) ? (int)$value : 0;
    }

    /** Log tambahan untuk operasi lama; kegagalan log tidak membatalkan transaksi yang sudah commit. */
    protected function catatAktivitas(string $aktivitas, ?string $tabel = null, $id = null): void
    {
        try {
            $user = (int) session('id_user');
            if ($user < 1) return;
            $db = \Config\Database::connect();
            if (!$db->table('log_aktivitas')->insert([
                'id_user' => $user, 'aktivitas' => $aktivitas, 'nama_tabel' => $tabel,
                'id_record' => $id === null ? null : (string) $id,
                'ip_address' => $this->request->getIPAddress(),
                'user_agent' => mb_substr((string) $this->request->getUserAgent(), 0, 500),
            ])) log_message('error', 'Log aktivitas gagal: ' . $aktivitas);
        } catch (\Throwable $e) {
            log_message('error', 'Log aktivitas: ' . $e->getMessage());
        }
    }

}

