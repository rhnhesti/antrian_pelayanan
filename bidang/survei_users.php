<?php 
session_start(); 
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
}
include '../config/database.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=\, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="../assets/css/main.css">
</head>
<body>

        <!-- ======================= Tabel ================== -->
        <div class="tableUsers">
            <form action="#" method="POST">
                <table class="content-tableUsers">
                <caption>"Ratingmu, Pedoman Perbaikan: Bersama Menuju Pelayanan Terbaik!"</caption>
                    <thead>
                    <tr>
                        <th colspan="5">BERI RATING BAGAIMANA PELAYANAN INI</th>
                    </tr>
                    </thead>
                    <tbody>
                        <!-- TANGGAL -->
                        <input type="hidden" name="tgl_survei" value="<?php echo date('Y-m-d H:i:s'); ?>">

                        <!-- SURVEI INTERAKSI -->
                        <tr>
                            <th colspan="5">
                                <label for="survei_interaksi">Interaksi dengan petugas layanan, apakah mereka ramah, membantu, dan sopan?</label>
                            </th>
                        </tr>

                        <tr>
                            <td>
                                <input type="radio" name="survei_interaksi" value = "Sangat Puas" id="rating1_sangat_puas" >
                                <label for="rating1_sangat_puas">Sangat Puas</label>
                            </td>
                            <td>
                                <input type="radio" name="survei_interaksi" value = "Puas" id="rating1_puas">
                                <label for="rating1_puas">Puas</label>
                            </td>
                            <td>
                                <input type="radio" name="survei_interaksi" value="Netral" id="rating1_netral">
                                <label for="rating1_netral">Netral</label>
                            </td>
                            <td>
                                <input type="radio" name="survei_interaksi" value = "Tidak Puas" id="rating1_tidak_puas">
                                <label for="rating1_tidak_puas">Tidak Puas</label>
                            </td>
                            <td>
                                <input type="radio" name="survei_interaksi" value = "Sangat Tidak Puas" id="rating1_sangat_tidak_puas">
                                <label for="rating1_sangat_tidak_puas">Sangat Tidak Puas</label>
                            </td>
                        </tr>

                        <!-- SURVEI CEPAT -->
                        <tr>
                            <th colspan="5">
                                <label for="survei_cepat">Apakah petugas memberikan pelayanan secara cepat?</label>
                            </th>
                        </tr>

                        <tr>
                            <td>
                                <input type="radio" name="survei_cepat" value = "Sangat Puas" id="rating2_sangat_puas">
                                <label for="rating2_sangat_puas">Sangat Puas</label>
                            </td>
                            <td>
                                <input type="radio" name="survei_cepat" value = "Puas" id="rating2_puas">
                                <label for="rating2_puas">Puas</label>
                            </td>
                            <td>
                                <input type="radio" name="survei_cepat" value="Netral" id="rating2_netral">
                                <label for="rating2_netral">Netral</label>
                            </td>
                            <td>
                                <input type="radio" name="survei_cepat" value = "Tidak Puas" id="rating2_tidak_puas">
                                <label for="rating2_tidak_puas">Tidak Puas</label>
                            </td>
                            <td>
                                <input type="radio" name="survei_cepat" value = "Sangat Tidak Puas" id="rating2_sangat_tidak_puas">
                                <label for="rating2_sangat_tidak_puas">Sangat Tidak Puas</label>
                            </td>
                        </tr>

                        <!-- SURVEI TEPAT -->
                        <tr>
                            <th colspan="5">
                                <label for="survei_tepat">Apakah petugas memberikan pelayanan secara tepat sejak awal?</label>
                            </th>
                        </tr>

                        <tr>
                            <td>
                                <input type="radio" name="survei_tepat" value = "Sangat Puas" id="rating3_sangat_puas">
                                <label for="rating3_sangat_puas">Sangat Puas</label>
                            </td>
                            <td>
                                <input type="radio" name="survei_tepat" value = "Puas" id="rating3_puas">
                                <label for="rating3_puas">Puas</label>
                            </td>
                            <td>
                                <input type="radio" name="survei_tepat" value="Netral" id="rating3_netral">
                                <label for="rating3_netral">Netral</label>
                            </td>
                            <td>
                                <input type="radio" name="survei_tepat" value = "Tidak Puas" id="rating3_tidak_puas">
                                <label for="rating3_tidak_puas">Tidak Puas</label>
                            </td>
                            <td>
                                <input type="radio" name="survei_tepat" value = "Sangat Tidak Puas" id="rating3_sangat_tidak_puas">
                                <label for="rating3_sangat_tidak_puas">Sangat Tidak Puas</label>
                            </td>
                        </tr>

                        <!-- SURVEI MASALAH -->
                        <tr>
                            <th colspan="5">
                                <label for="survei_masalah">Jika anda memiliki masalah, apakah petugas bersungguh-sugguh berusaha membantu
