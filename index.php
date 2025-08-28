<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Region ML</title>
<style> .hidden { display: none; } </style>
</head>
<body>
    <section id="validation-form-section">
        <form id="validation-form" method="POST">
            <label for="id">ID :</label>
            <input type="text" id="id" name="id" required>
            <label for="server">ID Server :</label>
            <input type="text" id="server" name="server" required>
            <button type="submit">Submit</button>
        </form>
    </section>
    <section id="result-section" class="hidden">
        <p id="result-id"></p>
        <p id="result-server"></p>
        <p id="result-nickname"></p>
        <p id="result-country"></p>
        <p id="result-region"></p>
    </section>
    <section id="error-section" class="hidden"><p id="error-message"></p></section>
</body>
<script>

// Fungsi untuk menangani pengiriman formulir
document.getElementById('validation-form').onsubmit = async function(e) {
    e.preventDefault(); // Mencegah pengiriman formulir default

    // Ambil data formulir
    const id = document.getElementById('id').value;
    const server = document.getElementById('server').value;

    // Bersihkan hasil dan error sebelumnya
    clearPreviousResults();

    // Lakukan permintaan ke PHP handler
    const response = await fetch('validasi.php', {
        method: 'POST',
        body: new URLSearchParams({
            'id': id,
            'server': server
        })
    });

    const data = await response.json();

    if (data.status === 'success') {
       showResult(data.result.id, data.result.server, data.result.nickname, data.result.country, data.result.region);
    } else {
        showError(data.message);
    }
};

// Fungsi untuk membersihkan hasil dan error sebelumnya
function clearPreviousResults() {
    document.getElementById('error-section').classList.add('hidden');
    document.getElementById('result-section').classList.add('hidden');
}

// Fungsi untuk menampilkan hasil
function showResult(id, server, nickname, country, region) {
    document.getElementById('result-id').textContent = `ID : ${id}`;
    document.getElementById('result-server').textContent = `ID Server : ${server}`;
    document.getElementById('result-nickname').textContent = `Nickname : ${nickname}`;
    document.getElementById('result-country').textContent = `Country : ${country}`;
    document.getElementById('result-region').textContent = `Region : ${region}`;
    document.getElementById('result-section').classList.remove('hidden');
}

// Fungsi untuk menampilkan error
function showError(message) {
    document.getElementById('error-message').textContent = message;
    document.getElementById('error-section').classList.remove('hidden');
}

</script>
</html>
