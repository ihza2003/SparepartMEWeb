<?php
session_start();
require '../database/koneksi.php';

if (isset($_POST['btnOut'])) {

    date_default_timezone_set('Asia/Jakarta');

    // =========================
    // AMBIL DATA FORM
    // =========================
    $idbarang  = isset($_POST['idbarang']) ? $_POST['idbarang'] : [];
    $jumlah    = isset($_POST['jumlah']) ? $_POST['jumlah'] : [];
    $penerima  = trim($_POST['penerima']);
    $keperluan = trim($_POST['keperluan']);
    $iduser    = 1;

    // =========================
    // VALIDASI INPUT AWAL
    // =========================
    if (
        empty($idbarang) ||
        empty($jumlah) ||
        empty($penerima) ||
        empty($keperluan) ||
        count($idbarang) != count($jumlah)
    ) {
        $_SESSION['error'] = 'Input tidak valid';
        header('Location: ../inputKeluarPublic.php');
        exit;
    }

    mysqli_begin_transaction($konek);

    try {
        // prepare query update stok
        $sqlUpdateStok = "UPDATE tb_stok 
                          SET stok = stok - ?
                          WHERE idbarang = ? AND stok >= ?";
        $stmtUpdate = mysqli_prepare($konek, $sqlUpdateStok);

        if (!$stmtUpdate) {
            throw new Exception('Gagal prepare update stok');
        }

        // prepare query insert keluar
        $sqlInsertKeluar = "INSERT INTO tb_keluar (idbarang, iduser, penerima, keperluan, jumlah)
                            VALUES (?, ?, ?, ?, ?)";
        $stmtInsert = mysqli_prepare($konek, $sqlInsertKeluar);

        if (!$stmtInsert) {
            throw new Exception('Gagal prepare insert tb_keluar');
        }

        // untuk cek barang lebih dari 1 dalam 1 submit
        $barangTerpilih = [];

        for ($i = 0; $i < count($idbarang); $i++) {
            $idbarangItem = (int) $idbarang[$i];
            $jumlahItem   = (float) $jumlah[$i];

            if ($idbarangItem <= 0 || $jumlahItem <= 0) {
                throw new Exception('Data barang / jumlah tidak valid');
            }

            if (in_array($idbarangItem, $barangTerpilih)) {
                throw new Exception('Ada barang yang dipilih lebih dari satu kali');
            }

            $barangTerpilih[] = $idbarangItem;

            // 1. update stok
            mysqli_stmt_bind_param($stmtUpdate, "did", $jumlahItem, $idbarangItem, $jumlahItem);
            mysqli_stmt_execute($stmtUpdate);

            if (mysqli_stmt_affected_rows($stmtUpdate) == 0) {
                throw new Exception('Stok tidak mencukupi untuk salah satu barang');
            }

            // 2. simpan ke tb_keluar
            mysqli_stmt_bind_param($stmtInsert, "iissd", $idbarangItem, $iduser, $penerima, $keperluan, $jumlahItem);
            mysqli_stmt_execute($stmtInsert);

            if (mysqli_stmt_affected_rows($stmtInsert) == 0) {
                throw new Exception('Gagal simpan data keluar');
            }
        }

        mysqli_commit($konek);

        $_SESSION['success'] = 'Barang keluar berhasil disimpan';
        header('Location: ../inputKeluarPublic.php');
        exit;

    } catch (Exception $e) {
        mysqli_rollback($konek);

        $_SESSION['error'] = $e->getMessage();
        header('Location: ../inputKeluarPublic.php');
        exit;
    }
}