// Menggambar QR pada setiap stiker dan mengatur kontrol cetak
function gambarQr() {
    document.querySelectorAll('.qr').forEach(function (el) {
        el.innerHTML = '';
        new QRCode(el, {
            text: el.dataset.teks,
            width: parseInt(el.dataset.ukuran, 10),
            height: parseInt(el.dataset.ukuran, 10),
            correctLevel: QRCode.CorrectLevel.M
        });
    });
}

document.addEventListener('DOMContentLoaded', function () {
    gambarQr();

    // Tombol - / + pada jumlah cetak
    var jumlah = document.getElementById('jumlah');
    document.querySelectorAll('[data-langkah]').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            var nilai = parseInt(jumlah.value, 10) + parseInt(tombol.dataset.langkah, 10);
            jumlah.value = Math.min(50, Math.max(1, nilai));
        });
    });

    // Ganti format label -> ukuran pratinjau ikut berubah
    var format = document.getElementById('format');
    var pratinjau = document.querySelector('.pratinjau .stiker');
    if (format && pratinjau) {
        format.addEventListener('change', function () {
            var ukuran = format.value.split('x');
            pratinjau.style.width = ukuran[0] + 'mm';
            pratinjau.style.height = ukuran[1] + 'mm';
        });
    }

    // Cetak otomatis setelah konfirmasi cetak (hasil cetakStiker berhasil)
    if (document.body.dataset.cetak === '1') {
        window.print();
    }
});
