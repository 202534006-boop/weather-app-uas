
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather App</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <header>
        <h1>Weather App</h1>
        <p>Aplikasi Informasi Cuaca</p>
    </header>

    <main>
        <h2>Selamat Datang</h2>
        <p>Cari informasi cuaca berdasarkan nama kota.</p>
        <p>
    <a href="riwayat.php">Lihat Riwayat Pencarian</a>
</p>
        <form id="weatherForm">
    <input
        type="text"
        id="cityInput"
        placeholder="Masukkan nama kota"
    >
    <button type="submit">Cari Cuaca</button>
</form>

<div id="weatherResult"></div>
<p id="message"></p>
    </main>

    <footer>
        <p>Weather App - Proyek UAS</p>
    </footer>
     <script src="assets/js/script.js"></script>
</body>
</html>
