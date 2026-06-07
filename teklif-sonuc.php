<?php include 'header.php'; ?>

<section class="section" style="padding-top: 150px; text-align: center; min-height: 80vh;">
    <div class="container">
        
        <div style="background: white; padding: 40px; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); max-width: 800px; margin: 0 auto; border-top: 5px solid #28a745;">
            
            <i class="fa-solid fa-circle-check" style="font-size: 4rem; color: #28a745; margin-bottom: 20px;"></i>
            
            <h1 style="color: #003366; margin-bottom: 10px;">Teklif Talebiniz Alındı!</h1>
            <p style="font-size: 1.1rem; color: #555;">Sayın <strong><?php echo htmlspecialchars($_POST['ad_soyad']); ?></strong>, bilgileriniz operasyon ekibimize ulaştı.</p>
            <p style="margin-bottom: 30px;">En geç <strong>30 dakika</strong> içinde telefonla aranarak fiyat bilgisi verilecektir.</p>

            <div style="background: #f9f9f9; padding: 20px; border-radius: 5px; text-align: left;">
                <h3 style="border-bottom: 1px solid #ddd; padding-bottom: 10px; margin-bottom: 15px;">Talep Özetiniz:</h3>
                
                <p><strong><i class="fa-solid fa-route"></i> Güzergah:</strong> <?php echo htmlspecialchars($_POST['nereden']); ?> -> <?php echo htmlspecialchars($_POST['nereye']); ?></p>
                <p><strong><i class="fa-solid fa-truck"></i> Araç:</strong> <?php echo htmlspecialchars($_POST['arac']); ?></p>
                <p><strong><i class="fa-solid fa-box"></i> Yük:</strong> <?php echo htmlspecialchars($_POST['yuk_cinsi']); ?> (<?php echo htmlspecialchars($_POST['agirlik']); ?>)</p>
                <p><strong><i class="fa-solid fa-calendar"></i> Tarih:</strong> <?php echo htmlspecialchars($_POST['tarih']); ?></p>
            </div>

            <a href="index.php" class="btn" style="margin-top: 30px; display: inline-block;">Anasayfaya Dön</a>
        </div>

    </div>
</section>

<?php include 'footer.php'; ?>