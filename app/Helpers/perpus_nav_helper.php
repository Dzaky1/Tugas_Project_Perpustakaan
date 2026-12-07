<?php

/** Navigasi kembali: hanya halaman GET admin yang dikenal, tanpa URL luar. */
function perpus_nav_label(string $path): ?string
{
    $labels = [
        'admin/dashboard'=>'Dashboard', 'admin/buku'=>'Data Buku',
        'admin/buku/tambah'=>'Tambah Buku', 'admin/buku/cetak'=>'Cetak Data Buku',
        'admin/katalog'=>'Manajemen Katalog', 'admin/anggota'=>'Data Keanggotaan',
        'admin/sirkulasi'=>'Riwayat Pinjaman', 'admin/sirkulasi/pinjam'=>'Peminjaman Buku',
        'admin/sirkulasi/kembali'=>'Pengembalian Buku',
        'admin/layanan/reservasi'=>'Pesankan Buku (Reservasi)',
        'admin/layanan/perpanjangan'=>'Perpanjangan Masa Pinjam',
        'admin/layanan/denda'=>'Pembayaran Denda', 'admin/layanan/kunjungan'=>'Buku Tamu',
        'admin/layanan/pemeliharaan'=>'Pemeliharaan Buku', 'admin/layanan/log'=>'Riwayat Aktivitas',
        'admin/master'=>'Data Master Akademik & Petugas', 'admin/laporan'=>'Laporan Sistem',
        'admin/pengaturan'=>'Pengaturan Perpustakaan', 'admin/profil'=>'Profil Administrator',
    ];
    if (isset($labels[$path])) return $labels[$path];
    foreach (['admin/anggota/layani/'=>'Pelayanan Anggota','admin/buku/edit/'=>'Edit Buku','admin/buku/hapus/'=>'Konfirmasi Hapus Buku',
        'admin/katalog/edit-kategori/'=>'Edit Kategori','admin/katalog/edit-rak/'=>'Edit Rak',
        'admin/katalog/hapus-kategori/'=>'Konfirmasi Hapus Kategori',
        'admin/katalog/hapus-rak/'=>'Konfirmasi Hapus Rak'] as $prefix=>$label) {
        if (preg_match('~^'.preg_quote($prefix,'~').'[1-9][0-9]*$~D',$path)) return $label;
    }
    return null;
}

function perpus_nav_path(string $path): string
{
    $prefix = trim((string)parse_url(base_url(), PHP_URL_PATH), '/');
    $path = trim($path, '/');
    if ($prefix !== '' && str_starts_with($path, $prefix.'/')) $path = substr($path, strlen($prefix)+1);
    if (str_starts_with($path, 'index.php/')) $path = substr($path, 10);
    return $path === 'dashboard' ? 'admin/dashboard' : $path;
}

function perpus_nav_entry(string $path, array $query = []): ?array
{
    if (perpus_nav_label($path) === null) return null;
    $params = [];
    foreach (['id_anggota','id_buku','id_detail','id_denda','id_eksemplar','id_reservasi','id_kunjungan'] as $key) {
        $v = $query[$key] ?? null;
        if ((is_string($v) || is_int($v)) && preg_match('/^[1-9][0-9]{0,9}$/D',(string)$v)) $params[$key] = (string)$v;
    }
    foreach (['q','search','keyword'] as $key) {
        $v = $query[$key] ?? null;
        if (is_string($v) && strlen($v) <= 150 && $v !== '') $params[$key] = $v;
    }
    return ['path'=>$path,'query'=>$params];
}

function perpus_nav_current(): ?array
{
    $request = service('request');
    return perpus_nav_entry(perpus_nav_path($request->getUri()->getPath()), (array)$request->getGet());
}

function perpus_nav_stack(): array
{
    $raw = service('request')->getGet('asal');
    if (!is_string($raw) || strlen($raw)>5000) return [];
    $items = json_decode($raw,true);
    if (!is_array($items) || !array_is_list($items) || count($items)>6) return [];
    $stack = [];
    foreach ($items as $item) {
        if (!is_array($item) || !is_string($item['path']??null) || !is_array($item['query']??null)) return [];
        $entry = perpus_nav_entry($item['path'],$item['query']);
        if ($entry === null) return [];
        $stack[] = $entry;
    }
    return $stack;
}

