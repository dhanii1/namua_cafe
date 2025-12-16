<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include "../config/database.php";

// Ambil data menu
$query = mysqli_query($conn, "SELECT * FROM menu ORDER BY id_menu DESC");
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

    <!-- Font Family -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400..700;1,400..700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet" />

    <!-- Icon -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer" />

    <!-- style -->
    <link rel="stylesheet" href="assets/bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">

</head>

<body>
    <div class="header d-flex ">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="logo-container">
                <h3 class="m-0">Namua Cafe <span>- Admin</span></h3>
            </div>

            <nav>
                <a href="index.php">Pesanan</a>
                <a href="menu.php">Menu</a>
                <a href="laporan.php">Laporan</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </div>

    <div class="content-menu container">
        <h4>Kelola Menu</h4>

<!-- FORM TAMBAH MENU -->
<form method="POST" action="../process/menu_process.php" class="mb-4">
    <input type="hidden" name="aksi" value="tambah">

    <div class="row">
        <div class="col-md-3">
            <input type="text" name="nama_menu" class="form-control" placeholder="Nama Menu" required>
        </div>
        <div class="col-md-2">
            <input type="number" name="harga" class="form-control" placeholder="Harga" required>
        </div>
        <div class="col-md-3">
            <input type="text" name="kategori" class="form-control" placeholder="Kategori">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary">Tambah</button>
        </div>
    </div>
</form>

<!-- TABEL MENU -->
<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama Menu</th>
            <th>Harga</th>
            <th>Kategori</th>
            <th width="180">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no=1; while($row = mysqli_fetch_assoc($query)) : ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['nama_menu'] ?></td>
            <td>Rp <?= number_format($row['harga']) ?></td>
            <td><?= $row['kategori'] ?></td>
            <td>
                <!-- FORM EDIT -->
                <form action="../process/menu_process.php" method="POST" class="d-inline">
                    <input type="hidden" name="aksi" value="edit">
                    <input type="hidden" name="id_menu" value="<?= $row['id_menu'] ?>">
                    <input type="hidden" name="nama_menu" value="<?= $row['nama_menu'] ?>">
                    <input type="hidden" name="harga" value="<?= $row['harga'] ?>">
                    <input type="hidden" name="kategori" value="<?= $row['kategori'] ?>">
                    <button class="btn btn-warning btn-sm">Edit</button>
                </form>

                <!-- HAPUS -->
                <a href="../process/menu_process.php?aksi=hapus&id=<?= $row['id_menu'] ?>"
                   onclick="return confirm('Hapus menu ini?')"
                   class="btn btn-danger btn-sm">Hapus</a>
            </td>
        </tr>
        <?php endwhile ?>
    </tbody>
</table>
        
    </div>

    <script src="assets/bootstrap-5.3.8-dist/js/bootstrap.min.js"></script>
    <script src="assets/js/admin.js"></script>
</body>

</html>