<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=\, initial-scale=1.0">
    <title>Hasil Survei</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>
</head>

<body>
    <?php include "../config/database.php"; ?>
    <?php include 'layout_bidang.php'; ?>
    <!-- =============== Navigation ================ -->
    <div class="container">
        

        <!-- ========================= Main ==================== -->
        <div class="main">
            <div class="topbar">
                <div class="toggle">
                    <ion-icon name="menu-outline"></ion-icon>
                </div>
         

            <div class="dropdown">
            <button class="dropbtn">-Jenis Survei-
            </button>
            <div class="dropdown-content">
                <a href="survei.php">Survei Keseluruhan</a>
                <a href="halaman_interaksi.php">Survei Interaksi</a>
                <a href="halaman_cepat.php">Survei Cepat</a>
                <a href="halaman_tepat.php">Survei Tepat</a>
                <a href="halaman_masalah.php">Survei Masalah</a>
                <a href="halaman_kesalahan.php">Survei Kesalahan</a>
            </div>
            </div>


            <!-- cetak Excel -->
            <div class="user" id="cetak">
                <form action="cetak_survei_kesalahan.php" method="get">
                    <input type="hidden" name="id_bidang" value="<?php echo $_SESSION['id_bidang']; ?>"> 
                    <button type="submit">Cetak Excel</button>
                </form>
            </div>

            </div>
         <!-- Bagian Grafik -->
         <div class="chart-container" style="width: aut; margin: auto;">
                <canvas id="myChart"></canvas>
            </div>
            
            <?php
            $id_bidang = $_SESSION['id_bidang'];

            // Query untuk data grafik
            if (isset($_GET['cari'])) {
                $cari = $_GET['cari'];
                $queryCategories = "SELECT 
                                        SUM(survei_kesalahansurvei_kesalahan='Sangat Puas') as sp,
                                        SUM(survei_kesalahansurvei_kesalahan='Puas') as p,
                                        SUM(survei_kesalahansurvei_kesalahan='Netral') as n,
                                        SUM(survei_kesalahansurvei_kesalahan='Tidak Puas') as tp,
                                        SUM(survei_kesalahansurvei_kesalahan='Sangat Tidak Puas') as stp
                                    FROM survei 
                                    WHERE id_bidang = '$id_bidang' AND tgl_survei LIKE '%" . $cari . "%'";
            } else {
                $queryCategories = "SELECT 
                                        SUM(survei_kesalahan='Sangat Puas') as sp,
                                        SUM(survei_kesalahan='Puas') as p,
                                        SUM(survei_kesalahan='Netral') as n,
                                        SUM(survei_kesalahan='Tidak Puas') as tp,
                                        SUM(survei_kesalahan='Sangat Tidak Puas') as stp
                                    FROM survei 
                                    WHERE id_bidang = '$id_bidang'";
            }

            $resultCategories = mysqli_query($conn, $queryCategories);
            $dataCategories = mysqli_fetch_assoc($resultCategories);

            $categories = array('Sangat Puas', 'Puas', 'Netral', 'Tidak Puas', 'Sangat Tidak Puas');
            $categoryValues = array($dataCategories['sp'], $dataCategories['p'], $dataCategories['n'], $dataCategories['tp'], $dataCategories['stp']);
            ?>

            <script>
                var xValues = <?php echo json_encode($categories); ?>;
                var yValues = <?php echo json_encode($categoryValues); ?>;
                var barColors = ["red", "green", "blue", "orange", "brown"];

                new Chart("myChart", {
                    type: "bar",
                    data: {
                        labels: xValues,
                        datasets: [{
                            backgroundColor: barColors,
                            data: yValues
                        }]
                    },
                    options: {
                        legend: { display: false },
                        title: {
                            display: true,
                            text: "Grafik Survei Kesalahan"
                        }
                    }
                });
            </script>

        </div>

        </div>

       











    <!-- =========== Scripts =========  -->
    <script src="../assets/js/main.js"></script>

     <!-- ====== ionicons ======= -->
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <!-- <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script> -->
    
    <!-- pilih berdasarkan tahun  -->
    <script>
    document.getElementById("tahunSelect").addEventListener("change", function() {
        this.form.submit();
    });
    </script>

</body>
</html>
