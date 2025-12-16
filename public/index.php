<?php
include '../config/database.php';


$kategori = $_GET['kategori'] ?? 'makanan';

$query = "SELECT * FROM menu WHERE kategori = '$kategori'";

if (!empty($_GET['searchbar'])) {
    $search = $_GET['searchbar'];
    $query .= " AND nama_menu LIKE '%$search%'";
}

$result = mysqli_query($conn, $query);

?>
<!DOCTYPE html>


<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Namua Cafe - Menu</title>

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

    <!-- Style -->
    <link rel="stylesheet" href="../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../assets/css/style.css" />
</head>

<body>
    <div class="header d-flex align-items-center">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="logo-container">
                <h3 class="m-0">Namua <span>Cafe</span></h3>
            </div>

            <form method="GET" action="index.php">
                <div class="g-input d-flex align-items-center gap-3 px-3 px-2">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input
                        id="query"
                        type="search"
                        class="input"
                        placeholder="Search..."
                        name="searchbar" />
                </div>
            </form>
        </div>
    </div>

    <main id="menu" class="menu">
        <div class="container">
            <ul class="nav nav-tabs mb-4">
                <li class="nav-item">
                    <a class="nav-link <?= ($kategori == 'makanan') ? 'active' : '' ?>"
                        href="?kategori=makanan">
                        🍽️ Makanan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($kategori == 'minuman') ? 'active' : '' ?>"
                        href="?kategori=minuman">
                        ☕ Minuman
                    </a>
                </li>
            </ul>

            <div class="row g-4">
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <div class="col-md-3">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title"><?= $row['nama_menu'] ?></h5>

                                    <p class="card-text">
                                        Kategori: <?= $row['kategori'] ?>
                                    </p>

                                    <p class="fw-bold">
                                        Rp <?= number_format($row['harga']) ?>
                                    </p>

                                    <!-- FORM PESAN -->
                                    <form action="../process/pesan_process.php" method="POST">
                                        <input type="hidden" name="id_menu" value="<?= $row['id_menu'] ?>">
                                        <input type="hidden" name="harga" value="<?= $row['harga'] ?>">

                                        <button type="submit" class="btn btn-primary w-100">
                                            Pesan
                                        </button>
                                    </form>


                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-center">Menu tidak ditemukan</p>
                <?php endif; ?>
            </div>

    </main>


    <script src="../assets/bootstrap-5.3.8-dist/js/bootstrap.min.js"></script>
</body>

</html>