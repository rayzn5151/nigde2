<?php
// CollectAPI Anahtarın (Buraya kendi key'ini yapıştır)
$apiKey = "apikey 3S35SN7Da0O2DcCNFyAE4L:0UJ3lHfwHlksfxwTYU25m2"; 
$city = "nigde"; // Şehir parametresi

$url = "https://api.collectapi.com/news/getNews?country=tr&tag=general"; 
// Not: CollectAPI'de doğrudan "şehir" filtresi haberlerde her zaman olmayabilir. 
// Eğer genel haber çekiyorsan yukarıdaki URL kalsın.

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
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Niğde Rehberi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="video-arkaplan">
        <video autoplay muted loop playsinline id="bgVideo">
            <source src="images/nigde.mp4" type="video/mp4"> </video>
        <div class="video-overlay"></div> 
    </div>
<div id="giris-ekrani">
    <h1>Niğde Rehberi</h1>
    
   

    
    <div class="gezi-liste">
        <div class="flip-kart-wrapper" onclick="panelAc('otobus-panel')">
            <div class="flip-kart-ic">
                <div class="flip-on ana-durak">
                    <div class="flip-emoji">🚌</div>
                    <h3>Otobüs Saatleri</h3>
                    <div class="flip-hint">Hatları Gör</div>
                </div>
                <div class="flip-arka ana-durak-arka">
                    <h3>Ulaşım</h3>
                    <p>Güncel sefer ve durak bilgileri.</p>
                    <div class="flip-hint">Aç</div>
                </div>
            </div>
        </div>

        <div class="flip-kart-wrapper" onclick="panelAc('eczane-panel'); eczaneleriGetir();">
            <div class="flip-kart-ic">
                <div class="flip-on ana-eczane">
                    <div class="flip-emoji">💊</div>
                    <h3>Nöbetçi Eczane</h3>
                    <div class="flip-hint">Listeyi Gör</div>
                </div>
                <div class="flip-arka ana-eczane-arka">
                    <h3>Sağlık</h3>
                    <p>Bugün açık olan eczaneler.</p>
                    <div class="flip-hint">Aç</div>
                </div>
            </div>
        </div>

        <div class="flip-kart-wrapper" onclick="panelAc('haber-panel'); haberleriCek();">
            <div class="flip-kart-ic">
                <div class="flip-on ana-haber">
                    <div class="flip-emoji">📰</div>
                    <h3>Güncel Haberler</h3>
                    <div class="flip-hint">Oku</div>
                </div>
                <div class="flip-arka ana-haber-arka">
                    <h3>Gündem</h3>
                    <p>Niğde'den son gelişmeler.</p>
                    <div class="flip-hint">Aç</div>
                </div>
            </div>
        </div>

        <div class="flip-kart-wrapper" onclick="panelAc('yemek-panel')">
            <div class="flip-kart-ic">
                <div class="flip-on ana-yemek">
                    <div class="flip-emoji">🍽️</div>
                    <h3>Ne Yenir?</h3>
                    <div class="flip-hint">Lezzetler</div>
                </div>
                <div class="flip-arka ana-yemek-arka">
                    <h3>Yemek</h3>
                    <p>Meşhur yöresel tatlar.</p>
                    <div class="flip-hint">Aç</div>
                </div>
            </div>
        </div>

        <div class="flip-kart-wrapper" onclick="panelAc('gezi-panel')">
            <div class="flip-kart-ic">
                <div class="flip-on ana-gezi">
                    <div class="flip-emoji">📍</div>
                    <h3>Gezilecek Yerler</h3>
                    <div class="flip-hint">Keşfet</div>
                </div>
                <div class="flip-arka ana-gezi-arka">
                    <h3>Gezi</h3>
                    <p>Tarihi ve turistik rotalar.</p>
                    <div class="flip-hint">Aç</div>
                </div>
            </div>
        </div>
    </div>
</div>
 

</div>
</div>
<div style="text-align: center; margin-bottom: 15px;">
      
</div>
<div id="haber-panel" class="panel" style="display:none; margin-top:20px;">
    <div style="text-align: center; margin-bottom: 30px;">
        <h2>Güncel Haberler</h2>
      
    </div>
    <div id="haber-liste" style="text-align: center;"></div>
  <center><button class="btn-geri" onclick="anaMenuyeDon()">← Geri Dön</button></center>

</button>
</div>

    <div id="haber-liste" style="text-align: center; max-width: 1200px; margin: 0 auto;"></div>

    </div>
    <div id="gezi-panel" class="panel">
    <div class="kart">
        <h2>📍 Niğde'de Gezilecek Yerler</h2>
      

        <div class="gezi-liste">

            <!-- FLIP KART 1 -->
            <div class="flip-kart-wrapper" onclick="this.classList.toggle('cevrildi')">
                <div class="flip-kart-ic">
                    <div class="flip-on">
                        <div class="flip-emoji"></div>
                        <h3>Niğde Kalesi</h3>
                        <span class="flip-hint">Tıkla →</span>
                    </div>
                    <div class="flip-arka">
                        <h3> Niğde Kalesi</h3>
                        <p>Şehrin merkezinde konumlanan tarihi kale, şehir manzarasını izlemek için eşsiz bir nokta. Selçuklu döneminden kalma surlarıyla tarihi atmosfer sunar.Şehrin merkezindeki bir tepe üzerine kurulu olan kale, Selçuklu döneminden kalmadır. Kaledeki saat kulesi şehrin simgelerinden biridir.</p>
                        <span class="flip-hint">← Geri</span>
                    </div>
                </div>
            </div>

            <!-- FLIP KART 2 -->
            <div class="flip-kart-wrapper" onclick="this.classList.toggle('cevrildi')">
                <div class="flip-kart-ic">
                    <div class="flip-on">
                        <div class="flip-emoji"></div>
                        <h3>Gümüşler Manastırı</h3>
                        <span class="flip-hint">Tıkla →</span>
                    </div>
                    <div class="flip-arka">
                        <h3>⛪ Gümüşler Manastırı</h3>
                        <p>Kayalara oyulmuş bu tarihi manastır, içindeki freskler ve gizli şapelleriyle ziyaretçileri büyüler. Niğde'nin en ilgi çekici tarihi yapılarından biridir.Merkeze yaklaşık 10 km uzaklıkta bulunan bu kaya manastırı, Kapadokya bölgesinin en iyi korunmuş yapılarından biridir ve içerisinde dünyada tek olduğu söylenen "Gülen Meryem Ana" freski yer alır.</p>
                        <span class="flip-hint">← Geri</span>
                    </div>
                </div>
            </div>

            <!-- FLIP KART 3 -->
            <div class="flip-kart-wrapper" onclick="this.classList.toggle('cevrildi')">
                <div class="flip-kart-ic">
                    <div class="flip-on">
                        <div class="flip-emoji">🏞️</div>
                        <h3>Aladağlar Milli Parkı</h3>
                        <span class="flip-hint">Tıkla →</span>
                    </div>
                    <div class="flip-arka">
                        <h3>🏞️ Aladağlar Milli Parkı</h3>
                        <p>Doğa yürüyüşü, kamp ve tırmanış tutkunları için muhteşem bir alan. Yemyeşil vadiler, şelaleler ve zengin biyoçeşitliliğiyle Türkiye'nin en güzel milli parklarından biridir.</p>
                        <span class="flip-hint">← Geri</span>
                    </div>
                </div>
            </div>

            <!-- FLIP KART 4 -->
            <div class="flip-kart-wrapper" onclick="this.classList.toggle('cevrildi')">
                <div class="flip-kart-ic">
                    <div class="flip-on">
                        <div class="flip-emoji">🗿</div>
                        <h3>Tyana Antik Kenti</h3>
                        <span class="flip-hint">Tıkla →</span>
                    </div>
                    <div class="flip-arka">
                        <h3>🗿 Tyana Antik Kenti</h3>
                        <p>Roma döneminden kalma etkileyici kalıntıların bulunduğu antik kent. Apollonius of Tyana'nın doğum yeri olarak da tarihi öneme sahiptir.</p>
                        <span class="flip-hint">← Geri</span>
                    </div>
                </div>
            </div>

            <!-- FLIP KART 5 -->
            <div class="flip-kart-wrapper" onclick="this.classList.toggle('cevrildi')">
                <div class="flip-kart-ic">
                    <div class="flip-on">
                        <div class="flip-emoji">🌄</div>
                        <h3>Demirkazık Zirvesi</h3>
                        <span class="flip-hint">Tıkla →</span>
                    </div>
                    <div class="flip-arka">
                        <h3>🌄 Demirkazık Zirvesi</h3>
                        <p>3756 metre yüksekliğiyle Aladağlar'ın en yüksek noktası. Deneyimli dağcılar için zorlu rotalar ve eşsiz panoramik manzaralar sunar.</p>
                        <span class="flip-hint">← Geri</span>
                    </div>
                </div>
            </div>

        </div>
         <div class="flip-kart-wrapper" onclick="this.classList.toggle('cevrildi')">
                <div class="flip-kart-ic">
                    <div class="flip-on">
                        <div class="flip-emoji"></div>
                        <h3>⚱️Niğde Müzesi</h3>
                        <span class="flip-hint">Tıkla →</span>
                    </div>
                    <div class="flip-arka">
                        <h3>⚱️ Niğde Müzesi</h3>
                        <p>Bölgedeki kazılardan elde edilen eserlerin sergilendiği müzede, Tyana Antik Kenti'nden getirilen buluntular ve mumyalanmış bir rahibe cesedi en çok ilgi çeken parçalardır.</p>
                        <span class="flip-hint">← Geri</span>
                    </div>
                </div>
            </div>

        <button class="btn-geri" onclick="panelAc('giris-ekrani')">
            ⬅️ Geri Dön
        </button>
    </div>