memcahkan masalah tersebut?</label>
                            </th>
                        </tr>

                        <tr>
                            <td>
                                <input type="radio" name="survei_masalah" value = "Sangat Puas" id="rating4_sangat_puas">
                                <label for="rating4_sangat_puas">Sangat Puas</label>
                            </td>
                            <td>
                                <input type="radio" name="survei_masalah" value = "Puas" id="rating4_puas">
                                <label for="rating4_puas">Puas</label>
                            </td>
                            <td>
                                <input type="radio" name="survei_masalah" value="Netral" id="rating4_netral">
                                <label for="rating4_netral">Netral</label>
                            </td>
                            <td>
                                <input type="radio" name="survei_masalah" value = "Tidak Puas" id="rating4_tidak_puas">
                                <label for="rating4_tidak_puas">Tidak Puas</label>
                            </td>
                            <td>
                                <input type="radio" name="survei_masalah" value = "Sangat Tidak Puas" id="rating4_sangat_tidak_puas">
                                <label for="rating4_sangat_tidak_puas">Sangat Tidak Puas</label>
                            </td>
                        </tr>

                        <!-- SURVEI KESALAHAN -->
                        <tr>
                            <th colspan="5">
                                <label for="survei_kesalahan">Apakah petugas selalu berusaha meminimalisir kesalahan pada pelayanan yang 
diberikan?</label>
                            </th>
                        </tr>

                        <tr>
                            <td>
                                <input type="radio" name="survei_kesalahan" value = "Sangat Puas" id="rating5_sangat_puas">
                                <label for="rating5_sangat_puas">Sangat Puas</label>
                            </td>
                            <td>
                                <input type="radio" name="survei_kesalahan" value = "Puas" id="rating5_puas">
                                <label for="rating5_puas">Puas</label>
                            </td>
                            <td>
                                <input type="radio" name="survei_kesalahan" value="Netral" id="rating5_netral">
                                <label for="rating5_netral">Netral</label>
                            </td>
                            <td>
                                <input type="radio" name="survei_kesalahan" value = "Tidak Puas" id="rating5_tidak_puas">
                                <label for="rating5_tidak_puas">Tidak Puas</label>
                            </td>
                            <td>
                                <input type="radio" name="survei_kesalahan" value = "Sangat Tidak Puas" id="rating5_sangat_tidak_puas">
                                <label for="rating5_sangat_tidak_puas">Sangat Tidak Puas</label>
                            </td>
                        </tr> 
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4">
                                <button name="kembali" value="kembali">Kembali</button> 
                            </td>
                            <td colspan="">
                                <button name="submit" value="submit">Submit</button> 
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </form>
      </div>
    </div>
    <!-- ================ QUERY TAMBAH SURVEI ============== -->
    <?php
        $id_bidang = $_SESSION['id_bidang'];
        if (isset($_POST['submit'])) {
            $tgl_survei = $_POST['tgl_survei'];
            $survei_interaksi = $_POST['survei_interaksi'];
            $survei_cepat = $_POST['survei_cepat'];
            $survei_tepat = $_POST['survei_tepat'];
            $survei_masalah = $_POST['survei_masalah'];
            $survei_kesalahan = $_POST['survei_kesalahan'];

            $id_profil = $_SESSION['id_profil'];

            $tambah = mysqli_query($conn, "INSERT survei SET id_bidang = '$id_bidang', tgl_survei = '$tgl_survei', survei_interaksi = '$survei_interaksi', survei_cepat = '$survei_cepat', survei_tepat = '$survei_tepat', survei_masalah = '$survei_masalah', survei_kesalahan = '$survei_kesalahan'");

            // Periksa apakah query berhasil dieksekusi
            if ($tambah) {
                echo "<script>
                        alert('Terimakasih telah memberikan survei');
                        window.location.href = 'survei_users.php';
                            </script>";
            } else {
                echo "<script>
                    alert('Data Gagal ditambah');
                    window.location.href = 'survei_users.php';
                        </script>";
            }
        }

        if(isset($_POST['kembali'])) {
            echo "<script>
            window.location.href = 'halamanUtama.php';
          </script>";
        }


        // ============= 
    ?>
    <!-- =========== Scripts =========  -->
    <script src="../assets/js/main.js"></script>

     <!-- ====== ionicons ======= -->
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <!-- <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script> -->
    
</body>
</html>