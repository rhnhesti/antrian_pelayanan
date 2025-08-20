<?php
// Pastikan kode ini berada di bagian atas file atau file yang di-include sebelumnya
require '../vendor/autoload.php'; // Path ke autoload.php
include "../config/database.php"; 

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

if (isset($_GET['id_bidang'])) {
    // Ambil data survei dari database
    $id_bidang = $_GET['id_bidang'];
    $data_rating = mysqli_query($conn, "SELECT * FROM survei WHERE id_bidang = '$id_bidang'");
    
    // Buat objek Spreadsheet
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Tulis header
    $sheet->setCellValue('A1', 'No');
    $sheet->setCellValue('B1', 'Tanggal');
    $sheet->setCellValue('C1', 'Survei Interaksi');
    $sheet->setCellValue('D1', 'Survei Cepat');
    $sheet->setCellValue('E1', 'Survei Tepat');
    $sheet->setCellValue('F1', 'Survei Masalah');
    $sheet->setCellValue('G1', 'Survei Kesalahan');

    // Menyisipkan data survei ke dalam spreadsheet
    $row = 2; // Mulai dari baris kedua (setelah header)
    while ($data = mysqli_fetch_assoc($data_rating)) {
        $sheet->setCellValue('A' . $row, $row - 1);
        $sheet->setCellValue('B' . $row, $data['tgl_survei']);
        $sheet->setCellValue('C' . $row, $data['survei_interaksi']);
        $sheet->setCellValue('D' . $row, $data['survei_cepat']);
        $sheet->setCellValue('E' . $row, $data['survei_tepat']);
        $sheet->setCellValue('F' . $row, $data['survei_masalah']);
        $sheet->setCellValue('G' . $row, $data['survei_kesalahan']);
        $row++;
    }

    // Mengatur header HTTP untuk mengirim file Excel ke browser
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="survei.xlsx"');
    header('Cache-Control: max-age=0');

    // Menulis file Excel ke output
    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');

    exit(); // Berhenti setelah mengirim file Excel
}
?>
