<?php
require 'functions.php';
requireLogin();

// Ambil jumlah produk user
$user_id = $_SESSION['user_id'];
$count_query = "SELECT COUNT(*) as total FROM products WHERE user_id = $user_id";
$count_result = mysqli_query($conn, $count_query);
$total_products = mysqli_fetch_assoc($count_result)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - User Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <table width="100%" border="0">
        <tr>
            <td width="200" valign="top">
                <!-- Sidebar -->
                <div class="sidebar">
                    <h3>Admin Gudang</h3>
                    <hr>
                    <a href="dashboard.php" class="active">Dashboard</a><br>
                    <a href="products.php">Produk</a><br>
                    <a href="profile.php">Profil</a><br>
                    <a href="change-password.php">Password</a><br>
                    <hr>
                    <a href="logout.php" class="logout">Logout</a>
                </div>
            </td>
            <td valign="top">
                <!-- Main Content -->
                <h2>Dashboard</h2>
                <p>Selamat datang, <strong><?php echo $_SESSION['nama_lengkap']; ?></strong></p>
                <hr>
                
                <!-- Statistik -->
                <h3>Statistik</h3>
                <table border="1" cellpadding="10" width="100%">
                    <tr>
                        <td align="center">
                            <strong><?php echo $total_products; ?></strong><br>
                            Total Produk
                        </td>
                        <td align="center">
                            <strong><?php echo $_SESSION['status']; ?></strong><br>
                            Status Akun
                        </td>
                        <td align="center">
                            <strong><?php echo $_SESSION['email']; ?></strong><br>
                            Email
                        </td>
                    </tr>
                </table>
                <br>
                
                <!-- Menu Cepat -->
                <h3>Menu Cepat</h3>
                <a href="product-create.php" class="btn btn-primary">Tambah Produk</a>
                <a href="products.php" class="btn">Lihat Produk</a>
                <a href="profile.php" class="btn">Edit Profil</a>
                <br><br>
                
                <!-- Produk Terbaru -->
                <h3>Produk Terbaru</h3>
                <?php
                $recent_query = "SELECT * FROM products WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 5";
                $recent_result = mysqli_query($conn, $recent_query);
                
                if (mysqli_num_rows($recent_result) > 0):
                ?>
                    <table border="1" cellpadding="8" cellspacing="0" width="100%">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                        </tr>
                        <?php while($product = mysqli_fetch_assoc($recent_result)): ?>
                        <tr>
                            <td><?php echo $product['kode_produk']; ?></td>
                            <td><?php echo $product['nama_produk']; ?></td>
                            <td><?php echo $product['kategori']; ?></td>
                            <td>Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></td>
                            <td><?php echo $product['stok']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </table>
                <?php else: ?>
                    <p>Belum ada produk. <a href="product-create.php">Tambah produk</a></p>
                <?php endif; ?>
            </td>
        </tr>
    </table>
</body>
</html>