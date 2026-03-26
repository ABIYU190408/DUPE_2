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

    <!-- ================= SEARCH + FILTER ================= -->
    <div class="search-box">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2><i class="fas fa-search"></i> Cari Aspirasi</h2>
            <button type="button" class="btn btn-success" onclick="location.href='tambah-aspirasi.php'">
                <i class="fas fa-plus"></i> Tambah Aspirasi
            </button>
        </div>
        <form method="POST" class="filter-form">
            <!-- Search NIS -->
            <label>
                <i class="fas fa-id-card"></i> NIS Siswa
                <input type="text" name="nis" placeholder="Masukkan NIS..." value="<?= $search_nis ?>">
            </label>

            <!-- Filter Status -->
            <label>
                <i class="fas fa-tasks"></i> Status
                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="Selesai" <?= ($search_status=='Selesai')?'selected':'' ?>>✓ Selesai</option>
                    <option value="Proses"  <?= ($search_status=='Proses')?'selected':'' ?>>⟳ Proses</option>
                    <option value="Menunggu"<?= ($search_status=='Menunggu')?'selected':'' ?>>⧗ Menunggu</option>
                </select>
            </label>

            <div class="filter-actions">
                <button type="submit" name="search" class="btn">
                    <i class="fas fa-search"></i> Cari
                </button>
                <button type="reset" class="btn btn-secondary">
                    <i class="fas fa-redo"></i> Reset
                </button>
            </div>
        </form>
        <div class="search-info">
            <i class="fas fa-info-circle"></i> Kosongkan pencarian untuk melihat semua data
        </div>
    </div>

    <!-- ================= TABLE ================= -->
    <div class="table-container">
        <div class="table-header">
            <h2>History Aspirasi Siswa</h2>
        </div>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>NIS</th>
                    <!-- <th>Kelas</th> -->
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Keterangan</th>
                    <th>Status</th>
                    <th>Feedback</th>
                </tr>
            </thead>
            <tbody>
<?php
$no = 1;
if(mysqli_num_rows($query) > 0){
    while($row = mysqli_fetch_assoc($query)){
        $status_lower = strtolower($row['status']);
        $badge_class = $status_lower === 'selesai' ? 'badge-selesai' : ($status_lower === 'proses' ? 'badge-proses' : 'badge-menunggu');
?>
<tr>
    <td style="text-align: center; font-weight: 600;"><?= $no++ ?></td>
    <td>
        <i class="fas fa-calendar-alt"></i>
        <?= date('d/m/Y H:i', strtotime($row['created_at'])) ?>
    </td>
    <td style="font-weight: 600;"><?= $row['nis'] ?></td>
    <!-- <td><?= $row['kelas'] ?></td> -->
    <td>
        <i class="fas fa-tag" ></i>
        <?= $row['ket_kategori'] ?>
    </td>
    <td>
        <i class="fas fa-map-marker-alt"></i>
        <?= $row['lokasi'] ?>
    </td>
    <td><?= $row['ket'] ?></td>
    <td>
        <span class="badge <?= $badge_class ?>">
            <?php 
            if($status_lower === 'selesai') echo '✓ Selesai';
            elseif($status_lower === 'proses') echo '⟳ Proses';
            else echo '⧗ Menunggu';
            ?>
        </span>
    </td>
    <td><?= $row['feedback'] ?></td>
</tr>
<?php
    }
}else{
?>
<tr>
    <td colspan="9" class="text-center" style="padding: 40px;">
        <div class="empty-state">
            <div class="empty-state-icon">📭</div>
            <h3>Data Tidak Ditemukan</h3>
            <p>Tidak ada aspirasi yang sesuai dengan filter pencarian Anda</p>
        </div>
    </td>
</tr>
<?php } ?>
            </tbody>
        </table>
    </div>

</div>
</body>
</html>