<?php
// Response dikembalikan dalam format teks biasa
header("Content-Type: text/plain; charset=UTF-8");

// Hanya menerima request dengan method POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo "Method tidak diizinkan! Gunakan POST.";
    exit;
}

// Tangkap data "nama" yang dikirim melalui POST
$nama = isset($_POST["nama"]) ? trim($_POST["nama"]) : "";

// Validasi: pastikan input tidak kosong
if ($nama === "") {
    http_response_code(400);
    echo "Input nama tidak boleh kosong!";
    exit;
}

// Amankan input sebelum ditampilkan kembali
$nama = htmlspecialchars($nama, ENT_QUOTES, "UTF-8");

// Kirim response teks
echo "Halo, {$nama}! Selamat datang di AJAX!";
