<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Website</title>
</head>
<body>
    <?php include 'layout_navbar_admin.php'; ?>
            <!-- ========================= Main ==================== -->
            <div class="main">
            <div class="topbar">
                <div class="toggle">
                    <ion-icon name="menu-outline"></ion-icon>
            </div>
        </div>
   <!-- ======================= Tabel ================== -->
   <div class="tableUsers">
        <table class="content-tableUsers">
        <thead>
          <tr>
            <th>No</th>
            <th>Bidang</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody align="center">
            <?php
            $no = 1;
            $data_bidang = mysqli_query($conn, "SELECT * FROM bidang WHERE nama_bidang != 'superadmin';");
            while ($tampil = mysqli_fetch_assoc($data_bidang)) {
            ?>
            <tr>
                <td class="nomor"><?php echo $no++ ?> </td>
                <td><?php echo $tampil['nama_bidang']; ?></td>
                <td class="buttonDashboard_admin">
                    <a
                        href="detail_dashboard.php?id_bidang=<?php echo $tampil['id_bidang']; ?>"><button type="button">Detail</button></a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
        </table>
    </div>

     <!-- =========== Scripts =========  -->
     <script src="../assets/js/main.js"></script>
     <!-- ====== ionicons ======= -->
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <!-- <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script> -->
</body>
</html>