</div>


</div>
<div id="yemek-panel" class="panel">
    <div class="kart">
        <h2>🍽️ Niğde'de Ne Yenir</h2>

        <div class="gezi-liste"> <div class="flip-kart-wrapper" onclick="this.classList.toggle('cevrildi')">
                <div class="flip-kart-ic">
                    <div class="flip-on">
                        <div class="flip-emoji">🥟</div>
                        <h3>Niğde Mantısı</h3>
                        <div class="flip-hint">Detay için tıkla</div>
                    </div>
                    <div class="flip-arka">
                        <h3>Niğde Mantısı</h3>
                        <p>Küçük boyutlu, bol yoğurtlu ve üzerine yakılmış tereyağlı sosuyla servis edilen efsanevi lezzet.</p>
                        <div class="flip-hint">Geri dön</div>
                    </div>
                </div>
            </div>

            <div class="flip-kart-wrapper" onclick="this.classList.toggle('cevrildi')">
                <div class="flip-kart-ic">
                    <div class="flip-on">
                        <div class="flip-emoji">🍲</div>
                        <h3>Arabaşı Çorbası</h3>
                        <div class="flip-hint">Detay için tıkla</div>
                    </div>
                    <div class="flip-arka">
                        <h3>Arabaşı Çorbası</h3>
                        <p>Kış aylarının vazgeçilmezi. Özel hamuruyla çiğnemeden yutulan, acılı ve tavuklu yöresel çorba.</p>
                        <div class="flip-hint">Geri dön</div>
                    </div>
                </div>
            </div>

            <div class="flip-kart-wrapper" onclick="this.classList.toggle('cevrildi')">
                <div class="flip-kart-ic">
                    <div class="flip-on">
                        <div class="flip-emoji">🥩</div>
                        <h3>Tandır Kebabı</h3>
                        <div class="flip-hint">Detay için tıkla</div>
                    </div>
                    <div class="flip-arka">
                        <h3>Tandır Kebabı</h3>
                        <p>Kuzu etinin özel kuyularda veya fırınlarda saatlerce pişmesiyle hazırlanan, lokum kıvamında et.</p>
                        <div class="flip-hint">Geri dön</div>
                    </div>
                </div>
            </div>

            <div class="flip-kart-wrapper" onclick="this.classList.toggle('cevrildi')">
                <div class="flip-kart-ic">
                    <div class="flip-on">
                        <div class="flip-emoji">🍞</div>
                        <h3>Tahinli Çörek</h3>
                        <div class="flip-hint">Detay için tıkla</div>
                    </div>
                    <div class="flip-arka">
                        <h3>Tahinli Çörek</h3>
                        <p>Niğde fırınlarının vazgeçilmezi. Bol tahinli, çıtır dış yüzeyi ve yumuşak iç dokusuyla çay saati dostu.</p>
                        <div class="flip-hint">Geri dön</div>
                    </div>
                </div>
            </div>

            <div class="flip-kart-wrapper" onclick="this.classList.toggle('cevrildi')">
                <div class="flip-kart-ic">
                    <div class="flip-on">
                        <div class="flip-emoji">🍳</div>
                        <h3>Niğde Tavası</h3>
                        <div class="flip-hint">Detay için tıkla</div>
                    </div>
                    <div class="flip-arka">
                        <h3>Niğde Tavası</h3>
                        <p>Kuzu eti, kuyruk yağı, domates ve biberin sac üzerinde muazzam uyumuyla hazırlanan meşhur yemek.</p>
                        <div class="flip-hint">Geri dön</div>
                    </div>
                </div>
            </div>

        </div>

        <button class="btn-geri" onclick="panelAc('giris-ekrani')">
            ⬅️ Geri Dön
        </button>
    </div>
