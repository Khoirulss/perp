<?php

if(isset($_POST['submit'])) {
    $id = $_POST['id'];
    $pengguna = $_POST['pengguna'];
    $sandi = $_POST['sandi'];
    $email = $_POST['email'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $alamat = $_POST['alamat'];
    $level = $_POST['level'];

    include 'config.php';
    $result = mysqli_query($mysqli, "INSERT INTO users (id, pengguna, sandi, email, nama_lengkap, alamat, level) VALUES('$id','$pengguna','$sandi','$email','$nama_lengkap','$alamat','$level')");
    
    if ($result) {
            header("Location: index.php");
        } else {
            echo "Error updating record: " . mysqli_error($mysqli);
        }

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
        <title>Register - SB Admin</title>
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="bg-primary">
        <div id="layoutAuthentication">
            <div id="layoutAuthentication_content">
                <main>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-7">
                                <div class="card shadow-lg border-0 rounded-lg mt-5">
                                    <div class="card-header"><h3 class="text-center font-weight-light my-4"><i class="fas fa-registered"></i>
                                        Create Account
                                    </h3></div>
                                    <div class="card-body">
                                        <form action="register.php" name="form" method="post">
                                            <table class="table">
                                                <tr>
                                                    <td>Pengguna</td>
                                                    <td><input type="text" name="pengguna" class="form-control"></td>
                                                </tr>
                                                <tr>
                                                    <td>Sandi</td>
                                                    <td><input type="text" name="sandi" class="form-control"></td>
                                                </tr>
                                                <tr>
                                                    <td>Email</td>
                                                    <td><input type="text" name="email" class="form-control"></td>
                                                </tr>
                                                <tr>
                                                    <td>Nama Lengkap</td>
                                                    <td><input type="text" name="nama_lengkap" class="form-control"></td>
                                                </tr>
                                                <tr>
                                                    <td>Alamat</td>
                                                    <td><input type="text" name="alamat" class="form-control"></td>
                                                    <td><input type="hidden" name="id"></td>
                                                </tr>
                                                <tr>
                                                    <td>Level</td>
                                                    <td><input type="text" name="level" class="form-control"></td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <td style="text-align: right;"><input type="submit" name="submit" value="Register" class="btn btn-primary"></td>
                                                    </td>
                                                </tr>
                                            </table>
                                        </form>
                                    </div>
                                    <div class="card-footer text-center py-3">
                                        <div class="small"><a href="index.php">Have an account? Go to login</a></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
            <div id="layoutAuthentication_footer">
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
    </body>
</html>
