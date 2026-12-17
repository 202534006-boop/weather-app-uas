
<?php
require_once "database.php";

$sql = "SELECT * FROM riwayat_cuaca
        ORDER BY tanggal_cari DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$riwayat = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pencarian Cuaca</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <header>
        <h1>Weather App</h1>
        <p>Riwayat Pencarian Cuaca</p>
    </header>

    <main>
        <h2>Riwayat Pencarian</h2>
        <p>Daftar kota yang pernah kamu cari.</p>

        <?php if (count($riwayat) > 0): ?>

            <table class="history-table">
                <tr>
                    <th>No</th>
                    <th>Nama Kota</th>
                    <th>Tanggal Pencarian</th>
                </tr>

                <?php foreach ($riwayat as $index => $data): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($data["nama_kota"]) ?></td>
                        <td><?= htmlspecialchars($data["tanggal_cari"]) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>

        <?php else: ?>

            <p>Belum ada riwayat pencarian.</p>

        <?php endif; ?>

        <p>
            <a href="index.php">Kembali ke halaman utama</a>
        </p>
    </main>

    <footer>
        <p>Weather App - Proyek UAS</p>
    </footer>

</body>
</html>