</div>
      
    <div id="eczane-panel" class="panel">
        <div id="eczane-liste"></div>
        <center><button class="btn-geri" onclick="anaMenuyeDon()">← Geri Dön</button></center>
    </div>

   
   
    <div id="otobus-panel" class="panel">
        <div class="kart otobus-kart" style="text-align: center;">
            <h3>Mahalle Seçiniz</h3>
            <div class="mahalle-izgara"> <button class="mahalle-btn"
                    onclick="durakDetay('KAMPÜS HAREKET SAATİ HAFTA İÇİ/SONU HAREKET SAATLERİ', '<br><br><b>KAMPÜS KAPI ÇIKIŞI:</b> <span style=&quot;font-family: monospace; font-size: 1.1em;&quot;color:white>6:59 – 7:05 – 7:10 – 7:13 – 7:17 – 7:21 – 7:25 – 7:30 – 7:34 – 7:38 – 7:41 – 7:45 – 7:49 – 7:54 – 7:58 – 8:02 – 8:06 – 8:10 – 8:14 – 8:18 – 8:21 – 8:23 – 8:26 – 8:29 – 8:37 – 8:38 – 8:40 – 8:44 – 8:52 – 8:56 – 8:59 – 9:04 – 9:08 – 9:15 – 9:16 – 9:20 – 9:24 – 9:28 – 9:32 – 9:41 – 9:46 – 9:51 – 9:56 – 10:01 – 10:11 – 10:16 – 10:21 – 10:26 – 10:31 – 10:36 – 10:41 – 10:46 – 10:51 – 10:56 – 11:01 – 11:04 – 11:07 – 11:12 – 11:14 – 11:16 – 11:19 – 11:22 – 11:25 – 11:27 – 11:31 – 11:37 – 11:38 – 11:39 – 11:45 – 11:50 – 11:54 – 11:58 – 12:02 – 12:08 – 12:09 – 12:12 – 12:15 – 12:18 – 12:21 – 12:24 – 12:29 – 12:34 – 12:41 – 12:46 – 12:49 – 12:54 – 12:59 – 13:06 – 13:09 – 13:13 – 13:17 – 13:21 – 13:25 – 13:29 – 13:33 – 13:38 – 13:41 – 13:45 – 13:49 – 13:53 – 13:57 – 14:01 – 14:05 – 14:09 – 14:13 – 14:17 – 14:20 – 14:22 – 14:26 – 14:31 – 14:36 – 14:39 – 14:42 – 14:45 – 14:47 – 14:51 – 14:54 – 14:57 – 15:01 – 15:05 – 15:09 – 15:13 – 15:17 – 15:21 – 15:25 – 15:29 – 15:34 – 15:37 – 15:41 – 15:49 – 15:53 – 15:57 – 16:01 – 16:05 – 16:09 – 16:13 – 16:17 – 16:21 – 16:26 – 16:30 – 16:33 – 16:36 – 16:39 – 16:40 – 16:43 – 16:46 – 16:51 – 16:54 – 16:58 – 17:01 – 17:07 – 17:09 – 17:13 – 17:16 – 17:19 – 17:21 – 17:25 – 17:30 – 17:35 – 17:38 – 17:41 – 17:44 – 17:47 – 17:50 – 17:53 – 17:56 – 17:59 – 18:02 – 18:05 – 18:09 – 18:13 – 18:21 – 18:25 – 18:29 – 18:33 – 18:37 – 18:41 – 18:45 – 18:50 – 18:53 – 18:57 – 19:01 – 19:05 – 19:12 – 19:20 – 19:28 – 19:36 – 19:44 – 19:52 – 20:00 – 20:08 – 20:16 – 20:32 – 20:40 – 20:48 – 20:57 – 21:05 – 21:14 – 21:24 – 21:34 – 21:44 – 21:54 – 22:09 – 22:29 – 22:49 – 23:14</span><br><br><b>SABANCI:</b> <span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>6:47 – 6:52 – 7:05 – 7:11 – 7:16 – 7:19 – 7:23 – 7:27 – 7:31 – 7:36 – 7:40 – 7:44 – 7:47 – 7:51 – 7:55 – 8:00 – 8:04 – 8:08 – 8:12 – 8:16 – 8:20 – 8:24 – 8:27 – 8:29 – 8:32 – 8:35 – 8:43 – 8:44 – 8:46 – 8:50 – 8:58 – 9:02 – 9:05 – 9:10 – 9:14 – 9:21 – 9:22 – 9:26 – 9:30 – 9:34 – 9:38 – 9:47 – 9:52 – 9:57 – 10:02 – 10:07 – 10:17 – 10:22 – 10:27 – 10:32 – 10:37 – 10:42 – 10:47 – 10:52 – 10:57 – 11:02 – 11:07 – 11:10 – 11:13 – 11:18 – 11:20 – 11:22 – 11:25 – 11:28 – 11:31 – 11:33 – 11:37 – 11:43 – 11:44 – 11:45 – 11:51 – 11:56 – 12:00 – 12:04 – 12:08 – 12:14 – 12:15 – 12:18 – 12:21 – 12:24 – 12:27 – 12:30 – 12:35 – 12:40 – 12:47 – 12:52 – 12:55 – 13:00 – 13:05 – 13:12 – 13:15 – 13:19 – 13:23 – 13:27 – 13:31 – 13:35 – 13:39 – 13:44 – 13:47 – 13:51 – 13:55 – 13:59 – 14:03 – 14:07 – 14:11 – 14:15 – 14:19 – 14:23 – 14:26 – 14:28 – 14:32 – 14:37 – 14:42 – 14:45 – 14:48 – 14:51 – 14:53 – 14:57 – 15:00 – 15:03 – 15:07 – 15:11 – 15:15 – 15:19 – 15:23 – 15:27 – 15:31 – 15:35 – 15:40 – 15:43 – 15:47 – 15:55 – 15:59 – 16:03 – 16:07 – 16:11 – 16:15 – 16:19 – 16:23 – 16:27 – 16:32 – 16:36 – 16:39 – 16:42 – 16:45 – 16:46 – 16:49 – 16:52 – 16:57 – 17:00 – 17:04 – 17:07 – 17:13 – 17:15 – 17:19 – 17:22 – 17:25 – 17:27 – 17:31 – 17:36 – 17:41 – 17:44 – 17:47 – 17:50 – 17:53 – 17:56 – 17:59 – 18:02 – 18:05 – 18:08 – 18:11 – 18:15 – 18:19 – 18:27 – 18:31 – 18:35 – 18:39 – 18:43 – 18:47 – 18:51 – 18:56 – 18:59 – 19:03 – 19:07 – 19:11 – 19:18 – 19:26 – 19:34 – 19:42 – 19:50 – 19:58 – 20:06 – 20:14 – 20:22 – 20:38 – 20:46 – 20:54 – 21:03 – 21:11 – 21:20 – 21:30 – 21:40 – 21:50 – 22:00 – 22:15 – 22:35 – 22:55 – 23:20</span><br><br><b>YSE:</b> <span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>6:31 – 6:39 – 6:47 – 6:52 – 6:57 – 7:02 – 7:10 – 7:16 – 7:20 – 7:21 – 7:24 – 7:28 – 7:32 – 7:36 – 7:41 – 7:45 – 7:49 – 7:52 – 7:56 – 8:00 – 8:05 – 8:09 – 8:13 – 8:17 – 8:21 – 8:25 – 8:29 – 8:32 – 8:34 – 8:37 – 8:40 – 8:48 – 8:49 – 8:51 – 8:55 – 9:03 – 9:07 – 9:10 – 9:15 – 9:19 – 9:26 – 9:27 – 9:31 – 9:35 – 9:39 – 9:43 – 9:52 – 9:57 – 10:02 – 10:07 – 10:12 – 10:22 – 10:27 – 10:32 – 10:37 – 10:42 – 10:47 – 10:52 – 10:57 – 11:02 – 11:07 – 11:12 – 11:15 – 11:18 – 11:23 – 11:25 – 11:27 – 11:30 – 11:33 – 11:36 – 11:38 – 11:42 – 11:48 – 11:49 – 11:50 – 11:56 – 12:01 – 12:05 – 12:09 – 12:13 – 12:19 – 12:20 – 12:23 – 12:26 – 12:29 – 12:32 – 12:35 – 12:40 – 12:45 – 12:52 – 12:57 – 13:00 – 13:05 – 13:10 – 13:17 – 13:20 – 13:24 – 13:28 – 13:32 – 13:36 – 13:40 – 13:44 – 13:49 – 13:52 – 13:56 – 14:00 – 14:04 – 14:08 – 14:12 – 14:16 – 14:20 – 14:24 – 14:28 – 14:31 – 14:33 – 14:37 – 14:42 – 14:47 – 14:50 – 14:53 – 14:56 – 14:58 – 15:02 – 15:05 – 15:08 – 15:12 – 15:16 – 15:20 – 15:24 – 15:28 – 15:32 – 15:36 – 15:40 – 15:45 – 15:48 – 15:52 – 16:00 – 16:04 – 16:08 – 16:12 – 16:16 – 16:20 – 16:24 – 16:28 – 16:32 – 16:37 – 16:41 – 16:44 – 16:47 – 16:50 – 16:51 – 16:54 – 16:57 – 17:02 – 17:05 – 17:09 – 17:12 – 17:18 – 17:20 – 17:24 – 17:27 – 17:30 – 17:32 – 17:36 – 17:41 – 17:46 – 17:49 – 17:52 – 17:55 – 17:58 – 18:01 – 18:04 – 18:07 – 18:10 – 18:13 – 18:16 – 18:20 – 18:24 – 18:32 – 18:36 – 18:40 – 18:44 – 18:48 – 18:52 – 18:56 – 19:01 – 19:04 – 19:08 – 19:12 – 19:16 – 19:23 – 19:31 – 19:39 – 19:47 – 19:55 – 20:03 – 20:11 – 20:19 – 20:27 – 20:43 – 20:51 – 20:59 – 21:08 – 21:16 – 21:25 – 21:35 – 21:45 – 21:55 – 22:05 – 22:20 – 22:40 – 23:00 – 23:25</span><br><br><b>OSKAR:</b> <span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>6:35 – 6:43 – 6:51 – 6:56 – 7:01 – 7:06 – 7:14 – 7:20 – 7:24 – 7:25 – 7:28 – 7:32 – 7:36 – 7:40 – 7:45 – 7:49 – 7:53 – 7:56 – 8:00 – 8:04 – 8:09 – 8:13 – 8:17 – 8:21 – 8:25 – 8:29 – 8:33 – 8:36 – 8:38 – 8:41 – 8:44 – 8:52 – 8:53 – 8:55 – 8:59 – 9:07 – 9:11 – 9:14 – 9:19 – 9:23 – 9:30 – 9:31 – 9:35 – 9:39 – 9:43 – 9:47 – 9:56 – 10:01 – 10:06 – 10:11 – 10:16 – 10:26 – 10:31 – 10:36 – 10:41 – 10:46 – 10:51 – 10:56 – 11:01 – 11:06 – 11:11 – 11:16 – 11:19 – 11:22 – 11:27 – 11:29 – 11:31 – 11:34 – 11:37 – 11:40 – 11:42 – 11:46 – 11:52 – 11:53 – 11:54 – 12:00 – 12:05 – 12:09 – 12:13 – 12:17 – 12:23 – 12:24 – 12:27 – 12:30 – 12:33 – 12:36 – 12:39 – 12:44 – 12:49 – 12:56 – 13:01 – 13:04 – 13:09 – 13:14 – 13:21 – 13:24 – 13:28 – 13:32 – 13:36 – 13:40 – 13:44 – 13:48 – 13:53 – 13:56 – 14:00 – 14:04 – 14:08 – 14:12 – 14:16 – 14:20 – 14:24 – 14:28 – 14:32 – 14:35 – 14:37 – 14:41 – 14:46 – 14:51 – 14:54 – 14:57 – 15:00 – 15:02 – 15:06 – 15:09 – 15:12 – 15:16 – 15:20 – 15:24 – 15:28 – 15:32 – 15:36 – 15:40 – 15:44 – 15:49 – 15:52 – 15:56 – 16:04 – 16:08 – 16:12 – 16:16 – 16:20 – 16:24 – 16:28 – 16:32 – 16:36 – 16:41 – 16:45 – 16:48 – 16:51 – 16:54 – 16:55 – 16:58 – 17:01 – 17:06 – 17:09 – 17:13 – 17:16 – 17:22 – 17:24 – 17:28 – 17:31 – 17:34 – 17:36 – 17:40 – 17:45 – 17:50 – 17:53 – 17:56 – 17:59 – 18:02 – 18:05 – 18:08 – 18:11 – 18:14 – 18:17 – 18:20 – 18:24 – 18:28 – 18:36 – 18:40 – 18:44 – 18:48 – 18:52 – 18:56 – 19:00 – 19:05 – 19:08 – 19:12 – 19:16 – 19:20 – 19:27 – 19:35 – 19:43 – 19:51 – 19:59 – 20:07 – 20:15 – 20:23 – 20:31 – 20:47 – 20:55 – 21:03 – 21:12 – 21:20 – 21:29 – 21:39 – 21:49 – 21:59 – 22:09 – 22:24 – 22:44 – 23:04 – 23:29</span><br><br><b>N.EVLERİ ÖZDEN:</b> <span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>6:39 – 6:47 – 6:55 – 7:03 – 7:08 – 7:13 – 7:18 – 7:26 – 7:32 – 7:36 – 7:37 – 7:40 – 7:44 – 7:48 – 7:52 – 7:57 – 8:01 – 8:05 – 8:08 – 8:12 – 8:16 – 8:21 – 8:25 – 8:29 – 8:33 – 8:37 – 8:45 – 8:50 – 8:56 – 9:05 – 9:11 – 9:23 – 9:31 – 9:42 – 9:47 – 9:55 – 10:08 – 10:18 – 10:28 – 10:43 – 10:53 – 11:03 – 11:13 – 11:23 – 11:31 – 11:39 – 11:43 – 11:49 – 11:54 – 12:04 – 12:06 – 12:17 – 12:25 – 12:35 – 12:39 – 12:45 – 12:51 – 13:01 – 13:13 – 13:21 – 13:26 – 13:36 – 13:44 – 13:52 – 14:00 – 14:08 – 14:16 – 14:24 – 14:32 – 14:40 – 14:47 – 14:53 – 15:03 – 15:09 – 15:14 – 15:21 – 15:28 – 15:36 – 15:44 – 15:52 – 16:01 – 16:08 – 16:16 – 16:24 – 16:32 – 16:40 – 16:48 – 16:57 – 17:03 – 17:07 – 17:13 – 17:21 – 17:28 – 17:34 – 17:40 – 17:43 – 17:46 – 17:48 – 17:52 – 17:57 – 18:02 – 18:05 – 18:08 – 18:11 – 18:14 – 18:17 – 18:20 – 18:26 – 18:32 – 18:40 – 18:48 – 18:56 – 19:04 – 19:12 – 19:20 – 19:28 – 19:39 – 19:47 – 19:55 – 20:03 – 20:11 – 20:19 – 20:27 – 20:35 – 20:43 – 20:59 – 21:07 – 21:15 – 21:24 – 21:32 – 21:41 – 21:51 – 22:01 – 22:11 – 22:21 – 22:36 – 22:56 – 23:16 – 23:41</span><br><br><b>NİĞBAŞ EVLERİ:</b> <span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>6:49 – 6:57 – 7:05 – 7:13 – 7:18 – 7:23 – 7:28 – 7:36 – 7:42 – 7:46 – 7:47 – 7:50 – 7:54 – 7:58 – 8:02 – 8:07 – 8:11 – 8:15 – 8:18 – 8:22 – 8:26 – 8:31 – 8:35 – 8:39 – 8:43 – 8:47 – 8:55 – 9:00 – 9:06 – 9:15 – 9:21 – 9:33 – 9:41 – 9:52 – 9:57 – 10:05 – 10:18 – 10:28 – 10:38 – 10:53 – 11:03 – 11:13 – 11:23 – 11:33 – 11:41 – 11:49 – 11:53 – 11:59 – 12:04 – 12:14 – 12:16 – 12:27 – 12:35 – 12:45 – 12:49 – 12:55 – 13:01 – 13:11 – 13:23 – 13:31 – 13:36 – 13:46 – 13:54 – 14:02 – 14:10 – 14:18 – 14:26 – 14:34 – 14:42 – 14:50 – 14:57 – 15:03 – 15:13 – 15:19 – 15:24 – 15:31 – 15:38 – 15:46 – 15:54 – 16:02 – 16:11 – 16:18 – 16:26 – 16:34 – 16:42 – 16:50 – 16:58 – 17:07 – 17:13 – 17:17 – 17:23 – 17:31 – 17:38 – 17:44 – 17:50 – 17:53 – 17:56 – 17:58 – 18:02 – 18:07 – 18:12 – 18:15 – 18:18 – 18:21 – 18:24 – 18:27 – 18:30 – 18:36 – 18:42 – 18:50 – 18:58 – 19:06 – 19:14 – 19:22 – 19:30 – 19:38 – 19:49 – 19:57 – 20:05 – 20:13 – 20:21 – 20:29 – 20:37 – 20:45 – 20:53 – 21:09 – 21:17 – 21:25 – 21:34 – 21:42 – 21:51 – 22:01 – 22:11 – 22:21 – 22:31 – 22:46 – 23:06 – 23:26 – 23:51</span>')">KAMPÜS
                    HAREKET SAATİ</button> <button class="mahalle-btn"
                    onclick="durakDetay('SSK A / SSK B HAFTA SONU/İÇİ HAREKET SAATLERİ', '<br><b> HASTANE :</b> <span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>06:15 – 06:23 – 06:31 – 06:39 – 06:47 – 06:55 – 07:01 – 07:07 – 07:13 – 07:21 – 07:27 – 07:33 – 07:39 – 07:45 – 07:53 – 08:01 – 08:09 – 08:15 – 08:21 – 08:27 – 08:33 – 08:39 – 08:45 – 08:52 – 08:58 – 09:05 – 09:11 – 09:18 – 09:24 – 09:31 – 09:37 – 09:44 – 09:51 – 09:57 – 10:03 – 10:09 – 10:15 – 10:21 – 10:27 – 10:33 – 10:39 – 10:45 – 10:51 – 10:57 – 11:03 – 11:09 – 11:15 – 11:21 – 11:27 – 11:33 – 11:38 – 11:43 – 11:48 – 11:53 – 11:58 – 12:03 – 12:08 – 12:13 – 12:18 – 12:23 – 12:28 – 12:33 – 12:38 – 12:43 – 12:48 – 12:53 – 12:58 – 13:03 – 13:08 – 13:14 – 13:20 – 13:26 – 13:32 – 13:38 – 13:44 – 13:50 – 13:56 – 14:02 – 14:08 – 14:14 – 14:20 – 14:26 – 14:32 – 14:38 – 14:44 – 14:50 – 14:56 – 15:02 – 15:08 – 15:14 – 15:20 – 15:26 – 15:32 – 15:38 – 15:44 – 15:50 – 15:56 – 16:02 – 16:08 – 16:14 – 16:20 – 16:26 – 16:32 – 16:38 – 16:44 – 16:45 – 16:46 – 16:50 – 16:56 – 17:02 – 17:08 – 17:14 – 17:20 – 17:26 – 17:32 – 17:38 – 17:43 – 17:48 – 17:53 – 17:58 – 18:03 – 18:08 – 18:13 – 18:18 – 18:23 – 18:28 – 18:34 – 18:42 – 18:49 – 18:56 – 19:06 – 19:16 – 19:26 – 19:36 – 19:46 – 19:56 – 20:08 – 20:18 – 20:28 – 20:38 – 20:48 – 20:56 – 21:11 – 21:26 – 21:41 – 21:56 – 22:16 – 22:36 – 22:56 – 23:21</span><br><br><b>YSE :</b> <span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>06:25 – 06:33 – 06:41 – 06:49 – 06:57 – 07:05 – 07:11 – 07:17 – 07:23 – 07:31 – 07:37 – 07:43 – 07:49 – 07:55 – 08:03 – 08:11 – 08:19 – 08:25 – 08:31 – 08:37 – 08:43 – 08:49 – 08:55 – 09:02 – 09:08 – 09:15 – 09:21 – 09:28 – 09:34 – 09:41 – 09:47 – 09:54 – 10:01 – 10:07 – 10:13 – 10:19 – 10:25 – 10:31 – 10:37 – 10:43 – 10:49 – 10:55 – 11:01 – 11:07 – 11:13 – 11:19 – 11:25 – 11:31 – 11:37 – 11:43 – 11:48 – 11:53 – 11:58 – 12:03 – 12:08 – 12:13 – 12:18 – 12:23 – 12:28 – 12:33 – 12:38 – 12:43 – 12:48 – 12:53 – 12:58 – 13:03 – 13:08 – 13:13 – 13:18 – 13:24 – 13:30 – 13:36 – 13:42 – 13:48 – 13:54 – 14:00 – 14:06 – 14:12 – 14:18 – 14:24 – 14:30 – 14:36 – 14:42 – 14:48 – 14:54 – 15:00 – 15:06 – 15:12 – 15:18 – 15:24 – 15:30 – 15:36 – 15:42 – 15:48 – 15:54 – 16:00 – 16:06 – 16:12 – 16:18 – 16:24 – 16:30 – 16:36 – 16:42 – 16:48 – 16:54 – 17:00 – 17:06 – 17:12 – 17:18 – 17:24 – 17:30 – 17:36 – 17:42 – 17:48 – 17:53 – 17:58 – 18:03 – 18:08 – 18:13 – 18:18 – 18:23 – 18:28 – 18:33 – 18:38 – 18:44 – 18:52 – 18:59 – 19:06 – 19:16 – 19:26 – 19:36 – 19:46 – 19:56 – 20:06 – 20:18 – 20:28 – 20:38 – 20:48 – 20:58 – 21:06 – 21:21 – 21:36 – 21:51 – 22:06 – 22:26 – 22:46 – 23:06 – 23:31</span><br><br><b>OSKAR :</b> <span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>06:29 – 06:37 – 06:45 – 06:53 – 07:01 – 07:09 – 07:15 – 07:21 – 07:27 – 07:35 – 07:41 – 07:47 – 07:53 – 07:59 – 08:07 – 08:15 – 08:23 – 08:29 – 08:35 – 08:41 – 08:47 – 08:53 – 08:59 – 09:06 – 09:12 – 09:19 – 09:25 – 09:32 – 09:38 – 09:45 – 09:51 – 09:58 – 10:05 – 10:11 – 10:17 – 10:23 – 10:29 – 10:35 – 10:41 – 10:47 – 10:53 – 10:59 – 11:05 – 11:11 – 11:17 – 11:23 – 11:29 – 11:35 – 11:41 – 11:47 – 11:52 – 11:57 – 12:02 – 12:07 – 12:12 – 12:17 – 12:22 – 12:27 – 12:32 – 12:37 – 12:42 – 12:47 – 12:52 – 12:57 – 13:02 – 13:07 – 13:12 – 13:17 – 13:22 – 13:28 – 13:34 – 13:40 – 13:46 – 13:52 – 13:58 – 14:04 – 14:10 – 14:16 – 14:22 – 14:28 – 14:34 – 14:40 – 14:46 – 14:52 – 14:58 – 15:04 – 15:10 – 15:16 – 15:22 – 15:28 – 15:34 – 15:40 – 15:46 – 15:52 – 15:58 – 16:04 – 16:10 – 16:16 – 16:22 – 16:28 – 16:34 – 16:40 – 16:46 – 16:52 – 16:58 – 17:04 – 17:10 – 17:16 – 17:22 – 17:28 – 17:34 – 17:40 – 17:46 – 17:52 – 17:57 – 18:02 – 18:07 – 18:12 – 18:17 – 18:22 – 18:27 – 18:32 – 18:37 – 18:42 – 18:48 – 18:56 – 19:03 – 19:10 – 19:20 – 19:30 – 19:40 – 19:50 – 20:00 – 20:10 – 20:22 – 20:32 – 20:42 – 20:52 – 21:02 – 21:10 – 21:25 – 21:40 – 21:55 – 22:10 – 22:30 – 22:50 – 23:10 – 23:35</span><br><br><b>OTOGAR :</b> <span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>06:45 – 06:53 – 07:01 – 07:09 – 07:17 – 07:25 – 07:31 – 07:37 – 07:43 – 07:51 – 07:57 – 08:03 – 08:09 – 08:15 – 08:23 – 08:31 – 08:39 – 08:45 – 08:51 – 08:57 – 09:03 – 09:09 – 09:15 – 09:22 – 09:28 – 09:35 – 09:41 – 09:48 – 09:54 – 10:01 – 10:07 – 10:14 – 10:21 – 10:27 – 10:33 – 10:39 – 10:45 – 10:51 – 10:57 – 11:03 – 11:09 – 11:15 – 11:21 – 11:27 – 11:33 – 11:39 – 11:45 – 11:51 – 11:57 – 12:03 – 12:08 – 12:13 – 12:18 – 12:23 – 12:28 – 12:33 – 12:38 – 12:43 – 12:48 – 12:53 – 12:58 – 13:03 – 13:08 – 13:13 – 13:18 – 13:23 – 13:28 – 13:33 – 13:38 – 13:44 – 13:50 – 13:56 – 14:02 – 14:08 – 14:14 – 14:20 – 14:26 – 14:32 – 14:38 – 14:44 – 14:50 – 14:56 – 15:02 – 15:08 – 15:14 – 15:20 – 15:26 – 15:32 – 15:38 – 15:44 – 15:50 – 15:56 – 16:02 – 16:08 – 16:14 – 16:20 – 16:26 – 16:32 – 16:38 – 16:44 – 16:50 – 16:56 – 17:02 – 17:08 – 17:14 – 17:20 – 17:26 – 17:32 – 17:38 – 17:44 – 17:50 – 17:56 – 18:02 – 18:08 – 18:13 – 18:18 – 18:23 – 18:28 – 18:33 – 18:38 – 18:43 – 18:48 – 18:53 – 18:58 – 19:04 – 19:12 – 19:19 – 19:26 – 19:36 – 19:46 – 19:56 – 20:06 – 20:16 – 20:26 – 20:38 – 20:48 – 20:58 – 21:08 – 21:18 – 21:26 – 21:41 – 21:56 – 22:11 – 22:26 – 22:46 – 23:06 – 23:26 – 23:51</span><br><br><b>ESKİ TERMİNAL :</b> <span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>06:56 – 07:04 – 07:12 – 07:20 – 07:28 – 07:36 – 07:42 – 07:48 – 07:54 – 08:02 – 08:08 – 08:14 – 08:20 – 08:26 – 08:34 – 08:42 – 08:50 – 08:56 – 09:02 – 09:08 – 09:14 – 09:20 – 09:26 – 09:33 – 09:39 – 09:46 – 09:52 – 09:59 – 10:05 – 10:12 – 10:18 – 10:25 – 10:32 – 10:38 – 10:44 – 10:50 – 10:56 – 11:02 – 11:08 – 11:14 – 11:20 – 11:26 – 11:32 – 11:38 – 11:44 – 11:50 – 11:56 – 12:02 – 12:08 – 12:14 – 12:19 – 12:24 – 12:29 – 12:34 – 12:39 – 12:44 – 12:49 – 12:54 – 12:59 – 13:04 – 13:09 – 13:14 – 13:19 – 13:24 – 13:29 – 13:34 – 13:39 – 13:44 – 13:49 – 13:55 – 14:01 – 14:07 – 14:13 – 14:19 – 14:25 – 14:31 – 14:37 – 14:43 – 14:49 – 14:55 – 15:01 – 15:07 – 15:13 – 15:19 – 15:25 – 15:31 – 15:37 – 15:43 – 15:49 – 15:55 – 16:01 – 16:07 – 16:13 – 16:19 – 16:25 – 16:31 – 16:37 – 16:43 – 16:49 – 16:55 – 17:01 – 17:07 – 17:13 – 17:19 – 17:25 – 17:31 – 17:37 – 17:43 – 17:49 – 17:55 – 18:01 – 18:07 – 18:13 – 18:19 – 18:24 – 18:29 – 18:34 – 18:39 – 18:44 – 18:49 – 18:54 – 18:59 – 19:04 – 19:09 – 19:15 – 19:23 – 19:30 – 19:37 – 19:47 – 19:57 – 20:07 – 20:17 – 20:27 – 20:37 – 20:49 – 20:59 – 21:09 – 21:19 – 21:29 – 21:37 – 21:52 – 22:07 – 22:22 – 22:37 – 22:57 – 23:17 – 23:37 – 00:02</span><br><br><b>MEYDAN :</b> <span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>07:01 – 07:09 – 07:17 – 07:25 – 07:33 – 07:41 – 07:47 – 07:53 – 07:59 – 08:07 – 08:13 – 08:19 – 08:25 – 08:31 – 08:39 – 08:47 – 08:55 – 09:01 – 09:07 – 09:13 – 09:19 – 09:25 – 09:31 – 09:38 – 09:44 – 09:51 – 09:57 – 10:04 – 10:10 – 10:17 – 10:23 – 10:30 – 10:37 – 10:43 – 10:49 – 10:55 – 11:01 – 11:07 – 11:13 – 11:19 – 11:25 – 11:31 – 11:37 – 11:43 – 11:49 – 11:55 – 12:01 – 12:07 – 12:13 – 12:19 – 12:24 – 12:29 – 12:34 – 12:39 – 12:44 – 12:49 – 12:54 – 12:59 – 13:04 – 13:09 – 13:14 – 13:19 – 13:24 – 13:29 – 13:34 – 13:39 – 13:44 – 13:49 – 13:54 – 14:00 – 14:06 – 14:12 – 14:18 – 14:24 – 14:30 – 14:36 – 14:42 – 14:48 – 14:54 – 15:00 – 15:06 – 15:12 – 15:18 – 15:24 – 15:30 – 15:36 – 15:42 – 15:48 – 15:54 – 16:00 – 16:06 – 16:12 – 16:18 – 16:24 – 16:30 – 16:36 – 16:42 – 16:48 – 16:54 – 17:00 – 17:06 – 17:12 – 17:18 – 17:24 – 17:30 – 17:36 – 17:42 – 17:48 – 17:54 – 18:00 – 18:06 – 18:12 – 18:18 – 18:24 – 18:29 – 18:34 – 18:39 – 18:44 – 18:49 – 18:54 – 18:59 – 19:04 – 19:09 – 19:14 – 19:20 – 19:28 – 19:35 – 19:42 – 19:52 – 20:02 – 20:12 – 20:22 – 20:32 – 20:42 – 20:54 – 21:04 – 21:14 – 21:24 – 21:34 – 21:42 – 21:57 – 22:12 – 22:27 – 22:42 – 23:02 – 23:22 – 23:42 – 00:07</span>')">SSK
                    A / SSK B</button> <button class="mahalle-btn"
                    onclick="durakDetay('MURAT EVLER HAREKET SAATLERİ', '<br><br><b>ESKİ TERMİNAL:</b> <span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>6:35 – 7:10 – 7:25 – 7:40 – 7:50 – 8:05 – 8:20 – 8:35 – 8:50 – 9:05 – 9:25 – 9:45 – 10:05 – 10:25 – 10:45 – 11:05 – 11:25 – 11:45 – 12:05 – 12:25 – 12:45 – 13:05 – 13:25 – 13:45 – 14:05 – 14:25 – 14:45 – 15:05 – 15:20 – 15:35 – 15:50 – 16:05 – 16:20 – 16:35 – 16:50 – 17:05 – 17:25 – 17:45 – 18:05 – 18:25 – 18:45 – 19:05 – 19:35 – 20:05 – 20:35</span><br><br><b>İŞ BANKASI:</b> <span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>6:41 – 7:16 – 7:31 – 7:46 – 7:56 – 8:11 – 8:26 – 8:41 – 8:56 – 9:11 – 9:31 – 9:51 – 10:11 – 10:31 – 10:51 – 11:11 – 11:31 – 11:51 – 12:11 – 12:31 – 12:51 – 13:11 – 13:31 – 13:51 – 14:11 – 14:31 – 14:51 – 15:11 – 15:26 – 15:41 – 15:56 – 16:11 – 16:26 – 16:41 – 16:56 – 17:11 – 17:31 – 17:51 – 18:11 – 18:31 – 18:51 – 19:11 – 19:41 – 20:11 – 20:41</span><br><br><b>BARIŞ APARTMANI:</b> <span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>6:50 – 7:25 – 7:40 – 7:55 – 8:05 – 8:20 – 8:35 – 8:50 – 9:05 – 9:20 – 9:40 – 10:00 – 10:20 – 10:40 – 11:00 – 11:20 – 11:40 – 12:00 – 12:20 – 12:40 – 13:00 – 13:20 – 13:40 – 14:00 – 14:20 – 14:40 – 15:00 – 15:20 – 15:35 – 15:50 – 16:05 – 16:20 – 16:35 – 16:50 – 17:05 – 17:20 – 17:40 – 18:00 – 18:20 – 18:40 – 19:00 – 19:20 – 19:50 – 20:20 – 20:50</span><br><br><b>66 EVLER:</b> <span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>6:55 – 7:30 – 7:45 – 8:00 – 8:10 – 8:25 – 8:40 – 8:55 – 9:10 – 9:25 – 9:45 – 10:05 – 10:25 – 10:45 – 11:05 – 11:25 – 11:45 – 12:05 – 12:25 – 12:45 – 13:05 – 13:25 – 13:45 – 14:05 – 14:25 – 14:45 – 15:05 – 15:25 – 15:40 – 15:55 – 16:10 – 16:25 – 16:40 – 16:55 – 17:10 – 17:25 – 17:45 – 18:05 – 18:25 – 18:45 – 19:05 – 19:25 – 19:55 – 20:25 – 20:55</span>')">MURAT
                    EVLER</button> <button class="mahalle-btn"
                    onclick="durakDetay('SET EVLER HAREKET SAATLERİ', '<br>: <br><b>ESKİ TERMİNAL</b><span style=&quot;font-family: monospace; font-size: 1.1em;&quot;> 06:40 – 07:00 – 07:15 – 07:30 – 07:45 – 08:00 – 08:15 – 08:30 – 08:45 – 09:00 – 09:20 – 09:40 – 10:00 – 10:20 – 10:40 – 11:00 – 11:20 – 11:40 – 12:00 – 12:20 – 12:40 – 13:00 – 13:20 – 13:40 – 14:00 – 14:20 – 14:40 – 15:00 – 15:15 – 15:30 – 15:45 – 16:00 – 16:15 – 16:30 – 16:45 – 17:00 – 17:20 – 17:40 – 18:00 – 18:20 – 18:40 – 19:00 – 19:30 – 20:00 – 20:30 – 21:00 – 21:30 – 22:00 – 22:30 – 23:00 – 23:40</span><br><br><b>İŞ BANKASI:</b> <span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>06:46 – 07:06 – 07:21 – 07:36 – 07:51 – 08:06 – 08:21 – 08:36 – 08:51 – 09:06 – 09:26 – 09:46 – 10:06 – 10:26 – 10:46 – 11:06 – 11:26 – 11:46 – 12:06 – 12:26 – 12:46 – 13:06 – 13:26 – 13:46 – 14:06 – 14:26 – 14:46 – 15:06 – 15:21 – 15:36 – 15:51 – 16:06 – 16:21 – 16:36 – 16:51 – 17:06 – 17:26 – 17:46 – 18:06 – 18:26 – 18:46 – 19:06 – 19:36 – 20:06 – 20:36 – 21:06 – 21:36 – 22:06 – 22:36 – 23:06 – 23:46 </span> <br><br><b>BEŞİKTAŞ:</b> <span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>06:55 – 07:15 – 07:30 – 07:45 – 08:00 – 08:15 – 08:30 – 08:45 – 09:00 – 09:15 – 09:35 – 09:55 – 10:15 – 10:35 – 10:55 – 11:15 – 11:35 – 11:55 – 12:15 – 12:35 – 12:55 – 13:15 – 13:35 – 13:55 – 14:15 – 14:35 – 14:55 – 15:15 – 15:30 – 15:45 – 16:00 – 16:15 – 16:30 – 16:45 – 17:00 – 17:15 – 17:35 – 17:55 – 18:15 – 18:35 – 18:55 – 19:15 – 19:45 – 20:15 – 20:45 – 21:15 – 21:45 – 22:15 – 22:45 – 23:15 – 23:55</span> <br><br><b>KÜTÜPHANE:</b> <span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>07:00 – 07:20 – 07:35 – 07:50 – 08:05 – 08:20 – 08:35 – 08:50 – 09:05 – 09:20 – 09:40 – 10:00 – 10:20 – 10:40 – 11:00 – 11:20 – 11:40 – 12:00 – 12:20 – 12:40 – 13:00 – 13:20 – 13:40 – 14:00 – 14:20 – 14:40 – 15:00 – 15:20 – 15:35 – 15:50 – 16:05 – 16:20 – 16:35 – 16:50 – 17:05 – 17:20 – 17:40 – 18:00 – 18:20 – 18:40 – 19:00 – 19:20 – 19:50 – 20:20 – 20:50 – 21:20 – 21:50 – 22:20 – 22:50 – 23:20 – 00:00</span>')">SET
                    EVLER</button> <button class="mahalle-btn"
                    onclick="durakDetay('AMAS / ALAKUŞ HAREKET SAATLERİ', '<br><b>AMAS BAŞLANGIÇ DURAĞI:</b><br><span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>07:00 – 09:30 – 11:30 – 13:30 – 15:30 – 17:30 – 19:30</span><br><br><hr><br><b>ALAKUŞ YSE DURAĞI:</b><br><span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>07:00 – 08:00 – 10:00 – 12:00 – 14:00 – 16:00 – 18:00</span><br><br><b>ALAKUŞ OSKAR DURAĞI:</b><br><span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>07:04 – 08:04 – 10:04 – 12:04 – 14:04 – 16:04 – 18:04</span>')">AMAS
                    / ALAKUŞ</span></button> <button class="mahalle-btn"
                    onclick="durakDetay('FERTEK HAREKET SAATLERİ', '<br>: <br><b>FERTEK</b><span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>07:00 – 07:30 – 08:00 – 09:00 – 10:00 – 11:00 – 12:00 – 13:00 – 14:00 – 15:00 – 16:00 – 17:00 – 18:00 – 19:30</span><br><br><b>ESKİ TERMİNAL:</b> <span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>07:25 – 08:25 – 09:25 – 10:25 – 11:25 – 12:25 – 13:25 – 14:25 – 15:25 – 16:25 – 17:25 – 18:25 – 20:00 </span> <br><br><b>MİGROS:</b> <span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>07:35 – 08:35 – 09:35 – 10:35 – 11:35 – 12:35 – 13:35 – 14:35 – 15:35 – 16:35 – 17:35 – 18:35 – 20:10</span> <br><br><b>HASTANE:</b> <span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>07:40 – 08:40 – 09:40 – 10:40 – 11:40 – 12:40 – 13:40 – 14:40 – 15:40 – 16:40 – 17:40 – 18:40 – 20:15</span>')">FERTEK</button>
                <button class="mahalle-btn"
                    onclick="durakDetay('SELÇUK HAREKET SAATLERİ', '<br>: <br><b>KENTSEL DÖNÜŞÜM</b><span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>07:00 – 07:15 – 07:30 – 07:45 – 08:00 – 08:15 – 08:30 – 08:45 – 09:00 – 09:20 – 09:40 – 10:00 – 10:20 – 10:40 – 11:00 – 11:20 – 11:40 – 12:00 – 12:20 – 12:40 – 13:00 – 13:20 – 13:40 – 14:00 – 14:20 – 14:40 – 15:00 – 15:20 – 15:40 – 16:15 – 16:45 – 17:00 – 17:15 – 17:30 – 17:45 – 18:00 – 18:20 – 18:40 – 19:00 – 19:30 – 20:00 – 20:50 – 21:20 – 21:45</span><br><br><b>ESKİ TERMİNAL:</b> <span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>07:15 – 07:30 – 07:45 – 08:00 – 08:15 – 08:30 – 08:45 – 09:00 – 09:15 – 09:35 – 09:55 – 10:15 – 10:35 – 10:55 – 11:15 – 11:35 – 11:55 – 12:15 – 12:35 – 12:55 – 13:15 – 13:35 – 13:55 – 14:15 – 14:35 – 14:55 – 15:15 – 15:35 – 15:55 – 16:30 – 16:45 – 17:00 – 17:15 – 17:30 – 17:45 – 18:00 – 18:15 – 18:35 – 18:55 – 19:15 – 19:45 – 20:15 – 21:05 – 21:35 – 22:00</span> <br><br><b>MEYDAN:</b> <span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>07:20 – 07:35 – 07:50 – 08:05 – 08:20 – 08:35 – 08:50 – 09:05 – 09:20 – 09:40 – 10:00 – 10:20 – 10:40 – 11:00 – 11:20 – 11:40 – 12:00 – 12:20 – 12:40 – 13:00 – 13:20 – 13:40 – 14:00 – 14:20 – 14:40 – 15:00 – 15:20 – 15:40 – 16:00 – 16:35 – 16:50 – 17:05 – 17:20 – 17:35 – 17:50 – 18:05 – 18:20 – 18:40 – 19:00 – 19:20 – 19:50 – 20:20</span> <br><br><b>MERT EVLER:</b> <span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>07:29 – 07:44 – 07:59 – 08:14 – 08:29 – 08:44 – 08:59 – 09:14 – 09:29 – 09:49 – 10:09 – 10:29 – 10:49 – 11:09 – 11:29 – 11:49 – 12:09 – 12:29 – 12:49 – 13:09 – 13:29 – 13:49 – 14:09 – 14:29 – 14:49 – 15:09 – 15:29 – 15:49 – 16:09 – 16:44 – 16:59 – 17:14 – 17:29 – 17:44 – 17:59 – 18:14 – 18:29 – 18:49 – 19:09 – 19:29 – 19:59 – 20:29</span><br><br><b>OSKAR:</b> <span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>07:40 – 07:55 – 08:10 – 08:25 – 08:40 – 08:55 – 09:10 – 09:25 – 09:40 – 10:00 – 10:20 – 10:40 – 11:00 – 11:20 – 11:40 – 12:00 – 12:20 – 12:40 – 13:00 – 13:20 – 13:40 – 14:00 – 14:20 – 14:40 – 15:00 – 15:20 – 15:40 – 16:00 – 16:20 – 16:55 – 17:10 – 17:25 – 17:40 – 17:55 – 18:10 – 18:25 – 18:40 – 19:00 – 19:20 – 19:40 – 20:10 – 20:40 – 21:05 – 21:35 – 22:05</span><br><br><b>CEMİYET:</b> <span style=&quot;font-family: monospace; font-size: 1.1em;&quot;>07:45 – 08:00 – 08:15 – 08:30 – 08:45 – 09:00 – 09:15 – 09:30 – 09:45 – 10:05 – 10:25 – 10:45 – 11:05 – 11:25 – 11:45 – 12:05 – 12:25 – 12:45 – 13:05 – 13:25 – 13:45 – 14:05 – 14:25 – 14:45 – 15:05 – 15:25 – 15:45 – 16:05 – 16:25 – 17:00 – 17:15 – 17:30 – 17:45 – 18:00 – 18:15 – 18:30 – 18:45 – 19:05 – 19:25 – 19:45 – 20:15 – 20:45 – 21:10 – 21:40 – 22:10</span>')">SELÇUK</button>
             <center><button class="btn-geri" onclick="anaMenuyeDon()">← Geri Dön</button></center>
                </div>
            
        </div>
        <div id="durak-detay-liste"></div>

    </div>
    <div id="otobusModal" class="modal">
    <div class="modal-icerik">
        <div id="modal-govde">
            </div>
    </div>