function perpus_nav_build(string $url, array $stack): string
{
    // Preserve all existing query parameters; replace only navigation metadata.
    $parts = parse_url($url);
    if ($parts === false) return $url;
    $query = [];
    parse_str($parts['query']??'', $query);
    unset($query['asal']);
    if ($stack) $query['asal'] = json_encode(array_values(array_slice($stack,-6)),JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
    $root = explode('?',explode('#',$url,2)[0],2)[0];
    return $root.($query?'?'.http_build_query($query,'','&',PHP_QUERY_RFC3986):'').(isset($parts['fragment'])?'#'.$parts['fragment']:'');
}

/** Link biasa mencatat sumber; form/redirect mempertahankan konteks transaksi. */
function perpus_nav_url(string $url, string $mode = 'link'): string
{
    $parts = parse_url($url); $base = parse_url(base_url());
    if ($parts === false || !isset($parts['path']) || isset($parts['user']) || isset($parts['pass'])) return $url;
    foreach (['scheme','host','port'] as $key) if (($parts[$key]??null)!==($base[$key]??null)) return $url;
    $path = perpus_nav_path($parts['path']);
    if (!str_starts_with($path,'admin/')) return $url;
    if ($mode !== 'form' && perpus_nav_label($path)===null) return $url;
    $stack = perpus_nav_stack();
    if ($path === 'admin/dashboard') return perpus_nav_build($url,[]);
    if ($mode === 'link') {
        $current = perpus_nav_current();
        if ($current && $current['path'] !== $path) {
            // A link to an earlier page unwinds the trail rather than making a loop.
            for ($i=count($stack)-1; $i>=0; $i--) {
                if ($stack[$i]['path']===$path) return perpus_nav_build($url,array_slice($stack,0,$i));
            }
            $stack[]=$current;
        }
    } elseif ($mode === 'redirect') {
        for ($i=count($stack)-1; $i>=0; $i--) {
            if ($stack[$i]['path']===$path) { $stack=array_slice($stack,0,$i); break; }
        }
    }
    return perpus_nav_build($url,$stack);
}

function perpus_nav_back(): array
{
    $current = perpus_nav_current();
    $path = $current['path']??'';
    $stack = perpus_nav_stack();
    // Reject same-page entries so a return always changes page.
    while ($stack && end($stack)['path']===$path) array_pop($stack);
    if ($stack) $parent = array_pop($stack);
    else {
        $parentPath='admin/dashboard';
        if (preg_match('~^admin/buku/(tambah|cetak|edit/|hapus/)~',$path)) $parentPath='admin/buku';
        elseif (str_starts_with($path,'admin/anggota/layani/')) $parentPath='admin/anggota';
        elseif (str_starts_with($path,'admin/katalog/')) $parentPath='admin/katalog';
        elseif (in_array($path,['admin/sirkulasi/pinjam','admin/sirkulasi/kembali','admin/layanan/perpanjangan','admin/layanan/reservasi','admin/layanan/denda'],true)) $parentPath='admin/sirkulasi';
        elseif ($path==='admin/layanan/pemeliharaan') $parentPath='admin/buku';
        $parent=perpus_nav_entry($parentPath,$parentPath==='admin/sirkulasi'?($current['query']??[]):[]);
    }
    $url=base_url($parent['path']).($parent['query']?'?'.http_build_query($parent['query']):'');
    return ['url'=>perpus_nav_build($url,$stack),'label'=>perpus_nav_label($parent['path'])];
}

function perpus_nav_button(string $classes='btn btn-outline-secondary mb-3', bool $cancel=false): string
{
    $back=perpus_nav_back();
    return '<a class="'.esc($classes,'attr').'" href="'.esc($back['url'],'attr').'">'.($cancel?'Batal &amp; kembali ke ':'&larr; Kembali ke ').esc($back['label']).'</a>';
}


/** Pintasan tidak mengulang halaman yang sudah dilewati dalam alur ini.
 * Tombol kembali utama tetap menggunakan perpus_nav_back().
 * Aksi per record, filter halaman dan form POST tidak menggunakan fungsi ini.
 */
function perpus_nav_show_shortcut(string $path): bool
{
    $path = perpus_nav_path($path);
    $current = perpus_nav_current();
    if ($path === 'admin/dashboard' || $path === ($current['path'] ?? '')) return false;
    foreach (perpus_nav_stack() as $entry) {
        if ($entry['path'] === $path) return false;
    }
    // Termasuk tujuan default saat halaman dibuka langsung tanpa metadata asal.
    $back = perpus_nav_back();
    $backPath = perpus_nav_path((string)parse_url($back['url'], PHP_URL_PATH));
    return $path !== $backPath;
}

function perpus_nav_has_shortcuts(array $paths): bool
{
    // Form transaksi hanya menampilkan tindakan yang relevan; bukan menu silang.
    if (in_array(perpus_nav_current()['path'] ?? '', ['admin/sirkulasi/pinjam','admin/sirkulasi/kembali','admin/layanan/reservasi','admin/layanan/perpanjangan','admin/layanan/denda','admin/layanan/kunjungan','admin/layanan/pemeliharaan'], true)) return false;
    foreach ($paths as $path) {
        if (perpus_nav_show_shortcut($path)) return true;
    }
    return false;
}
