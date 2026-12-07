@echo off
setlocal enabledelayedexpansion

echo ==========================================
echo Proses Pembuatan Akun Admin (Windows)
echo ==========================================

:: Konfigurasi Database (Sesuaikan jika Anda menggunakan password pada root)
set DB_USER=root
set DB_PASS=
set DB_NAME=db_perpustakaan

echo [1/3] Membuat enkripsi (hash) untuk kata sandi '123'...
FOR /F "tokens=*" %%g IN ('php -r "echo password_hash('123', PASSWORD_DEFAULT);"') do (SET HASH=%%g)

if "%HASH%"=="" (
    echo Error: Gagal membuat hash. Pastikan PHP sudah terinstal dan XAMPP/Laragon Anda aktif.
    pause
    exit /b
)

echo [2/3] Menyimpan data ke database %DB_NAME%...
set SQL_QUERY=INSERT INTO users (username, password_hash, role, status) VALUES ('admin', '%HASH%', 'admin', 'aktif');

if "%DB_PASS%"=="" (
    mysql -u %DB_USER% %DB_NAME% -e "%SQL_QUERY%"
) else (
    mysql -u %DB_USER% -p%DB_PASS% %DB_NAME% -e "%SQL_QUERY%"
)

echo [3/3] Mengecek status...
if %ERRORLEVEL% EQU 0 (
    echo ============================================
    echo BERHASIL! Akun admin telah ditambahkan.
    echo Username : admin
    echo Password : 123
    echo Role     : admin
    echo Status   : aktif
    echo ============================================
) else (
    echo Gagal menyimpan ke database. Pastikan database %DB_NAME% sudah ada dan MySQL/MariaDB aktif.
)

pause