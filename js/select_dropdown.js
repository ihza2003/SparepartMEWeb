$(document).ready(function () {
    $('.barang-keluar').select2({
        placeholder: "-- Pilih Barang --",
        allowClear: true,
        width: '100%'
    });
});

// Menangkap event Bootstrap saat SEBUAH MODAL selesai ditampilkan
// (bukan saat halaman load, tapi saat modal benar-benar muncul)
$(document).on('shown.bs.modal', function (e) {

    // e.target = elemen modal yang BARU SAJA dibuka
    // Dibungkus dengan $() agar bisa dipakai sebagai objek jQuery
    let modal = $(e.target);

    // Mencari elemen <select> yang punya class "select-barang"
    // KHUSUS di dalam modal yang sedang aktif
    modal.find('.select-barang').select2({

        // Placeholder yang ditampilkan saat belum ada pilihan
        placeholder: "-- Pilih Barang --",

        // Mengizinkan user menghapus pilihan (tombol X)
        allowClear: true,

        // Mengatur lebar Select2 agar mengikuti lebar modal
        width: '100%',

        // WAJIB untuk Select2 di dalam Bootstrap modal
        // Agar dropdown Select2 dirender di dalam modal,
        // bukan di body (mencegah dropdown ketutup modal)
        dropdownParent: modal
    });
});

// Menangkap event saat modal AKAN ditutup
$(document).on('hide.bs.modal', function () {

    // Menghilangkan fokus dari elemen yang sedang aktif (biasanya Select2)
    // Berguna untuk:
    // - Mencegah bug fokus
    // - Menghindari scroll terkunci
    // - Menutup keyboard di mobile
    document.activeElement.blur();
});


