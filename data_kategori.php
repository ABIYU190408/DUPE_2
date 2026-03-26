<?php
session_start();
include 'db.php';

/* ===============================
   CEK LOGIN
================================*/
if (!isset($_SESSION["status_login"]) || $_SESSION["status_login"] != true) {
    echo '<script>window.location="login.php"</script>';
    exit;
}

/* ===============================
   TAMBAH KATEGORI
================================*/
if (isset($_POST['submit'])) {

    $ket_kategori = mysqli_real_escape_string(
        $conn,
        trim($_POST['ket_kategori'])
    );

    if (empty($ket_kategori)) {
        echo "<script>
                alert('Keterangan kategori harus diisi!');
                window.location='data_kategori.php';
              </script>";
        exit;
    } else {

        $add = mysqli_query(
            $conn,
            "INSERT INTO kategori (ket_kategori)
             VALUES ('$ket_kategori')"
        );

        if ($add) {
            echo '<script>alert("Data berhasil ditambahkan!"); window.location="data_kategori.php"</script>';
            exit;
        } else {
            echo '<script>alert("Gagal menambahkan data!"); window.location="data_kategori.php"</script>';
        }
    }
}

/* ===============================
   DELETE KATEGORI
================================*/
if (isset($_GET['delete'])) {

    $id = (int) $_GET['delete'];

    $delete = mysqli_query(
        $conn,
        "DELETE FROM kategori WHERE id_kategori = '$id'"
    );

    if ($delete) {
        echo "<script>
                alert('Kategori berhasil dihapus!');
                window.location='data_kategori.php';
              </script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kategori</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .layout-content {
            display: flex;
            gap: 20px;
        }

        .form-kecil {
            flex: 0 0 28%;
            min-width: 300px;
        }

        .tabel-besar {
            flex: 1;
            min-width: 0;
        }
    </style>
</head>

<body>

    <!-- ===============================
        NAVBAR
================================ -->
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

    <!-- ===============================
        MAIN CONTENT
================================ -->
    <div class="main-container">

        <div class="page-header">
            <h1>📋 Kelola Kategori</h1>
        </div>

        <div class="layout-content">
            <!-- FORM TAMBAH KATEGORI (KECIL) -->
            <div class="form-kecil">
                <div class="form-container">
                    <h3>➕ Tambah Kategori</h3>

                    <form method="POST">
                        <div class="form-group">
                            <label>Keterangan</label>
                            <input type="text" name="ket_kategori" class="form-control" required>
                        </div>

                        <button type="submit" name="submit" class="btn btn-success" style="width:100%;">
                            ✅ Simpan
                        </button>
                    </form>
                </div>
            </div>

            <!-- TABEL DATA KATEGORI (BESAR) -->
            <div class="tabel-besar">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $query = mysqli_query($conn, "SELECT * FROM kategori ORDER BY id_kategori ASC");

                            if (mysqli_num_rows($query) > 0) :
                                while ($row = mysqli_fetch_assoc($query)) :
                            ?>
                                    <tr>
                                        <td><?= $row['id_kategori']; ?></td>
                                        <td><?= $row['ket_kategori']; ?></td>
                                        <td>
                                            <a href="?delete=<?= $row['id_kategori']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus kategori ini?')">
                                                🗑️ Hapus
                                            </a>
                                        </td>
                                    </tr>
                                <?php
                                endwhile;
                            else:
                                ?>
                                <tr>
                                    <td colspan="3">Belum ada kategori</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>

<!-- footer -->
    <footer style="text-align: center; padding: 20px; color: #64748b; font-size: 14px; margin-top: 40px; border-top: 1px solid #e2e8f0;">
        <p>&copy; 2026 Sistem Aspirasi Siswa</p>
    </footer>

</html>