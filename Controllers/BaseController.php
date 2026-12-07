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
    protected $helpers = ['url', 'form'];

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
}
