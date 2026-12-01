document.addEventListener('DOMContentLoaded', function () {
    // Tombol informasi di halaman Beranda
    const tombolInfo = document.getElementById('tombolInfo');

    if (tombolInfo) {
        tombolInfo.addEventListener('click', function () {
            alert('Selamat datang di Program Studi Sistem Informasi!');
        });
    }

    // Efek klik untuk semua kartu informasi
    document.querySelectorAll('.info-card').forEach(function (card) {
        card.addEventListener('click', function () {
            card.classList.toggle('active');
        });
    });

    // Efek klik untuk tombol yang memiliki class btn
    document.querySelectorAll('.btn').forEach(function (button) {
        button.addEventListener('click', function () {
            button.classList.toggle('active');
        });
    });
});
