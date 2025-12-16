<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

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

    <!-- CONTENT -->
    <div class="container mt-4">
        <h4>Pesanan</h4>

        <table class="table table-bordered table-striped mt-3">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Menu</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <!-- CONTOH DATA -->
                <tr>
                    <td>1</td>
                    <td>Kopi Hitam</td>
                    <td>2</td>
                    <td>Rp 20.000</td>
                    <td>
                        <span class="badge bg-warning">Menunggu</span>
                    </td>
                    <td>
                        <a href="#" class="btn btn-success btn-sm">Selesai</a>
                    </td>
                </tr>

                <!-- nanti diisi dari database -->
            </tbody>
        </table>
    </div>

    <script src="assets/bootstrap-5.3.8-dist/js/bootstrap.min.js"></script>
    <script src="assets/js/admin.js"></script>
</body>

</html>