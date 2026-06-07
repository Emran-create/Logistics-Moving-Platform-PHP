<?php
// --- PHP İŞLEM MOTORU ---
$sonuc_mesaji = "";
$islem_turu = ""; // Fiyat mı takip mi anlaşılsın diye

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. FİYAT HESAPLAMA
    if (isset($_POST['islem']) && $_POST['islem'] == 'fiyat_hesapla') {
        $nereden = htmlspecialchars($_POST['nereden']);
        $nereye = htmlspecialchars($_POST['nereye']);
        $arac = $_POST['arac'];
        
        // Basit bir fiyat algoritması (Harf sayısına göre rastgele fiyat üretir)
        // Gerçek projede burada veritabanı veya API olur.
        $mesafe_katsayisi = (strlen($nereden) + strlen($nereye)) * 10; // Rastgele mesafe
        $taban_fiyat = 5000;
        
        if($arac == "Tır (25 Ton)") $carpan = 2.5;
        elseif($arac == "Kamyon (15 Ton)") $carpan = 1.8;
        else $carpan = 1.2; // Panelvan

        $tutar = ($taban_fiyat + ($mesafe_katsayisi * 50)) * $carpan;
        
        // Sonucu hazırla
        $islem_turu = "fiyat";
        $sonuc_mesaji = "
        <div class='result-box success'>
            <h3><i class='fa-solid fa-check-circle'></i> Fiyat Hesaplandı</h3>
            <p><strong>$nereden</strong> <i class='fa-solid fa-arrow-right'></i> <strong>$nereye</strong></p>
            <p>Araç: $arac</p>
            <div class='price-tag'>₺" . number_format($tutar, 0, ',', '.') . " <small>+ KDV</small></div>
            <p style='font-size:0.9rem; margin-top:10px;'>Bu tahmini bir fiyattır. Kesin teklif için iletişime geçin.</p>
        </div>";
    }

    // 2. KARGO TAKİP
    if (isset($_POST['islem']) && $_POST['islem'] == 'kargo_takip') {
        $takip_no = $_POST['takip_no'];
        $islem_turu = "takip";

        if ($takip_no == "123456") {
            $sonuc_mesaji = "
            <div class='result-box info'>
                <h3><i class='fa-solid fa-truck-fast'></i> Kargonuz Dağıtımda</h3>
                <p><strong>Çıkış:</strong> İstanbul Şube</p>
                <p><strong>Varış:</strong> Ankara Merkez</p>
                <p><strong>Tahmini Teslim:</strong> Bugün 17:00</p>
                <div class='progress-bar'><div style='width: 80%;'></div></div>
            </div>";
        } elseif ($takip_no == "999999") {
            $sonuc_mesaji = "
            <div class='result-box success'>
                <h3><i class='fa-solid fa-box-open'></i> Teslim Edildi</h3>
                <p>Kargonuz başarıyla teslim edilmiştir.</p>
                <p><strong>Teslim Alan:</strong> Ahmet Yılmaz</p>
            </div>";
        } else {
            $sonuc_mesaji = "
            <div class='result-box error'>
                <h3><i class='fa-solid fa-triangle-exclamation'></i> Bulunamadı</h3>
                <p>Girdiğiniz <strong>$takip_no</strong> numaralı kayıt sistemde yok.</p>
                <p>Lütfen numarayı kontrol edip tekrar deneyin.</p>
            </div>";
        }
    }
}
?>

