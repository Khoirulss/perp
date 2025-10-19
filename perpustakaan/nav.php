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