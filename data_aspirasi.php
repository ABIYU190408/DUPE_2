<?php
session_start();
include 'db.php';

if($_SESSION["status_login"] != true){
    echo '<script>window.location="login.php"</script>';
    exit;
}

// Delete action
if(isset($_GET['delete'])){
    $id = mysqli_real_escape_string($conn, $_GET['delete']);

    // Ambil id_pelaporan terkait sebelum hapus
    $res = mysqli_query($conn, "SELECT id_pelaporan FROM aspirasi WHERE id_aspirasi = '$id'");
    $id_pelaporan = null;
    if($res && mysqli_num_rows($res) > 0){
        $row = mysqli_fetch_assoc($res);
        $id_pelaporan = $row['id_pelaporan'];
    }

    // Hapus aspirasi terlebih dahulu (agar foreign key tidak memblokir)
    $delete = mysqli_query($conn, "DELETE FROM aspirasi WHERE id_aspirasi = '$id'");

    if($delete){
        // Jika ada id_pelaporan, hapus juga dari input_aspirasi
        if(!empty($id_pelaporan)){
            mysqli_query($conn, "DELETE FROM input_aspirasi WHERE id_pelaporan = '$id_pelaporan'");
        }
        echo '<script>alert("Data berhasil dihapus! (termasuk input aspirasi terkait)"); window.location="data_aspirasi.php"</script>';
    } else {
        echo '<script>alert("Gagal menghapus data!"); window.location="data_aspirasi.php"</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Aspirasi - Sistem Aspirasi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar">
    <div class="navbar-container">

        <a href="dashboard.php" class="navbar-brand">
            🎓 Sistem Aspirasi
        </a>

        <ul class="navbar-menu">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="data_aspirasi.php">Aspirasi</a></li>
            <li><a href="data_input_aspirasi.php">Input Aspirasi</a></li>
            <li><a href="data_siswa.php">Siswa</a></li>
            <li><a href="data_kategori.php" class="active">Kategori</a></li>
        </ul>

        <div class="navbar-user">
            <strong><?= $_SESSION["username"]; ?></strong>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>

    </div>
</nav>

    <!-- MAIN CONTENT -->
    <div class="main-container">
        <div class="page-header">
            <h1>📤 Data Aspirasi</h1>
            <p>Kelola semua data aspirasi siswa</p>
        </div>

        <div class="table-container">
            <div class="table-header">
                <h2>Daftar Aspirasi</h2>
            </div>

            <?php
            // Ambil opsi siswa dan kategori untuk filter
            $siswa_res = mysqli_query($conn, "SELECT nis, kelas FROM siswa ORDER BY nis ASC");
            $kategori_res = mysqli_query($conn, "SELECT id_kategori, ket_kategori FROM kategori ORDER BY ket_kategori ASC");

            // Tangkap filter dari GET
            $filter_date = isset($_GET['date']) ? mysqli_real_escape_string($conn, $_GET['date']) : '';
            $filter_month = isset($_GET['month']) ? mysqli_real_escape_string($conn, $_GET['month']) : '';
            $filter_nis = isset($_GET['nis']) ? mysqli_real_escape_string($conn, $_GET['nis']) : '';
            $filter_kategori = isset($_GET['id_kategori']) ? mysqli_real_escape_string($conn, $_GET['id_kategori']) : '';
            $filter_status = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';

            // Build SQL dengan join ke input_aspirasi, kategori, dan siswa (untuk kelas)
            $sql = "SELECT a.*, i.nis, i.id_kategori, i.lokasi, i.ket, i.created_at, k.ket_kategori, s.kelas FROM aspirasi a LEFT JOIN input_aspirasi i ON a.id_pelaporan = i.id_pelaporan LEFT JOIN kategori k ON i.id_kategori = k.id_kategori LEFT JOIN siswa s ON i.nis = s.nis WHERE 1=1";

            if(!empty($filter_date)){
                $sql .= " AND DATE(i.created_at) = '". $filter_date ."'";
            }

            if(!empty($filter_month)){
                // expected format: YYYY-MM
                $ym = explode('-', $filter_month);
                if(count($ym) == 2){
                    $year = (int)$ym[0];
                    $month = (int)$ym[1];
                    $sql .= " AND YEAR(i.created_at) = '". $year ."' AND MONTH(i.created_at) = '". $month ."'";
                }
            }

            if(!empty($filter_nis)){
                $sql .= " AND i.nis = '". $filter_nis ."'";
            }

            if(!empty($filter_kategori)){
                $sql .= " AND i.id_kategori = '". $filter_kategori ."'";
            }

            if(!empty($filter_status)){
                $sql .= " AND a.status = '". $filter_status ."'";
            }

            $sql .= " ORDER BY a.id_aspirasi DESC";
            $query = mysqli_query($conn, $sql);
            ?>

            <form method="get" class="filter-form">
                <label>Per Tanggal: <input type="date" name="date" value="<?= htmlspecialchars($filter_date) ?>"></label>
                <label>Per Bulan: <input type="month" name="month" value="<?= htmlspecialchars($filter_month) ?>"></label>
                <label>Per Siswa:
                    <select name="nis">
                        <option value="">-- Semua Siswa --</option>
                        <?php while($s = mysqli_fetch_assoc($siswa_res)): ?>
                            <option value="<?= $s['nis'] ?>" <?= ($filter_nis == $s['nis'])? 'selected' : '' ?>><?= $s['nis'] ?> - <?= $s['kelas'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </label>
                <label>Per Kategori:
                    <select name="id_kategori">
                        <option value="">-- Semua Kategori --</option>
                        <?php while($k = mysqli_fetch_assoc($kategori_res)): ?>
                            <option value="<?= $k['id_kategori'] ?>" <?= ($filter_kategori == $k['id_kategori'])? 'selected' : '' ?>><?= $k['ket_kategori'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </label>

                <label>Per Status:
                    <select name="status">
                        <option value="">-- Semua Status --</option>
                        <option value="Menunggu" <?= ($filter_status == 'Menunggu')? 'selected' : '' ?>>Menunggu</option>
                        <option value="Proses" <?= ($filter_status == 'Proses')? 'selected' : '' ?>>Proses</option>
                        <option value="Selesai" <?= ($filter_status == 'Selesai')? 'selected' : '' ?>>Selesai</option>
                    </select>
                </label>

                <div class="filter-actions">
                    <button type="submit" class="btn">Terapkan</button>
                    <a href="data_aspirasi.php" class="btn btn-secondary">Reset</a>
                </div>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>ID Pelaporan</th>
                        <th>Tanggal</th>
                        <th>NIS</th>
                        <th>Kelas</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Feedback</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if(mysqli_num_rows($query) > 0):
                        while ($row = mysqli_fetch_array($query)):
                            $status = strtolower($row['status']);
                    ?>
                    <tr>
                        <td><strong>#<?= $row['id_aspirasi']?></strong></td>
                        <td><?= $row['id_pelaporan'] ?></td>
                        <td><?= isset($row['created_at']) ? $row['created_at'] : '-' ?></td>
                        <td><?= isset($row['nis']) ? $row['nis'] : '-' ?></td>
                        <td><?= isset($row['kelas']) ? $row['kelas'] : '-' ?></td>
                        <td><?= isset($row['ket_kategori']) ? $row['ket_kategori'] : '-' ?></td>
                        <td><?= isset($row['lokasi']) ? $row['lokasi'] : '-' ?></td>
                        <td><span class="badge <?= $status ?>"><?= $row['status'] ?></span></td>
                        <td><small><?= substr($row['feedback'], 0, 40) ?></small></td>
                        <td>
                            <a href="edit_aspirasi.php?id=<?= $row['id_aspirasi'] ?>" class="btn btn-warning btn-sm">JAWAB</a>
                            <a href="?delete=<?= $row['id_aspirasi'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">🗑️ Hapus</a>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <tr>
                        <td colspan="9">
                            <div class="empty-state">
                                <p>Tidak ada data aspirasi</p>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer style="text-align: center; padding: 20px; color: #64748b; font-size: 14px; margin-top: 40px; border-top: 1px solid #e2e8f0;">
        <p>&copy; 2026 Sistem Aspirasi Siswa</p>
    </footer>
</body>
</html>
