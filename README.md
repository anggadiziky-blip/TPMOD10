# Tugas Pendahuluan Modul 10 – PHP dan AJAX

**Pemrograman Web – Ganjil 2026/2027**

| | |
|---|---|
| **Nama** | Angga Farhay Diziky |
| **NIM** | 103092400060 |
| **Kelas** | IT 07 01 |

Form sapa sederhana: pengguna memasukkan nama, data dikirim ke `server.php` lewat AJAX (method POST), lalu response dari server ditampilkan di halaman **tanpa reload**.

---

## A. Essay

### 1. Apa itu AJAX dan bagaimana cara kerjanya?

**AJAX (Asynchronous JavaScript and XML)** adalah teknik dalam pengembangan web yang memungkinkan halaman web bertukar data dengan server **secara asinkron di latar belakang**, sehingga sebagian isi halaman dapat diperbarui **tanpa memuat ulang seluruh halaman**.

AJAX bukan bahasa pemrograman, melainkan gabungan beberapa teknologi:

- **HTML & CSS** untuk struktur dan tampilan
- **DOM** untuk mengubah isi halaman secara dinamis
- **JavaScript** sebagai pengendali proses
- **XMLHttpRequest / Fetch API** untuk berkomunikasi dengan server
- **Format data** seperti XML, JSON, atau teks biasa (saat ini JSON dan teks lebih umum dipakai)

**Cara kerja AJAX:**

1. **Terjadi event**: pengguna menekan tombol, mengetik, atau menggulir halaman.
2. **JavaScript membuat objek request** (`new XMLHttpRequest()` atau `fetch()`).
3. **Request dikirim ke server secara asinkron** (GET/POST), sementara halaman tetap bisa digunakan.
4. **Server memproses request** (misalnya PHP memvalidasi data atau mengakses database).
5. **Server mengirim response** (teks/JSON/XML/HTML) beserta status code.
6. **JavaScript menerima response** melalui callback (`onload`) atau Promise.
7. **DOM diperbarui**: hanya bagian yang relevan yang berubah, tanpa reload.

```
Event → JavaScript (XHR/Fetch) → Server (PHP) → Response → JavaScript → Update DOM
```

| Aspek | Web Tradisional | Web dengan AJAX |
|---|---|---|
| Pembaruan halaman | Seluruh halaman dimuat ulang | Hanya bagian tertentu |
| Komunikasi | Sinkron (pengguna menunggu) | Asinkron (tetap bisa berinteraksi) |
| Data dari server | Halaman HTML utuh | Hanya data yang dibutuhkan |
| Bandwidth | Lebih besar | Lebih hemat |
| Pengalaman pengguna | Lambat, terputus-putus | Cepat dan responsif |

### 2. Contoh kasus nyata AJAX untuk meningkatkan User Experience

| Contoh Kasus | Cara AJAX Digunakan | Manfaat bagi Pengguna |
|---|---|---|
| **Autocomplete pencarian** (Google, Tokopedia, Shopee) | Kata kunci dikirim saat mengetik, server mengembalikan saran | Saran muncul seketika, pencarian lebih cepat |
| **Cek ketersediaan username/email** saat registrasi | Username dicek ke database saat selesai diketik | Langsung tahu username sudah dipakai tanpa submit form |
| **Tombol Like & komentar** (Instagram, YouTube) | Klik Like mengirim request, jumlah like diperbarui | Interaksi instan, konten tidak terganggu reload |
| **Infinite scroll** (Instagram, X/Twitter) | Konten berikutnya dimuat saat menggulir ke bawah | Konten mengalir terus tanpa pindah halaman |
| **Keranjang belanja** (e-commerce) | “Tambah ke Keranjang” mengirim data produk | Tetap bisa berbelanja tanpa pindah halaman |
| **Email & chat real-time** (Gmail, WhatsApp Web) | Pesan baru diambil di latar belakang | Pesan muncul otomatis tanpa refresh |
| **Peta interaktif** (Google Maps) | Potongan peta dimuat saat digeser atau di-zoom | Navigasi peta mulus |

---

## B. Code

### Struktur Project

```
htdocs/
└── TPMOD10/
    ├── index.html   ← halaman utama (form + JavaScript AJAX)
    └── server.php   ← memproses request AJAX dari index.html
```

### `index.html`

Berisi tiga elemen yang diminta soal:

- `<input id="nama">` untuk memasukkan nama
- `<button id="btnKirim">Kirim</button>` untuk mengirim data
- `<div id="response">` untuk menampilkan response dari server

Penjelasan bagian JavaScript:

- `xhr.open("POST", "server.php", true)` menyiapkan request POST asinkron ke `server.php`.
- `setRequestHeader("Content-Type", "application/x-www-form-urlencoded")` membuat data bisa dibaca PHP lewat `$_POST`.
- `xhr.send("nama=" + encodeURIComponent(...))` mengirim nama dengan aman (spasi, `&`, dan karakter khusus lain di-encode).
- `xhr.onload` menampilkan response ke `<div>` memakai `textContent` (aman dari XSS). Status 200 tampil hijau, selain itu merah.
- Menekan **Enter** di kolom input juga mengirim data.

### `server.php`

- Hanya menerima method **POST**. Method lain mendapat status `405`.
- Menangkap `$_POST["nama"]` lalu `trim()`, sehingga input berisi spasi saja dianggap kosong.
- **Validasi:** jika kosong, server mengembalikan status `400` dengan pesan `Input nama tidak boleh kosong!`.
- `htmlspecialchars()` mengamankan input sebelum dikirim kembali.
- Response teks: `Halo, [NAMA]! Selamat datang di AJAX!`

---

## Cara Menjalankan

1. Install **XAMPP**, buka XAMPP Control Panel, lalu **Start Apache**.
2. Salin folder `TPMOD10` ke `C:\xampp\htdocs\`.
3. Buka browser dan akses **http://localhost/TPMOD10/index.html**.
4. Masukkan nama, lalu klik **Kirim**. Response tampil tanpa reload halaman.

---

## Hasil Output

### 1. Kondisi Awal
![Kondisi awal](screenshots/1-kondisi-awal.png)

### 2. Menekan Kirim tanpa mengisi nama
![Input kosong](screenshots/2-input-kosong.png)

### 3. Mengisi nama lalu menekan Kirim
![Input terisi](screenshots/3-input-terisi.png)

---

## Kesimpulan

Data nama dikirim dari `index.html` ke `server.php` dengan method POST melalui `XMLHttpRequest`. Server memvalidasi input dan mengembalikan response teks, lalu response tersebut ditampilkan pada elemen `<div>` **tanpa memuat ulang halaman**. Dengan AJAX, interaksi antara pengguna dan server menjadi lebih cepat dan responsif.
