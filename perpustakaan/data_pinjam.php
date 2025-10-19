<?php
    include_once("config.php");

        if(isset($_POST['submit'])) {
            $tgl_pinjam = $_POST['tgl_pinjam'];
            $tgl_kembali = $_POST['tgl_kembali'];
            $id_buku = $_POST['judul_buku'];
            $id_anggota = $_POST['nama_anggota'];

            $result = mysqli_query($mysqli, "INSERT INTO peminjaman (id_buku, id_anggota, tgl_pinjam, tgl_kembali) VALUES ( '$id_buku', '$id_anggota', '$tgl_pinjam', '$tgl_kembali')");

            echo "DATA TELAH DITAMBAHKAN, <a href='dashboard_admin.php'>Back</a>";
        }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Dashboard Perpustakaan</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3" href="dashboard.php">Perpustakaan Nusantara</a>
            <!-- Sidebar Toggle-->
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
            <!-- Navbar Search-->
            <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
                <div class="input-group">
                    <input class="form-control" type="text" placeholder="Apa yang kamu cari?" aria-label="Apa yang kamu cari?" aria-describedby="btnNavbarSearch" />
                    <button class="btn btn-primary" id="btnNavbarSearch" type="button"><i class="fas fa-search"></i></button>
                </div>
            </form>
            <!-- Navbar-->
            <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="#!">Settings</a></li>
                        <li><a class="dropdown-item" href="#!">Log Aktivitas</a></li>
                        <li><hr class="dropdown-divider" /></li>
                        <li><a class="dropdown-item" href="../logout.php">Logout</a></li>
                    </ul>
                </li>
            </ul>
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
                    <h1 class="mt-4"><i class="fas fa-user"></i>
                        Rental Data
                    </h1>
                        <ol class="breadcrumb mb-2"></ol>
                        <div class="card mb-4"></div>
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                Rental Data Table<a class="btn btn-success" style="position:relative; float:right;" href="cetak_laporan_admin.php">Cetak Laporan</a>
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                    <tr>
                                        <th><center>Kode Pinjam</center></th>
                                        <th><center>Tanggal Pinjam</center></th>
                                        <th><center>Tanggal Kembali</center></th>
                                        <th><center>ID Anggota</center></th>
                                        <th><center>ID Buku</center></th>
                                        <th><center>Status</center></th>
                                        <th><center>Perpanjang/Pengembalian</center></th>
                                    </tr>
                                    </thead>
                                    <tfoot>
                                    <tr>
                                        <th><center>Kode Pinjam</center></th>
                                        <th><center>Tanggal Pinjam</center></th>
                                        <th><center>Tanggal Kembali</center></th>
                                        <th><center>ID Anggota</center></th>
                                        <th><center>ID Buku</center></th>
                                        <th><center>Status</center></th>
                                        <th><center>Perpanjang/Pengembalian</center></th>
                                    </tr>
                                    </tfoot>
                                    <tbody>
                                    <?php
                                        $result = mysqli_query($mysqli, "SELECT * FROM peminjaman where status='dipinjam'");

                                        if (!$result) {
                                            die("Query Error: " . mysqli_error($mysqli));
                                        }

                                        while ($user_data = mysqli_fetch_array($result)) {
                                            echo "<tr>";
                                            echo "<td><center>".$user_data['kd_pinjam']."</center></td>";
                                            echo "<td><center>".$user_data['tgl_pinjam']."</center></td>";
                                            echo "<td><center>".$user_data['tgl_kembali']."</center></td>";
                                            echo "<td><center>".$user_data['id_anggota']."</center></td>";
                                            echo "<td><center>".$user_data['id_buku']."</center></td>";
                                            echo "<td><center>".$user_data['status']."</center></td>";
                                            echo "<td><center><a href='update_peminjaman.php?kd_pinjam=".$user_data['kd_pinjam']."' class='btn btn-warning'>Perpanjang</a> | <a href='pengembalian.php?kd_pinjam=".$user_data['kd_pinjam']."' class='btn btn-danger'>Dikembalikan</a></center></td>";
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
