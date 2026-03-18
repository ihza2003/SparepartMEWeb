<?php
session_start();
require 'database/koneksi.php';
$page_title = 'Input Sparepart Keluar';
include 'layouts/headerPage.php';
?>

<body>
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h5 class="mb-0">
                            <i class="fa fa-box"></i> Form Input Sparepart Keluar
                        </h5>
                    </div>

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
                            <div class="form-group">
                                <label for="penerima">Penerima</label>
                                <input type="text"
                                    name="penerima"
                                    id="penerima"
                                    class="form-control"
                                    placeholder="Masukkan nama penerima"
                                    required>
                            </div>

                            <div class="form-group">
                                <label for="keperluan">Keperluan</label>
                                <textarea name="keperluan"
                                    id="keperluan"
                                    class="form-control"
                                    rows="3"
                                    placeholder="Masukkan keperluan barang keluar"
                                    required></textarea>
                            </div>

                            <hr>

                            <label>Data Barang Keluar</label>
                            <div id="barang-wrapper">
                                <div class="row barang-item mb-3">
                                    <div class="col-md-7 mb-3">
                                        <select name="idbarang[]" class="form-control barang-keluar" required>
                                            <option value="">-- Pilih Barang --</option>
                                            <?php
                                            $stok = mysqli_query($konek, "SELECT idbarang, namabarang, stok FROM tb_stok ORDER BY namabarang ASC");
                                            while ($row = mysqli_fetch_assoc($stok)) {
                                            ?>
                                                <option value="<?= $row['idbarang']; ?>">
                                                    <?= htmlspecialchars($row['namabarang']); ?> (Stok: <?= (int)$row['stok']; ?>)
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <input type="number"
                                            name="jumlah[]"
                                            class="form-control"
                                            placeholder="EX : 0.1"
                                            min="0.01" step="0.01"
                                            required>
                                    </div>

                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-danger btn-block hapus-barang">
                                            Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <button type="button" id="tambah-barang" class="btn btn-success btn-sm">
                                    <i class="fa fa-plus"></i> Tambah Barang
                                </button>
                            </div>

                            <div class="text-right">
                                <button type="submit" name="btnOut" class="btn btn-primary">
                                    <i class="fa fa-save"></i> Simpan
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="card-footer text-center text-muted small">
                        Maintenance Site 2
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include "layouts/footerPage.php"; ?>

   <script>
    document.getElementById('tambah-barang').addEventListener('click', function() {
        let wrapper = document.getElementById('barang-wrapper');

        let newRow = document.createElement('div');
        newRow.className = 'row barang-item mb-3';

        newRow.innerHTML = `
            <div class="col-md-7 mb-3">
                <select name="idbarang[]" class="form-control barang-keluar" required>
                    <option value="">-- Pilih Barang --</option>
                    <?php
                    $stok2 = mysqli_query($konek, "SELECT idbarang, namabarang, stok FROM tb_stok ORDER BY namabarang ASC");
                    while ($row2 = mysqli_fetch_assoc($stok2)) {
                    ?>
                        <option value="<?= $row2['idbarang']; ?>">
                            <?= htmlspecialchars($row2['namabarang']); ?> (Stok: <?= (int)$row2['stok']; ?>)
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <input type="number" name="jumlah[]" class="form-control" placeholder="ex 01" min="0.01" step="0.01" required>
            </div>

            <div class="col-md-2">
                <button type="button" class="btn btn-danger btn-block hapus-barang">Hapus</button>
            </div>
        `;

        wrapper.appendChild(newRow);

        $(newRow).find('.barang-keluar').select2({
            width: '100%',
            placeholder: '-- Pilih Barang --'
        });
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('hapus-barang')) {
            let items = document.querySelectorAll('.barang-item');
            if (items.length > 1) {
                $(e.target.closest('.barang-item')).find('.barang-keluar').select2('destroy');
                e.target.closest('.barang-item').remove();
            }
        }
    });
</script>
</body>
</html>