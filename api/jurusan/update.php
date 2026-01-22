<?php
// Koneksi ke database menggunakan file db.php
include_once '../../config/db.php';

// Menentukan bahwa respon akan dalam format JSON
header('Content-Type: application/json');

// Mengambil data dari form POST
$id_jurusan   = $_POST['id'];          // ID untuk mengetahui record mana yang akan diupdate
$kode_jurusan = $_POST['kode_jurusan']; // Kode jurusan
$nama_jurusan = $_POST['nama_jurusan']; // Nama jurusan

try {
    // Mempersiapkan statement SQL untuk mengupdate data
    // Gunakan prepared statement untuk mencegah SQL injection
    $stmt = $conn->prepare("
        UPDATE jurusan
        SET kode_jurusan = ?, nama_jurusan = ?
        WHERE id_jurusan = ?
    ");

    // Eksekusi statement dengan parameter
    $stmt->execute([$kode_jurusan, $nama_jurusan, $id_jurusan]);

    // Jika eksekusi berhasil, kirimkan respon sukses
    echo json_encode([
        "status"  => "success",
        "message" => "Data jurusan berhasil diperbarui",
        "data"    => [
            "id_jurusan"   => $id_jurusan,
            "kode_jurusan" => $kode_jurusan,
            "nama_jurusan" => $nama_jurusan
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
1. Nama tabel: Ganti 'jurusan' dengan nama tabel Anda
2. Nama kolom: Ganti 'id', 'kode_jurusan', 'nama_jurusan' sesuai dengan kolom di tabel Anda
3. Parameter POST: Sesuaikan dengan nama field yang dikirim dari form Anda
4. Tipe data parameter: Tidak perlu lagi karena PDO menangani tipe data secara otomatis
*/
?>