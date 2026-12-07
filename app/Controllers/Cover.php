<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

/** Kompatibilitas URL sampul publik lama tanpa menyentuh HTML katalog. */
class Cover extends BaseController
{
    public function show(string $filename)
    {
        // Hanya nama berkas acak; tidak memperbolehkan traversal direktori.
        if (! preg_match('/\A[A-Za-z0-9][A-Za-z0-9._-]*\z/D', $filename)) {
            throw PageNotFoundException::forPageNotFound();
        }
        $path = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'sampul' . DIRECTORY_SEPARATOR . $filename;
        if (! is_file($path) || ! is_readable($path)) {
            throw PageNotFoundException::forPageNotFound();
        }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($path);
        if (! in_array($mime, ['image/jpeg', 'image/png'], true)) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $this->response->setContentType($mime)
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Cache-Control', 'public, max-age=86400')
            ->setBody((string) file_get_contents($path));
    }
}
