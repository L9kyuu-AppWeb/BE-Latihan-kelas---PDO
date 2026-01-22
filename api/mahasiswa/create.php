<?php
// Koneksi ke database menggunakan file db.php
include_once '../../config/db.php';

// Menentukan bahwa respon akan dalam format JSON
header('Content-Type: application/json');

// Mengambil data dari form POST
$nim         = $_POST['nim'];           // Nomor Induk Mahasiswa
$nama_lengkap = $_POST['nama_lengkap']; // Nama lengkap mahasiswa
$email       = $_POST['email'];         // Email mahasiswa
$id_jurusan  = $_POST['id_jurusan'];    // ID Jurusan mahasiswa
$tanggal_lahir = $_POST['tanggal_lahir']; // Tanggal lahir mahasiswa
$alamat      = $_POST['alamat'];        // Alamat mahasiswa

try {
    // Mempersiapkan statement SQL untuk menyimpan data baru
    // Gunakan prepared statement untuk mencegah SQL injection
    $stmt = $conn->prepare("
        INSERT INTO mahasiswa (nim, nama_lengkap, email, id_jurusan, tanggal_lahir, alamat)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    // Eksekusi statement dengan parameter
    $stmt->execute([$nim, $nama_lengkap, $email, $id_jurusan, $tanggal_lahir, $alamat]);

    // Jika eksekusi berhasil, ambil ID terakhir yang dimasukkan
    $last_id = $conn->lastInsertId();

    // Kirimkan respon sukses beserta data yang disimpan
    echo json_encode([
        "status"  => "success",
        "message" => "Data mahasiswa berhasil ditambahkan",
        "data"    => [
            "id_mahasiswa"  => $last_id,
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
2. Nama kolom: Ganti 'nim', 'nama_lengkap', 'email', 'id_jurusan', 'tanggal_lahir', 'alamat' sesuai dengan kolom di tabel Anda
3. Parameter POST: Sesuaikan dengan nama field yang dikirim dari form Anda
4. Tipe data parameter: Tidak perlu lagi karena PDO menangani tipe data secara otomatis
*/
?>
