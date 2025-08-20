<?php
// Pastikan kode ini berada di bagian atas file atau file yang di-include sebelumnya
require '../vendor/autoload.php';
include "../config/database.php"; 

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

if (isset($_GET['id_bidang'])) {
    // Ambil data antrian dari database
    $id_bidang = $_GET['id_bidang'];
    $data_antrian = mysqli_query($conn, "SELECT antrian.no_antrian, antrian.tanggal, user.nama, user.jenis_kelamin, user.tempat_lahir, user.tanggal_lahir, user.nik, user.alamat, pelayanan.nama_pelayanan FROM antrian INNER JOIN user ON antrian.id_user = user.id_user INNER JOIN pelayanan ON antrian.id_pelayanan = pelayanan.id_pelayanan WHERE antrian.id_bidang = '$id_bidang'");

    // Buat objek Spreadsheet
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Tulis header
    $sheet->setCellValue('A1', 'No');
    $sheet->setCellValue('B1', 'Nomor Antrian');
    $sheet->setCellValue('C1', 'Tanggal');
    $sheet->setCellValue('D1', 'Nama');
    $sheet->setCellValue('E1', 'Jenis Kelamin');
    $sheet->setCellValue('F1', 'Tempat Lahir');
    $sheet->setCellValue('G1', 'Tanggal Lahir');
    $sheet->setCellValue('H1', 'NIK');
    $sheet->setCellValue('I1', 'Alamat');
    $sheet->setCellValue('J1', 'Keperluan');

    // Menyisipkan data antrian ke dalam spreadsheet
    $row = 2; // Mulai dari baris kedua (setelah header)
    while ($data = mysqli_fetch_assoc($data_antrian)) {
        $sheet->setCellValue('A' . $row, $row - 1);
        $sheet->setCellValue('B' . $row, $data['no_antrian']);
        $sheet->setCellValue('C' . $row, $data['tanggal']);
        $sheet->setCellValue('D' . $row, $data['nama']);
        $sheet->setCellValue('E' . $row, $data['jenis_kelamin']);
        $sheet->setCellValue('F' . $row, $data['tempat_lahir']);
        $sheet->setCellValue('G' . $row, $data['tanggal_lahir']);
        $sheet->setCellValue('H' . $row, $data['nik']);
        $sheet->setCellValue('I' . $row, $data['alamat']);
        $sheet->setCellValue('J' . $row, $data['nama_pelayanan']);
        $row++;
    }

    // Mengatur header HTTP untuk mengirim file Excel ke browser
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="data_user.xlsx"');
    header('Cache-Control: max-age=0');

    // Menulis file Excel ke output
    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');

    exit(); // Berhenti setelah mengirim file Excel
}
?>
