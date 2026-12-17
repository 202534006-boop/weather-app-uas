
const weatherForm = document.getElementById("weatherForm");
const cityInput = document.getElementById("cityInput");
const message = document.getElementById("message");
const weatherResult = document.getElementById("weatherResult");

weatherForm.addEventListener("submit", async function(event) {
    event.preventDefault();

    const city = cityInput.value.trim();

    if (city === "") {
        message.textContent = "Nama kota harus diisi!";
        weatherResult.replaceChildren();
        return;
    }

    message.textContent = "Sedang mencari data cuaca...";
    weatherResult.replaceChildren();

    try {
        // Membaca file JSON
        const response = await fetch("data/cuaca.json");

        if (!response.ok) {
            throw new Error("File data cuaca tidak dapat dibaca.");
        }

        const weatherData = await response.json();

        // Mencari kota berdasarkan nama
        const selectedCity = weatherData.find(function(item) {
            return item.city.toLowerCase() === city.toLowerCase();
        });

        if (!selectedCity) {
            throw new Error("Kota tidak ditemukan dalam data.");
        }

        // Membuat tampilan hasil cuaca
        const title = document.createElement("h3");
        title.textContent = "Cuaca di " + selectedCity.city;

        const temperature = document.createElement("p");
        temperature.textContent =
            "Suhu: " + selectedCity.temperature + " °C";

        const condition = document.createElement("p");
        condition.textContent =
            "Kondisi: " + selectedCity.condition;

        const humidity = document.createElement("p");
        humidity.textContent =
            "Kelembapan: " + selectedCity.humidity + "%";

        const wind = document.createElement("p");
        wind.textContent =
            "Kecepatan angin: " + selectedCity.wind_speed + " km/jam";

        weatherResult.append(
            title,
            temperature,
            condition,
            humidity,
            wind
        );

        // Mengirim nama kota ke PHP
        const saveResponse = await fetch("simpan_riwayat.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: new URLSearchParams({
                nama_kota: selectedCity.city
            })
        });

        if (!saveResponse.ok) {
            throw new Error("Riwayat pencarian gagal disimpan.");
        }

        message.textContent =
            "Data cuaca berhasil ditemukan dan riwayat pencarian disimpan!";

    } catch (error) {
        message.textContent = error.message;
    }
});
