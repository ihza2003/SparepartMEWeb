<?php
session_start();
require 'database/koneksi.php';
$page_title = 'Input Sparepart Keluar';
include 'layouts/headerPage.php';

/* OPTIONAL SECURITY TOKEN
if (!isset($_GET['key']) || $_GET['key'] !== 'MS2-2025') {
    die("Akses tidak diizinkan");
}
*/
?>

<body>
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <!-- Header -->
                    <div class="card-header bg-primary text-white text-center">
                        <h5 class="mb-0">
                            <i class="fa fa-box"></i> Form Input Sparepart Keluar
                        </h5>
                    </div>

                    <!-- Body -->
                    <div class="card-body">
                        <?php if (isset($_SESSION['success'])): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fa fa-check-circle"></i>
                                <?= $_SESSION['success']; ?>
                                <button type="button" class="close" data-dismiss="alert">
                                    <span>&times;</span>
                                </button>
                            </div>
                            <?php unset($_SESSION['success']); ?>
                        <?php endif; ?>

                        <?php if (isset($_SESSION['error'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fa fa-times-circle"></i>
                                <?= $_SESSION['error']; ?>
                                <button type="button" class="close" data-dismiss="alert">
                                    <span>&times;</span>
                                </button>
                            </div>
                            <?php unset($_SESSION['error']); ?>
                        <?php endif; ?>
                        <form action="proses/DataKeluarPublic.php" method="post">
                            <!-- Nama Barang -->
                            <div class="form-group">
                                <label for="idbarang">Nama Barang</label>
                                <select name="idbarang" id="idbarang" class="form-control barang-keluar" required>
                                    <option value="">-- Pilih Barang --</option>
                                    <?php
                                    $stok = mysqli_query($konek, "SELECT idbarang, namabarang FROM tb_stok");
                                    while ($row = mysqli_fetch_assoc($stok)) {
                                    ?>
                                        <option value="<?= $row['idbarang']; ?>">
                                            <?= htmlspecialchars($row['namabarang']); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <!-- Penerima -->
                            <div class="form-group">
                                <label for="penerima">Penerima</label>
                                <input type="text"
                                    name="penerima"
                                    id="penerima"
                                    class="form-control"
                                    placeholder="Masukkan nama penerima"
                                    required>
                            </div>

                            <!-- Keperluan -->
                            <div class="form-group">
                                <label for="keperluan">Keperluan</label>
                                <textarea name="keperluan"
                                    id="keperluan"
                                    class="form-control"
                                    rows="3"
                                    placeholder="Masukkan keperluan barang keluar"
                                    required></textarea>
                            </div>

                            <!-- Jumlah -->
                            <div class="form-group">
                                <label for="jumlah">Jumlah Keluar</label>
                                <input type="number"
                                    name="jumlah"
                                    id="jumlah"
                                    class="form-control"
                                    placeholder="Masukkan jumlah barang"
                                    min="1"
                                    required>
                            </div>

                            <!-- Button -->
                            <div class="text-right">
                                <button type="submit" name="btnOut" class="btn btn-primary">
                                    <i class="fa fa-save"></i> Simpan
                                </button>
                            </div>

                        </form>

                    </div>

                    <!-- Footer kecil -->
                    <div class="card-footer text-center text-muted small">
                        Maintenance Site 2
                    </div>

                </div>

            </div>
        </div>
    </div>

    <!-- Add Function Footer -->

    <?php include "layouts/footerPage.php"; ?>

</body>

</html>