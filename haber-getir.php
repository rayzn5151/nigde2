<?php
// Hata raporlamayı açalım (Hata varsa görmek için)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// CollectAPI Anahtarın
$apiKey = "3S35SN7Da0O2DcCNFyAE4L:0UJ3lHfwHlksfxwTYU25m2"; 

// Türkiye geneli haberler için URL (country=tr)
$url = "https://api.collectapi.com/news/getNews?country=tr&tag=general"; 

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "authorization: apikey $apiKey",
    "content-type: application/json"
]);

$response = curl_exec($ch);
curl_close($ch);

$haberler = json_decode($response, true);

if(isset($haberler['success']) && $haberler['success'] == true): 
    foreach($haberler['result'] as $haber): ?>
        <div class="haber-kart" style="width: 300px; border: 1px solid #ddd; border-radius: 12px; overflow: hidden; background: #fff; box-shadow: 0 4px 8px rgba(0,0,0,0.1); display: inline-block; margin: 10px; vertical-align: top; text-align: left; transition: transform 0.2s;">
            <img src="<?php echo $haber['image']; ?>" alt="haber" style="width: 100%; height: 160px; object-fit: cover;">
            <div style="padding: 15px;">
                <h4 style="font-size: 16px; margin: 0 0 10px 0; color: #333; line-height: 1.4;"><?php echo $haber['name']; ?></h4>
                <p style="font-size: 13px; color: #666; height: 55px; overflow: hidden;"><?php echo $haber['description']; ?></p>
                <a href="<?php echo $haber['url']; ?>" target="_blank" style="display: inline-block; margin-top: 10px; color: #c62828; font-weight: bold; text-decoration: none;">Haberi Oku →</a>
            </div>
        </div>
    <?php endforeach; 
else: ?>
    <div style="padding: 20px; color: #721c24; background-color: #f8d7da; border-radius: 8px;">
        Haberler şu an yüklenemedi. Lütfen API anahtarını veya internet bağlantını kontrol et.
    </div>
<?php endif; ?>