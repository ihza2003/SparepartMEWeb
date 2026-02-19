<?php
session_start();
require '../database/koneksi.php';
if (isset($_POST['btnOut'])) {

    date_default_timezone_set('Asia/Jakarta');

    // =========================
    // AMBIL DATA FORM
    // =========================
    $idbarang = (int) $_POST['idbarang'];
    $penerima = trim($_POST['penerima']);
    $jumlah   = (int) $_POST['jumlah'];
    $keperluan = trim($_POST['keperluan']);
    $iduser   = $_SESSION['admin_id'];

    // =========================
    // VALIDASI INPUT
    // =========================
    if (
        empty($idbarang) ||
        empty($jumlah) ||
        empty($penerima) ||
        empty($keperluan) ||
        $jumlah <= 0
    ) {
        $_SESSION['error'] = 'Input tidak valid';
        header('Location: ../inputKeluarPublic.php');
        exit;
    }

    // =========================
    // TRANSACTION START
    // =========================
    mysqli_begin_transaction($konek);

    try {

        /* =========================
           1. KURANGI STOK (AMAN)
           ========================= */
        $sqlUpdateStok = "UPDATE tb_stok 
            SET stok = stok - ?
            WHERE idbarang = ?
            AND stok >= ?";

        $stmtUpdate = mysqli_prepare($konek, $sqlUpdateStok);
        mysqli_stmt_bind_param($stmtUpdate, "iii", $jumlah, $idbarang, $jumlah);
        mysqli_stmt_execute($stmtUpdate);

        // Jika stok tidak cukup / barang tidak ada
        if (mysqli_stmt_affected_rows($stmtUpdate) == 0) {
            throw new Exception('Stok tidak mencukupi');
        }

        /* =========================
           2. SIMPAN KE tb_keluar
           ========================= */
        $sqlInsertKeluar = "INSERT INTO tb_keluar (idbarang, iduser, penerima, keperluan, jumlah)
            VALUES (?, ?, ?, ?, ?)";

        $stmtInsert = mysqli_prepare($konek, $sqlInsertKeluar);
        mysqli_stmt_bind_param($stmtInsert, "iissi", $idbarang, $iduser, $penerima, $keperluan, $jumlah);
        mysqli_stmt_execute($stmtInsert);

        if (mysqli_stmt_affected_rows($stmtInsert) == 0) {
            throw new Exception('Gagal simpan data keluar');
        }

        // =========================
        // COMMIT (SUKSES)
        // =========================
        mysqli_commit($konek);

        $_SESSION['success'] = 'Barang Keluar berhasil disimpan';
        header('Location: ../inputKeluarPublic.php');
        exit;
    } catch (Exception $e) {

        // =========================
        // ROLLBACK (GAGAL)
        // =========================
        mysqli_rollback($konek);

        $_SESSION['error'] = $e->getMessage();
        header('Location: ../inputKeluarPublic.php');
        exit;
    }
}
