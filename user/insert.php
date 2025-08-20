<?php
// insert.php

// pengecekan ajax request untuk mencegah direct access file, agar file tidak bisa diakses secara langsung dari browser
// jika ada ajax request
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && ($_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest')) {
  // panggil file "database.php" untuk koneksi ke database
  require_once "../config/database.php";

  // Ambil id_bidang dari parameter URL
  $id_pelayanan = $_POST['id_pelayanan'];
  $id_bidang = $_POST['id_bidang'];
  $id_user = $_POST['id_user'];

  // ambil tanggal sekarang
  $tanggal = gmdate("Y-m-d", time() + 60 * 60 * 7);

  // sql statement untuk menampilkan data "no_antrian" terakhir pada tabel "tbl_antrian" berdasarkan "tanggal"
  $query = mysqli_query($conn, "SELECT max(no_antrian) as nomor FROM antrian WHERE tanggal='$tanggal' and id_bidang = '$id_bidang'")
                                  or die('Ada kesalahan pada query tampil data : ' . mysqli_error($mysqli));
  // ambil jumlah baris data hasil query
  $rows = mysqli_num_rows($query);

  // cek hasil query
  // jika "no_antrian" sudah ada
  if ($rows <> 0) {
    // ambil data hasil query
    $data = mysqli_fetch_assoc($query);
    // "no_antrian" = "no_antrian" yang terakhir + 1
    $no_antrian = $data['nomor'] + 1;
  }
  // jika "no_antrian" belum ada
  else {
    // "no_antrian" = 1
    $no_antrian = 1;
  }

  // sql statement untuk insert data ke tabel "tbl_antrian"
  $insert = mysqli_query($conn, "INSERT INTO antrian (id_user,tanggal, no_antrian, id_bidang, id_pelayanan) 
                               VALUES ('$id_user', '$tanggal', '$no_antrian', '$id_bidang', '$id_pelayanan')")
                              or die('Ada kesalahan pada query insert : ' . mysqli_error($conn));

  // cek query
  // jika proses insert berhasil
  if ($insert) {
    // kirim nomor antrian baru sebagai respons
    echo $no_antrian;
  }
}
?>
