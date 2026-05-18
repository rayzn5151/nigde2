<?php
header('Content-Type: application/json');

// Senin aldığın API Anahtarı
$apiKey = "apikey 3S35SN7Da0O2DcCNFyAE4L:0UJ3lHfwHlksfxwTYU25m2";
$city = "nigde";

$url = "https://api.collectapi.com/weather/getWeather?data.lang=tr&data.city=" . $city;

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "content-type: application/json",
    "authorization: " . $apiKey
]);

$response = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);

if ($err) {
    echo json_encode(["error" => "CURL Hatası: " . $err]);
} else {
    $data = json_decode($response, true);
    
    if (isset($data['success']) && $data['success'] == true) {
        // CollectAPI'den gelen ilk günün verisini alıyoruz
        $result = $data['result'][0]; 
        echo json_encode([
            "degree" => round($result['degree']), // Dereceyi yuvarla
            "icon" => $result['icon'],           // Hava durumu ikonu URL'si
            "status" => $result['status']         // Bulutlu, Güneşli vb.
        ]);
    } else {
        echo json_encode(["error" => "API Hatası: Veri çekilemedi"]);
    }
}
?>