<?php include 'header.php'; ?>

    <section class="hero">
        <div class="hero-inner">
            <div class="hero-text">
                <h1>Lojistiğin Dijital <br>ve Güvenli Hali</h1>
                <p>Türkiye'nin 81 iline teknoloji destekli, sigortalı ve zamanında teslimat garantili taşımacılık hizmeti.</p>
                <div style="margin-top:20px;">
                    <i class="fa-solid fa-check-circle" style="color:#ff9900; margin-right:10px;"></i> 10.000+ Başarılı Sefer
                    <br>
                    <i class="fa-solid fa-check-circle" style="color:#ff9900; margin-right:10px;"></i> %100 Müşteri Memnuniyeti
                </div>
            </div>
            
            <div class="hero-panel">
                <div class="panel-tabs">
                    <div id="tab-1" class="panel-tab active" onclick="switchTab('price')">Hemen Fiyat Al</div>
                    <div id="tab-2" class="panel-tab" onclick="switchTab('tracking')">Kargo Takip</div>
                </div>

                <div id="content-price" class="panel-content">
                    <form onsubmit="alert('Fiyat hesaplanıyor... (Demo)'); return false;">
                        <input type="text" class="panel-input" placeholder="Nereden (İl/İlçe)" required>
                        <input type="text" class="panel-input" placeholder="Nereye (İl/İlçe)" required>
                        <select class="panel-input">
                            <option>Araç Tipi Seçin</option>
                            <option>Tır (25 Ton)</option>
                            <option>Kamyon (15 Ton)</option>
                            <option>Panelvan</option>
                        </select>
                        <button type="submit" class="panel-btn">FİYATI GÖR &rarr;</button>
                    </form>
                </div>

                <div id="content-tracking" class="panel-content" style="display: none;">
                    <form onsubmit="alert('Kargo durumu sorgulanıyor... (Demo)'); return false;">
                        <p style="margin-bottom:15px; color:#666; font-size:0.95rem;">
                            Lütfen size verilen <strong>12 haneli</strong> takip numarasını giriniz.
                        </p>
                        <input type="text" class="panel-input" placeholder="Takip No (Örn: 99887766)" required>
                        <button type="submit" class="panel-btn" style="background:#ff9900;">SORGULA <i class="fa-solid fa-magnifying-glass"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <div class="partners">
        <div class="container">
            <i class="fa-brands fa-amazon"></i>
            <i class="fa-brands fa-dhl"></i>
            <i class="fa-brands fa-fedex"></i>
            <i class="fa-brands fa-ups"></i>
            <i class="fa-brands fa-google"></i>
        </div>
    </div>

    <section class="section">
        <div class="container">
            <div class="section-title">
                <h2>Nasıl Çalışır?</h2>
                <span></span>
            </div>
            <div class="steps-grid">
                <div class="step-item">
                    <div class="step-icon"><i class="fa-solid fa-desktop"></i></div>
                    <h3>1. Talep Oluştur</h3>
                    <p>Web sitemizden veya mobilden yük bilgilerini gir.</p>
                </div>
                <div class="step-item">
                    <div class="step-icon"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                    <h3>2. Fiyatı Gör</h3>
                    <p>Saniyeler içinde en uygun fiyat teklifini al.</p>
                </div>
                <div class="step-item">
                    <div class="step-icon"><i class="fa-solid fa-truck-moving"></i></div>
                    <h3>3. Araç Yola Çıksın</h3>
                    <p>Onayladığın an aracın kapına gelsin.</p>
                </div>
                <div class="step-item">
                    <div class="step-icon"><i class="fa-solid fa-box-open"></i></div>
                    <h3>4. Teslimat</h3>
                    <p>Yükün güvenle yerine ulaşsın, bildirim gelsin.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section bg-light">
        <div class="container">
            <div class="section-title">
                <h2>Müşterilerimiz Ne Diyor?</h2>
                <span></span>
            </div>
            <div class="grid-3">
                <div class="testimonial-card">
                    <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                    <p>"Acil sevkiyatımız için pazar günü bile araç bulduk. Dijital takip sistemi harika."</p>
                    <span class="client-name">Ahmet Yılmaz - Üretim Müdürü</span>
                </div>
                <div class="testimonial-card">
                    <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                    <p>"Fiyatlar şeffaf, sonradan ek ücret çıkmıyor. Nakliyat A.Ş. ile çalışmak keyifli."</p>
                    <span class="client-name">Ayşe Demir - İthalat Uzmanı</span>
                </div>
                <div class="testimonial-card">
                    <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star-half-stroke"></i></div>
                    <p>"İstanbul-Trabzon arası ev eşyamı taşıdılar. Eşyalarda çizik bile yoktu."</p>
                    <span class="client-name">Mehmet Öztürk - Bireysel Müşteri</span>
                </div>
            </div>
        </div>
    </section>
<?php include 'footer.php'; ?>
    <script>
        function switchTab(tabName) {
            document.getElementById('content-price').style.display = 'none';
            document.getElementById('content-tracking').style.display = 'none';
            document.getElementById('tab-1').classList.remove('active');
            document.getElementById('tab-2').classList.remove('active');

            if (tabName === 'price') {
                document.getElementById('content-price').style.display = 'block';
                document.getElementById('tab-1').classList.add('active');
            } else {
                document.getElementById('content-tracking').style.display = 'block';
                document.getElementById('tab-2').classList.add('active');
            }
        }
        
        // Sayfa yenilenince eğer takip işlemi yapıldıysa takip sekmesini açık tut
        <?php if($islem_turu == 'takip') echo "switchTab('tracking');"; ?>
    </script>
    <style>
        /* Basit animasyon */
        @keyframes fadeIn { from { opacity:0; transform:translateY(-10px); } to { opacity:1; transform:translateY(0); } }
    </style>
</body>
</html>