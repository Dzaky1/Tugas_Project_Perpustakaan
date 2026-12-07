#!/bin/bash

# ==========================================
# Konfigurasi Database MariaDB
# ==========================================
DB_USER="root"
DB_PASS="" # Isi jika root MySQL/MariaDB Anda menggunakan password
DB_NAME="db_perpustakaan"

echo "Mulai proses pembuatan akun admin..."

# 1. Menghasilkan password hash menggunakan PHP agar terbaca oleh CodeIgniter 4
echo "Membuat enkripsi (hash) untuk kata sandi '123'..."
HASH=$(php -r 'echo password_hash("123", PASSWORD_DEFAULT);')

if [ -z "$HASH" ]; then
    echo "Error: Gagal membuat hash. Pastikan PHP sudah terinstal di sistem/terminal Anda."
    exit 1
fi

# 2. Query SQL untuk memasukkan data ke tabel users
# Kolom role dan status disesuaikan dengan nilai ENUM pada database
SQL_QUERY="INSERT INTO users (username, password_hash, role, status) VALUES ('admin', '$HASH', 'admin', 'aktif');"

# 3. Eksekusi query ke MariaDB
echo "Menyimpan data ke tabel users di database $DB_NAME..."

if [ -z "$DB_PASS" ]; then
    mysql -u "$DB_USER" "$DB_NAME" -e "$SQL_QUERY"
else
    mysql -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" -e "$SQL_QUERY"
fi

# Pengecekan status keberhasilan
if [ $? -eq 0 ]; then
    echo "============================================="
    echo "BERHASIL! Akun admin telah ditambahkan."
    echo "Username : admin"
    echo "Password : 123"
    echo "Role     : admin"
    echo "Status   : aktif"
    echo "============================================="
else
    echo "Gagal menyimpan ke database. Pastikan database $DB_NAME sudah ada dan MariaDB aktif."
fi