</div>
<div id="otobus-detay-sayfası" style="display: none;">
    <div class="kart">
        <h2 id="detay-baslik" style="color: #e67e22; margin-bottom: 15px;"></h2>
        <div id="detay-saatler" style="text-align: left; line-height: 1.8;"></div>
        <div style="text-align: center; margin: 20px 0;">
 <button class="mahalle-btn" onclick="yagGibiYukariCik()">⬆️ Listeyi Gör / Yukarı Çık</button>
</div>
        <br>
       <div id="mahalle-listesi"> 
   </div>

<div id="detay-ekrani" style="display:none;">
   <div id="detay-icerik"></div>
   
 
</div>
    </div>
</div>
<div id="haber-panel" class="panel" style="display:none; margin-top:20px;">
    <div style="text-align: center; margin-bottom: 30px;">
        <h2>Güncel Haberler</h2>
        <button id="btnHaberGetir" onclick="haberleriCek()" style="...">Haberleri Şimdi Yükle</button>
  
    </div>
    <div id="haber-liste" style="text-align: center;"></div>
    
</div>
<div id="cikis-modal-katman" class="modal-katman">
    <div class="modal-container">
        <div class="modal-ust-resim">
            <span class="avatar-ikon">👋</span>
        </div>
        <div class="modal-icerik">
            <h2 id="modal-baslik">NEREYE GİDİYORSUN?</h2>
            <p id="modal-mesaj">Niğde Rehberi'ni terk etme! Sana özel bir haberimiz var:</p>
            <div class="vurgu-kutusu">
                <span id="vurgu-metni">...</span>
            </div>
            
           <button id="modal-pozitif-btn" class="buton-ana">TAMAM, BAKAYIM!</button>
<br> <div style="height: 15px;"></div> <button onclick="modalKapat()" class="buton-ikincil">HAYIR, ÇIK!</button>
        </div>
    </div>
</div>
<div id="mahalle-listesi"></div>

<video src="nigde"></video>

<script src="mtal.js?v=1.1"></script>
</body>
</html>