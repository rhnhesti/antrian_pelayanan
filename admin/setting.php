<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Website</title>
    <style type="text/css">
    input[type=text] {
        width: 100%;
        padding: 12px 20px;
        margin: 8px 0;
        display: inline-block;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
        background-color: white;
        color: black;
    }

    input[type=submit] {
        width: 100%;
        background-color: #ffc107;
        color: white;
        padding: 14px 20px;
        margin: 8px 0;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }

    input[type=submit]:hover {
        background-color: #03401d;
    }


    .form1 {
        border-radius: 5px;
        background-color: transparent;
        padding: 20px;
        color: white;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: "Inter", Arial;
    }

    .drop-container {
        position: relative;
        display: flex;
        gap: 10px;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        height: 200px;
        padding: 20px;
        border-radius: 10px;
        border: 2px dashed #555;
        color: #444;
        cursor: pointer;
        transition: background .2s ease-in-out, border .2s ease-in-out;
    }

    .drop-container:hover {
        background: #eee;
        border-color: #111;
    }

    .drop-container:hover .drop-title {
        color: #222;
    }

    .drop-title {
        color: #444=;
        font-size: 100px;
        font-weight: bold;
        text-align: center;
        transition: color .2s ease-in-out;
    }

    @media (min-width: 540px) {
        .sm\:w-half {
            width: 50%;
        }
    }

    .pil ul {
        list-style-type: none;
    }

    .pil li {
        display: inline-block;
    }

    .pil input[type="radio"][id^="myCheckbox"] {
        display: none;
    }

    .label {
        border: 1px solid #fff;
        padding: 10px;
        display: block;
        position: relative;
        margin: 10px;
        cursor: pointer;
    }

    .label:before {
        background-color: white;
        color: white;
        content: " ";
        display: block;
        border-radius: 50%;
        border: 1px solid grey;
        position: absolute;
        top: -5px;
        left: -5px;
        width: 25px;
        height: 25px;
        text-align: center;
        line-height: 28px;
        transition-duration: 0.4s;
        transform: scale(0);
    }

    .label img {
        height: 100px;
        width: 100px;
        transition-duration: 0.2s;
        transform-origin: 50% 50%;
    }

    :checked+.label {
        border-color: #ddd;
    }

    :checked+.label:before {
        content: "✓";
        background-color: grey;
        transform: scale(1);
    }

    :checked+.label img {
        transform: scale(0.9);
        /* box-shadow: 0 0 5px #333; */
        z-index: -1;
    }
    </style>
</head>
<body>
    <?php include 'layout_navbar_admin.php'; ?>
    <div class="main">
            <div class="topbar">
                <div class="toggle">
                    <ion-icon name="menu-outline"></ion-icon>
                </div>
            </div>

            <div class="main-content">
        <header>
            <div class="header-content">
                <label for="menu-toggle">
                    <span class="las la-bars"></span>
                </label>

                <div class="header-menu">
                    <?php 
                  include "../config/database.php";
                  $data = mysqli_query($conn, "SELECT * FROM profil WHERE id_profil='$id_profil'");
                  while ($tampil = mysqli_fetch_array($data) ){
                  ?>
                    <div class="user">
                        <div class="bg-img" style="background-image: url(../admin/file/<?php echo $tampil['logo2']?>)">
                        </div>

          

                        <?php } ?>
                    </div>
                </div>
            </div>
        </header>
    </div>
    <div class="main-content">
        <main>
            <div class="page-header">
                &ensp;
                <h1>&ensp;SETTING INSTANSI</h1>
            </div>
        </main>
        <?php
        if (isset($_POST['Submit'])) {
            // Ambil data dari formulir
            $nama_instansi = $_POST['nama_instansi'];
            $alamat = $_POST['alamat'];
    
            // Update 'nama_instansi' dan 'alamat' dalam tabel 'profil'
            $query = "UPDATE profil SET nama_instansi='$nama_instansi', alamat='$alamat' WHERE id_profil='$id_profil'";
            $sql = mysqli_query($conn, $query);

            //setelah berhasil update
            if ($sql or $sq1) {
              echo "<script>alert('Data Berhasil diedit')</script>";   
            } else {
              echo "<script>alert('Data Tidak Berhasil diedit')</script>"; 
            }
              }
        ?>

        <div class="form1">

            <?php 
              $data = mysqli_query($conn, "SELECT * FROM profil WHERE id_profil = '1'");
              while ($tampil = mysqli_fetch_array($data) ){
            ?>
            <form action="" method="POST" enctype="multipart/form-data">
                <label for="fname">Nama Instansi</label>
                <input type="text" id="fname" name="nama_instansi" value="<?php echo $tampil ['nama_instansi']; ?>">

                <label for="lname">Alamat</label>
                <input type="text" id="lname" name="alamat" value="<?php echo $tampil ['alamat']; ?>">


          
        
                <input type="submit" name="Submit" value="Submit">
            </form>
        </div>
        <?php  } ?>
    </div>


        
   
    </div>
    <!-- =========== Scripts =========  -->
    <script src="../assets/js/main.js"></script>
     <!-- ====== ionicons ======= -->
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <!-- <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script> -->
</body>
</html>


