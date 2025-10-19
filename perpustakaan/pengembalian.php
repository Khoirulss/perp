<?php
include_once("config.php");

if (isset($_GET['kd_pinjam'])) {
    $kd_pinjam = $_GET['kd_pinjam'];

    // Update status menjadi dikembalikan
    $updateQuery = "UPDATE peminjaman SET status='dikembalikan' WHERE kd_pinjam='$kd_pinjam'";
    $result = $mysqli->query($updateQuery);

    if ($result) {
        header("Location: data_pinjam.php");
    } else {
        echo "Gagal mengembalikan buku: " . $mysqli->error;
    }
}

// Mengambil data peminjaman yang statusnya dikembalikan
$result = $mysqli->query("SELECT kd_pinjam, id_anggota, id_buku, tgl_pinjam, tgl_kembali, status 
                          FROM peminjaman WHERE status = 'dikembalikan' ORDER BY kd_pinjam DESC");

// Pastikan Anda memeriksa apakah $mysqli terdefinisi dengan benar
if (!$result) {
    die('Query Error: ' . $mysqli->error);
}

?>

<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Data Pengembalian - Perpustakan Nasional</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>
<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3" href="buku.php">Perpustakaan Nasional</a>
    </nav>

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <center><img src="nusanayam.png" alt="Deskripsi Gambar" width="100" height="100"></center>
                            <a class="nav-link" href="dashboard.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>

                            <div class="sb-sidenav-menu-heading">Interface</div>
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseBooks" aria-expanded="false" aria-controls="collapseBooks">
                                <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
                                Book Data
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseBooks" aria-labelledby="headingTwo" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="buku.php">
                                        <div class="sb-nav-link-icon"><i class="fas fa-book"></i></div>
                                        Book Data
                                    </a>
                                    <a class="nav-link" href="add_buku.php">
                                        <div class="sb-nav-link-icon"><i class="fas fa-book"></i></div>
                                        Add Book Data
                                    </a>
                                </nav>
                            </div>

                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseUsers" aria-expanded="false" aria-controls="collapseUsers">
                                <div class="sb-nav-link-icon"><i class="fas fa-user"></i></div>
                                User Data
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseUsers" aria-labelledby="headingTwo" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="user.php">
                                        <div class="sb-nav-link-icon">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        User Data
                                    </a>
                                    <a class="nav-link" href="add_user.php">
                                        <div class="sb-nav-link-icon">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        Add User Data
                                    </a>
                                </nav>
                            </div>

                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapsepengguna" aria-expanded="false" aria-controls="collapsepengguna">
                                <div class="sb-nav-link-icon">
                                    <i class="fas fa-user"></i>
                                </div>
                                Member Data
                                <div class="sb-sidenav-collapse-arrow">
                                    <i class="fas fa-angle-down"></i>
                                </div>
                            </a>
                            <div class="collapse" id="collapsepengguna" aria-labelledby="headingTwo" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="data_anggota.php">
                                        <div class="sb-nav-link-icon">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        Member Data
                                    </a>
                                    <a class="nav-link" href="add_anggota.php">
                                        <div class="sb-nav-link-icon">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        Add Member Data
                                    </a>
                                </nav>
                            </div>
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapsepeminjam" aria-expanded="false" aria-controls="collapsepeminjam">
                                <div class="sb-nav-link-icon">
                                    <i class="fas fa-user"></i>
                                </div>
                                Rental Data
                                <div class="sb-sidenav-collapse-arrow">
                                    <i class="fas fa-angle-down"></i>
                                </div>
                            </a>
                            <div class="collapse" id="collapsepeminjam" aria-labelledby="headingTwo" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="data_pinjam.php">
                                        <div class="sb-nav-link-icon">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        Rental Data
                                    </a>
                                    <a class="nav-link" href="add_peminjaman.php">
                                        <div class="sb-nav-link-icon">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        Add Rental Data
                                    </a>
                                </nav>
                            </div>
                            <div class="sb-sidenav-menu-heading">Login Screens</div>
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapseAuth" aria-expanded="false" aria-controls="pagesCollapseAuth">
                                <div class="sb-nav-link-icon"><i class="fas fa-user"></i></div>
                                Autentikasi
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="pagesCollapseAuth" aria-labelledby="headingAuth" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="index.php">Login</a>
                                    <a class="nav-link" href="register.php">Register</a>
                                </nav>
                            </div>

                            <div class="sb-sidenav-menu-heading">Table Data</div>

                            <a class="nav-link" href="table_buku.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                                Book Data Table
                            </a>

                            <a class="nav-link" href="table_user.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                                User Data Table
                            </a>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Entered as:</div>
                        <?php echo isset($_SESSION['admin']) ? $_SESSION['User'] : 'User'; ?>
                    </div>
                </nav>
            </div>

        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4"><i class="fas fa-book"></i>
                        Return Data
                    </h1>
                    <ol class="breadcrumb mb-2"></ol>
                    <div class="card mb-4"></div>
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-table me-1"></i>
                            Return Book
                        </div>
                            <div class="card-body">
                                <table id="datatablesSimple" class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>KD Pinjam</th>
                                            <th>ID Anggota</th>
                                            <th>ID Buku</th>
                                            <th>Tanggal Pinjam</th>
                                            <th>Tanggal Kembali</th>
                                            <th>Status</th>
                                            <th>Delete</th>
                                        </tr>
                                    </thead>
                                    <tbody id="data-body">
                                        <?php
                                        while ($user_data = mysqli_fetch_array($result)) {
                                            echo "<tr>";
                                            echo "<td><center>" . $user_data['kd_pinjam'] . "</center></td>";
                                            echo "<td><center>" . $user_data['id_anggota'] . "</center></td>";
                                            echo "<td><center>" . $user_data['id_buku'] . "</center></td>";
                                            echo "<td><center>" . $user_data['tgl_pinjam'] . "</center></td>";
                                            echo "<td><center>" . $user_data['tgl_kembali'] . "</center></td>";
                                            echo "<td><center>" . $user_data['status'] . "</center></td>";
                                            echo "<td><center>
                                            <a href='delete_pengembalian.php?kd_pinjam={$user_data['kd_pinjam']}' class='btn btn-danger'>DELETE</a>
                                            </center></td>";
                                            echo "</tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                    </div>
                </div>
            </main>

            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">Copyright &copy; Khrl 2024</div>
                        <div>
                            <a href="#">Privacy Policy</a>
                            &middot;
                            <a href="#">Terms &amp; Conditions</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    <script src="js/datatables-simple-demo.js"></script>
</body>
</html>
