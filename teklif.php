<?php include 'header.php'; ?>

<section class="hero" style="min-height: 30vh; background-image: linear-gradient(rgba(0,51,102,0.8), rgba(0,51,102,0.8)), url('https://images.pexels.com/photos/5864387/pexels-photo-5864387.jpeg?auto=compress&cs=tinysrgb&w=1600');">
    <div class="container" style="text-align: center;">
        <h1 style="font-size: 2.5rem; margin-bottom: 10px;">Detaylı Fiyat Teklifi</h1>
        <p style="font-size: 1.1rem; opacity: 0.9;">Yük bilgilerinizi girin, en uygun fiyatı hemen sunalım.</p>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        
        <div class="quote-container">
            <div class="form-header">
                <h2><i class="fa-solid fa-calculator"></i> Teklif Oluştur</h2>
                <p>Lütfen aşağıdaki alanları eksiksiz doldurunuz.</p>
            </div>

            <form action="teklif-sonuc.php" method="POST">
                
                <h3 class="form-section-title">1. Güzergah Bilgileri</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label>Nereden (Yükleme Adresi)</label>
                        <input type="text" name="nereden" placeholder="İl / İlçe" required>
                    </div>
                    <div class="form-group">
                        <label>Nereye (Teslim Adresi)</label>
                        <input type="text" name="nereye" placeholder="İl / İlçe" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Yükleme Tarihi</label>
                        <input type="date" name="tarih" required>
                    </div>
                    <div class="form-group">
                        <label>Araç Tercihi</label>
                        <select name="arac">
                            <option>Seçiniz...</option>
                            <option>Tır (Tenteli)</option>
                            <option>Tır (Frigo/Soğuk)</option>
                            <option>Kamyon (10 Teker)</option>
                            <option>Panelvan (Minivan)</option>
                            <option>Lowbed (Ağır Yük)</option>
                        </select>
                    </div>
                </div>

                <hr style="border:0; border-top:1px solid #eee; margin: 20px 0;">

                <h3 class="form-section-title">2. Yük Detayları</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label>Yük Cinsi</label>
                        <input type="text" name="yuk_cinsi" placeholder="Örn: Paletli Gıda, Makine, Mobilya" required>
                    </div>
                    <div class="form-group">
                        <label>Tahmini Ağırlık (Kg/Ton)</label>
                        <input type="text" name="agirlik" placeholder="Örn: 5 Ton">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Ölçüler (En x Boy x Yükseklik)</label>
                        <input type="text" name="olculer" placeholder="Örn: 100x120x200 cm">
                    </div>
                    <div class="form-group">
                        <label>Ek Hizmetler</label>
                        <select name="ek_hizmet">
                            <option value="yok">Ek Hizmet İstemiyorum</option>
                            <option value="sigorta">Tam Kapsamlı Sigorta İstiyorum</option>
                            <option value="hamaliye">Yükleme/Boşaltma Elemanı İstiyorum</option>
                            <option value="depolama">Depolama Hizmeti İstiyorum</option>
                        </select>
                    </div>
                </div>

                <hr style="border:0; border-top:1px solid #eee; margin: 20px 0;">

                <h3 class="form-section-title">3. İletişim Bilgileriniz</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label>Adınız Soyadınız / Firma Adı</label>
                        <input type="text" name="ad_soyad" required>
                    </div>
                    <div class="form-group">
                        <label>Telefon Numaranız</label>
                        <input type="tel" name="telefon" placeholder="05XX XXX XX XX" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>E-posta Adresiniz</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Varsa Ek Açıklama</label>
                    <textarea name="not" rows="3" placeholder="Yük hakkında belirtmek istediğiniz diğer detaylar..."></textarea>
                </div>

                <button type="submit" class="btn-quote">TEKLİFİ GÖNDER &rarr;</button>

            </form>
        </div>

    </div>
</section>

<?php include 'footer.php'; ?>