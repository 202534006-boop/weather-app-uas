
<?php
require_once "database.php";

// Memastikan permintaan menggunakan POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Metode tidak diizinkan.");
}

// Mengambil nama kota
$nama_kota = trim($_POST["nama_kota"] ?? "");

// Memeriksa nama kota
if ($nama_kota === "") {
    http_response_code(422);
    exit("Nama kota harus diisi.");
}

try {
    // Menyimpan riwayat pencarian
    $sql = "INSERT INTO riwayat_cuaca (nama_kota)
            VALUES (:nama_kota)";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ":nama_kota" => $nama_kota
    ]);

    echo "Riwayat pencarian berhasil disimpan.";

} catch (PDOException $e) {
    http_response_code(500);
    echo "Gagal menyimpan riwayat pencarian.";
}
?>
