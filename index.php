<?php
session_start();
include 'db.php';

/* ================= SEARCH FILTER ================= */
$search_nis    = "";
$search_kelas  = "";
$search_status = "";

$sql = "
SELECT
    ia.id_pelaporan,
    ia.nis,
    s.kelas,
    ia.lokasi,
    ia.created_at,
    ia.ket,
    k.ket_kategori,
    a.status,
    a.feedback
FROM input_aspirasi ia
LEFT JOIN kategori k ON ia.id_kategori = k.id_kategori
LEFT JOIN aspirasi a ON ia.id_pelaporan = a.id_pelaporan
LEFT JOIN siswa s ON ia.nis = s.nis
WHERE 1=1
";

if(isset($_POST['search'])){
    $search_nis    = mysqli_real_escape_string($conn,$_POST['nis']);
    // $search_kelas  = mysqli_real_escape_string($conn,$_POST['kelas']);
    $search_status = mysqli_real_escape_string($conn,$_POST['status']);

    if(!empty($search_nis))   $sql .= " AND ia.nis LIKE '%$search_nis%'";
    if(!empty($search_kelas)) $sql .= " AND s.kelas LIKE '%$search_kelas%'";
    if(!empty($search_status))$sql .= " AND a.status = '$search_status'";
}

$sql .= " ORDER BY ia.id_pelaporan DESC";
$query = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sistem Aspirasi Siswa</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- NAVBAR -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="index.php" class="navbar-brand">
                <i class="fas fa-lightbulb"></i> Aspirasi Siswa
            </a>
            <ul class="navbar-menu">
                <li><a href="index.php"><i class="fas fa-home"></i> Beranda</a></li>
                <li><a href="tambah-aspirasi.php"><i class="fas fa-pen"></i> Kirim Aspirasi</a></li>
                <li><a href="history.php"><i class="fas fa-history"></i> History Aspirasi</a></li>
                <li><a href="login.php"><i class="fas fa-lock"></i> Admin</a></li>
            </ul>
        </div>
    </nav>

<div class="main-container">
    <div class="page-header">
        <h1>Dashboard Aspirasi</h1>
        <p>Sistem Pengaduan & Aspirasi Siswa</p>
    </div>

    <!-- ================= TUTORIAL SECTION ================= -->
    <div class="tutorial-header">
        <h2><i class="fas fa-graduation-cap" style="color: #6366f1; margin-right: 10px;"></i>Cara Menambahkan Aspirasi</h2>
        <p>Ikuti langkah-langkah sederhana berikut untuk mengirim aspirasi Anda</p>
    </div>

    <div class="tutorial-section">
        <div class="tutorial-card">
            <h3>
                <div class="step-number">1</div>
                Akses Halaman Tambah
            </h3>
            <p>Klik tombol "Kirim Aspirasi" di menu navigasi atau di halaman ini untuk mengakses form pengiriman.</p>
            <ul>
                <li>Menu navbar "Kirim Aspirasi"</li>
                <li>Tombol "Tambah Aspirasi" di bawah</li>
            </ul>
        </div>

        <div class="tutorial-card">
            <h3>
                <div class="step-number">2</div>
                Pilih NIS Siswa
            </h3>
            <p>Pilih NIS (Nomor Induk Siswa) Anda dari dropdown yang tersedia di form.</p>
            <ul>
                <li>Pastikan NIS yang dipilih benar</li>
                <li>Format: NIS - Kelas</li>
                <li>Hubungi admin jika NIS tidak ada</li>
            </ul>
        </div>

        <div class="tutorial-card">
            <h3>
                <div class="step-number">3</div>
                Pilih Kategori
            </h3>
            <p>Tentukan kategori aspirasi agar ditangani oleh divisi yang tepat di sekolah.</p>
            <ul>
                <li>Akademik & Pembelajaran</li>
                <li>Fasilitas Sekolah</li>
                <li>Keamanan & Keselamatan</li>
                <li>Kesehatan & Gizi</li>
            </ul>
        </div>

        <div class="tutorial-card">
            <h3>
                <div class="step-number">4</div>
                Masukkan Lokasi
            </h3>
            <p>Tuliskan lokasi atau tempat kejadian yang terkait dengan aspirasi Anda.</p>
            <ul>
                <li>Masukkan lokasi spesifik</li>
                <li>Contoh: Ruang Kelas 12A</li>
                <li>Contoh: Kantin, Halaman Sekolah</li>
            </ul>
        </div>

        <div class="tutorial-card">
            <h3>
                <div class="step-number">5</div>
                Tuliskan Keterangan
            </h3>
            <p>Jelaskan aspirasi Anda secara detail dan jelas agar mudah dipahami oleh pihak sekolah.</p>
            <ul>
                <li>Jelaskan masalah dengan detail</li>
                <li>Gunakan bahasa yang sopan</li>
                <li>Sertakan solusi jika ada</li>
            </ul>
        </div>

        <div class="tutorial-card">
            <h3>
                <div class="step-number">6</div>
                Verifikasi & Kirim
            </h3>
            <p>Periksa kembali semua data Anda, kemudian klik tombol "Simpan" untuk mengirim aspirasi.</p>
            <ul>
                <li>Pastikan semua data lengkap</li>
                <li>Periksa tidak ada typo</li>
                <li>Klik tombol Simpan</li>
            </ul>
        </div>

        <div class="tutorial-card">
            <h3>
                <div class="step-number">7</div>
                Cek Status Aspirasi
            </h3>
            <p>Setelah dikirim, Anda akan mendapatkan ID aspirasi untuk melacak statusnya. Gunakan tabel di bawah untuk melihat data aspirasi Anda.</p>
            <ul>
                <li>Catat ID aspirasi Anda</li>
                <li>Cek status di tabel bawah</li>
                <li>Tunggu feedback admin</li>
            </ul>
        </div>
    </div>

    <!-- ================= TIPS BOX ================= -->
    <div class="tutorial-tips">
        <h3>
            <i class="fas fa-lightbulb" style="color: #f59e0b;"></i> Tips Menulis Aspirasi yang Efektif
        </h3>
        <ul>
            <li><strong>Jadilah Spesifik:</strong> Jelaskan masalah dengan detail dan contoh konkret</li>
            <li><strong>Gunakan Bahasa Sopan:</strong> Hindari istilah kasar atau menyinggung</li>
            <li><strong>Tawarkan Solusi:</strong> Jika memungkinkan, sarankan solusi</li>
            <li><strong>Periksa Kembali:</strong> Baca ulang sebelum mengirim untuk memastikan tidak ada kesalahan</li>
        </ul>
    </div>

</div>
</body>
</html>