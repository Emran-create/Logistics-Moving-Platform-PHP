<?php
// --- PHP İŞLEM KISMI ---
$sonuc_mesaji = ""; // Ekrana yazdıracağımız mesaj
$islem_turu = "";   // Hangi işlemin yapıldığını tutar (fiyat mı, takip mi?)

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. FİYAT HESAPLAMA İŞLEMİ
    if (isset($_POST['islem']) && $_POST['islem'] == 'fiyat_hesapla') {
        $nereden = htmlspecialchars($_POST['nereden']);
        $nereye = htmlspecialchars($_POST['nereye']);
        $arac = $_POST['arac'];
        
        // Basit bir fiyat algoritması (İsim uzunluklarına göre rastgele fiyat üretir :D)
        $tahmini_fiyat = (strlen($nereden) + strlen($nereye)) * 350; 
        
        if($arac == "Tır (25 Ton)") $tahmini_fiyat *= 2; // Tır ise fiyatı 2 ile çarp
        
        $islem_turu = "fiyat";
        $sonuc_mesaji = "<strong>$nereden</strong> - <strong>$nereye</strong> arası <strong>$arac</strong> için tahmini taşıma bedeli:<br><span style='font-size:2rem; color:#ff9900;'>₺" . number_format($tahmini_fiyat, 0, ',', '.') . " + KDV</span>";
    }

    // 2. KARGO TAKİP İŞLEMİ
    if (isset($_POST['islem']) && $_POST['islem'] == 'kargo_takip') {
        $takip_no = $_POST['takip_no'];
        $islem_turu = "takip";

        // Sanki veritabanımız varmış gibi basit kontrol
        if ($takip_no == "123456") {
            $sonuc_mesaji = "📦 <strong>Kargonuz Dağıtımda!</strong><br>Tahmini Teslim: Bugün 17:00";
        } elseif ($takip_no == "999999") {
            $sonuc_mesaji = "✅ <strong>Teslim Edildi.</strong><br>Teslim Alan: Ahmet Yılmaz";
        } else {
            $sonuc_mesaji = "❌ <strong>Kayıt Bulunamadı.</strong><br>Lütfen takip numaranızı kontrol edin.";
        }
    }
}
?>

<?php include 'header.php'; ?>

   </header>
    <div class="spacer"></div>

    <section class="section" style="background-color: #f4f7f6;">
        <div class="container">
            <div class="section-title">
                <h2>Bize Ulaşın</h2>
                <p>Sorularınız ve fiyat teklifleri için iletişime geçin.</p>
            </div>

            <div class="contact-wrapper">
                
                <div class="contact-info">
                    <div style="background: white; padding: 30px; border-radius: 10px; margin-bottom: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                        <h3 style="color: #003366; margin-bottom: 15px;">Merkez Ofis</h3>
                        <p style="margin-bottom: 10px;"><i class="fa-solid fa-location-dot" style="color:#ff9900; margin-right:10px;"></i> Çarşıbaşı Meslek Yüksekokulu, Trabzon</p>
                        <p style="margin-bottom: 10px;"><i class="fa-solid fa-phone" style="color:#ff9900; margin-right:10px;"></i> +90 462 123 45 67</p>
                        <p style="margin-bottom: 10px;"><i class="fa-solid fa-envelope" style="color:#ff9900; margin-right:10px;"></i> info@nakliyatas.com</p>
                    </div>

                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3008.6475654321!2d39.467!3d41.056!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDHCsDAzJzIxLjYiTiAzOcKwMjgnMDEuMiJF!5e0!3m2!1str!2str!4v1600000000000!5m2!1str!2str" 
                        width="100%" height="250" style="border:0; border-radius:10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);" allowfullscreen="" loading="lazy">
                    </iframe>
                </div>

                <div class="contact-form-container">
                    <h3>Mesaj Gönder</h3>
                    <form onsubmit="alert('Mesajınız başarıyla iletildi!'); return false;">
                        
                        <div class="form-group">
                            <label>Adınız Soyadınız</label>
                            <input type="text" placeholder="Örn: Emirhan Güvenir" required>
                        </div>
                        
                        <div class="form-group">
                            <label>E-posta Adresiniz</label>
                            <input type="email" placeholder="mail@ornek.com" required>
                        </div>

                        <div class="form-group">
                            <label>Konu</label>
                            <select style="width:100%; padding:12px; border:1px solid #ddd; border-radius:5px;">
                                <option>Fiyat Teklifi Almak İstiyorum</option>
                                <option>Kargomun Durumu</option>
                                <option>Diğer</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Mesajınız</label>
                            <textarea rows="5" placeholder="Mesajınızı buraya yazın..." required></textarea>
                        </div>
                        
                        <button type="submit" class="btn">GÖNDER <i class="fa-solid fa-paper-plane"></i></button>
                    </form>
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