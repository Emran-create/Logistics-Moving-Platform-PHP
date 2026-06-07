function toggleMenu() {
    var menu = document.getElementById("menuList");
    // Menüye 'active' sınıfını ekler veya çıkarır
    if (menu.classList.contains("active")) {
        menu.classList.remove("active");
    } else {
        menu.classList.add("active");
    }
}
// SEKME DEĞİŞTİRME FONKSİYONU
function switchTab(tabName) {
    // Önce tüm içerikleri gizle
    document.getElementById('content-price').style.display = 'none';
    document.getElementById('content-tracking').style.display = 'none';

    // Tüm sekmelerden 'active' sınıfını kaldır (rengini normale döndür)
    document.getElementById('tab-1').classList.remove('active');
    document.getElementById('tab-2').classList.remove('active');

    // Tıklanan sekmeye göre işlem yap
    if (tabName === 'price') {
        document.getElementById('content-price').style.display = 'block';
        document.getElementById('tab-1').classList.add('active');
    } else {
        document.getElementById('content-tracking').style.display = 'block';
        document.getElementById('tab-2').classList.add('active');
    }
}