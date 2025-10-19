<!-- Laporan -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Peminjaman</title>
    <style>
        /* CSS untuk layout halaman laporan */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>

    <h2>Laporan Peminjaman Buku</h2>
    <table>
        <thead>
            <tr>
                <th>ID Buku</th>
                <th>Nama Anggota</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Koneksi database
            include 'config.php';

            // Ambil data dari tabel peminjaman
            $query = "SELECT * FROM peminjam";
            $result = mysqli_query($mysqli, $query);

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id_buku'] . "</td>";
                echo "<td>" . $row['id_anggota'] . "</td>";
                echo "<td>" . $row['tgl_pinjam'] . "</td>";
                echo "<td>" . $row['tgl_kembali'] . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>

    <!-- Tombol Cetak -->
    <button onclick="printReport()" class="no-print">Cetak Laporan</button>

    <script>
        // Fungsi JavaScript untuk memicu cetak halaman
        function printReport() {
            window.print();
        }
    </script>

</body>
</html>