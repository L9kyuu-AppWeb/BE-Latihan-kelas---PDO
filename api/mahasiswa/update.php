<?php
// Koneksi ke database menggunakan file db.php
include_once '../../config/db.php';

// Menentukan bahwa respon akan dalam format JSON
header('Content-Type: application/json');

// Mengambil data dari form POST
$id_mahasiswa = $_POST['id'];          // ID untuk mengetahui record mana yang akan diupdate
$nim         = $_POST['nim'];          // Nomor Induk Mahasiswa
$nama_lengkap = $_POST['nama_lengkap']; // Nama lengkap mahasiswa
$email       = $_POST['email'];        // Email mahasiswa
$id_jurusan  = $_POST['id_jurusan'];   // ID Jurusan mahasiswa
$tanggal_lahir = $_POST['tanggal_lahir']; // Tanggal lahir mahasiswa
$alamat      = $_POST['alamat'];       // Alamat mahasiswa

try {
    // Mempersiapkan statement SQL untuk mengupdate data
    // Gunakan prepared statement untuk mencegah SQL injection
    $stmt = $conn->prepare("
        UPDATE mahasiswa
        SET nim = ?, nama_lengkap = ?, email = ?, id_jurusan = ?, tanggal_lahir = ?, alamat = ?
        WHERE id_mahasiswa = ?
    ");

    // Eksekusi statement dengan parameter
    $stmt->execute([$nim, $nama_lengkap, $email, $id_jurusan, $tanggal_lahir, $alamat, $id_mahasiswa]);

    // Jika eksekusi berhasil, kirimkan respon sukses
    echo json_encode([
        "status"  => "success",
        "message" => "Data mahasiswa berhasil diperbarui",
        "data"    => [
            "id_mahasiswa"  => $id_mahasiswa,
            "nim"           => $nim,
            "nama_lengkap"  => $nama_lengkap,
            "email"         => $email,
            "id_jurusan"    => $id_jurusan,
            "tanggal_lahir" => $tanggal_lahir,
            "alamat"        => $alamat
        ]
    ]);

} catch(PDOException $e) {
    // Jika eksekusi gagal, kirimkan pesan error
    echo json_encode([
        "status"  => "error",
        "message" => $e->getMessage()
    ]);
}

// Koneksi akan ditutup otomatis saat script selesai
/*
PETUNJUK UNTUK MENYESUAIKAN DENGAN SCHEMA TABEL LAIN:

Jika ingin menggunakan skema tabel yang berbeda, ubah bagian-bagian berikut:
1. Nama tabel: Ganti 'mahasiswa' dengan nama tabel Anda
2. Nama kolom: Ganti 'id', 'nim', 'nama_lengkap', 'email', 'id_jurusan', 'tanggal_lahir', 'alamat' sesuai dengan kolom di tabel Anda
3. Parameter POST: Sesuaikan dengan nama field yang dikirim dari form Anda
4. Tipe data parameter: Tidak perlu lagi karena PDO menangani tipe data secara otomatis
*/
?>
