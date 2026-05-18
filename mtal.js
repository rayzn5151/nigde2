// --- 1. DEĞİŞKENLER VE SENARYOLAR ---
const cikisSenaryolari = [
    { 
        baslik: "NEREYE GİDİYORSUN?", 
        vurgu: "Türkiyede'de Bugün Neler Oldu? Güncel Haberlere Baktın mı?", 
        panelId: "haber-panel" 
    },
    { 
        baslik: "BİR DAKİKA!", 
        vurgu: "Bu Gece Hangi Eczaneler Açık? Hemen Kontrol Et!", 
        panelId: "eczane-panel" 
    },
    { 
        baslik: "DUR BİRAZ!", 
        vurgu: "Otobüs Saatlerini Kontrol Ettin mi? Kaçırmanı İstemeyiz!", 
        panelId: "otobus-panel" 
    }
];

// --- 2. PANEL VE SAYFA YÖNETİMİ ---
function panelAc(panelId) {
    // Tüm panelleri ve giriş ekranını gizle
    const paneller = document.querySelectorAll('.panel');
    paneller.forEach(p => p.style.display = 'none');
    
    const girisEkrani = document.getElementById('giris-ekrani');
    if (girisEkrani) girisEkrani.style.display = 'none';

    // Otobüs detay sayfası açıksa gizle
    const detaySayfasi = document.getElementById('otobus-detay-sayfası');
    if (detaySayfasi) detaySayfasi.style.display = 'none';

    // Hedef paneli göster
    const secilenPanel = document.getElementById(panelId);
    if (secilenPanel) {
        secilenPanel.style.display = 'block';
        
        // Eğer eczane paneli açılıyorsa verileri otomatik çek (isteğe bağlı)
        if(panelId === 'eczane-panel') eczaneleriGetir();
    }
    
    yagGibiYukariCik();
}

function anaMenuyeDon() {
    // Her şeyi kapat, sadece giriş ekranını göster
    const paneller = document.querySelectorAll('.panel');
    paneller.forEach(p => p.style.display = 'none');
    
    const detaySayfasi = document.getElementById('otobus-detay-sayfası');
    if (detaySayfasi) detaySayfasi.style.display = 'none';

    const girisEkrani = document.getElementById('giris-ekrani');
    if (girisEkrani) girisEkrani.style.display = 'block';

    yagGibiYukariCik();
}

function yagGibiYukariCik() {
    window.scrollTo({ top: 0, behavior: "smooth" });
}

// --- 3. OTOBÜS DETAY YÖNETİMİ ---
function durakDetay(baslik, icerik) {
    const girisEkrani = document.getElementById('giris-ekrani');
    if (girisEkrani) girisEkrani.style.display = 'none';

    const detaySayfasi = document.getElementById('otobus-detay-sayfası');
    const detayBaslik = document.getElementById('detay-baslik');
    const detaySaatler = document.getElementById('detay-saatler');

    if (detaySayfasi) {
        detayBaslik.innerText = baslik;
        detaySaatler.innerHTML = icerik;
        detaySayfasi.style.display = 'block';
        yagGibiYukariCik();
    }
}

// --- 4. ECZANE API YÖNETİMİ ---
async function eczaneleriGetir() {
    const listeDiv = document.getElementById("eczane-liste");
    if (!listeDiv) return;

    listeDiv.innerHTML = "<p style='text-align:center;'>Niğde Nöbetçi Eczaneleri yükleniyor...</p>";
    
    const url = "https://api.collectapi.com/health/dutyPharmacy?il=nigde";
    const apiKey = "apikey 3S35SN7Da0O2DcCNFyAE4L:0UJ3lHfwHlksfxwTYU25m2";

    try {
        const res = await fetch(url, { 
            headers: { 
                "content-type": "application/json", 
                "authorization": apiKey 
            } 
        });
        const data = await res.json();
        
        if (data.success) {
            listeDiv.innerHTML = "";
            data.result.forEach(e => {
                const temizNumara = e.phone.replace(/\s/g, ''); 
                listeDiv.innerHTML += `
                    <div class="kart">
                        <p class="isim" style="font-weight:bold; color:#e74c3c;">${e.name}</p>
                        <p class="adres">${e.address} (${e.dist})</p>
                        <a href="tel:${temizNumara}" class="telefon" style="display:block; margin-top:10px; color:#27ae60; text-decoration:none;">📞 Ara: ${e.phone}</a>
                    </div>`;
            });
        } else {
            throw new Error("Veri çekilemedi");
        }
    } catch (err) { 
        listeDiv.innerHTML = "<p style='text-align:center; color:red;'>Şu an eczane bilgisi alınamıyor. Lütfen daha sonra deneyin.</p>"; 
    }
}

// --- 5. HABER PANELİ YÖNETİMİ ---
function haberleriCek() {
    const haberListe = document.getElementById('haber-liste');
    const buton = document.getElementById('btnHaberGetir');
    if (!haberListe || !buton) return;

    haberListe.innerHTML = "<p class='yukleniyor-yazisi'>Türkiye haberleri getiriliyor...</p>";
    buton.disabled = true;
    buton.innerText = "Yükleniyor...";

    fetch('haber-getir.php')
        .then(response => {
            if (!response.ok) throw new Error("Sunucu hatası!");
            return response.text();
        })
        .then(data => {
            haberListe.innerHTML = data;
            buton.disabled = false;
            buton.innerText = "Haberleri Güncelle";
        })
        .catch(error => {
            haberListe.innerHTML = "<p style='color:red;'>Haberler şu an yüklenemedi.</p>";
            buton.disabled = false;
            buton.innerText = "Tekrar Dene";
        });
}

// --- 6. ÇIKIŞ MODAL YÖNETİMİ ---
function modalAc() {
    const s = cikisSenaryolari[Math.floor(Math.random() * cikisSenaryolari.length)];
    
    const baslik = document.getElementById('modal-baslik');
    const vurgu = document.getElementById('vurgu-metni');
    const pBtn = document.getElementById('modal-pozitif-btn');

    if (baslik && vurgu && pBtn) {
        baslik.innerText = s.baslik;
        vurgu.innerText = s.vurgu;
        
        pBtn.onclick = function() {
            panelAc(s.panelId);
            modalKapat();
        };
        
        document.getElementById('cikis-modal-katman').style.display = 'flex';
    }
}

function modalKapat() {
    const modal = document.getElementById('cikis-modal-katman');
    if (modal) modal.style.display = 'none';
}

// PC için Fare Takibi
document.addEventListener("mouseleave", function(e) {
    if (e.clientY < 0) {
        modalAc();
    }
});

// Mobil Geri Tuşu Kontrolü (Geliştirilmiş)
history.pushState(null, null, location.href);
window.onpopstate = function () {
    modalAc();
    history.pushState(null, null, location.href);
};

// Sayfa Yüklendiğinde Log Bas
console.log("🚀 Niğde Rehberi JS Sistemi Aktif!");
function panelAc(panelId) {
    // 1. Tüm panelleri seç ve gizle
    const tumPaneller = document.querySelectorAll('.panel');
    tumPaneller.forEach(p => p.style.display = 'none');

    // 2. Kimliği belirli tüm özel alanları gizle
    const gizlenecekler = [
        'giris-ekrani', 
        'otobus-detay-sayfası', 
        'otobusModal', 
        'cikis-modal-katman'
    ];
    
    gizlenecekler.forEach(id => {
        const el = document.getElementById(id);
        if (el) el.style.display = 'none';
    });

    // 3. Sadece açmak istediğimiz paneli göster
    const hedef = document.getElementById(panelId);
    if (hedef) {
        hedef.style.display = 'block'; // Veya flex, tasarımına göre
    }

    yagGibiYukariCik();
}
function futbolPaneliniAc() {
    panelAc('futbol-panel');
    const icerik = document.getElementById('futbol-icerik');
    const yukleniyor = document.getElementById('futbol-yukleniyor');
    
    icerik.innerHTML = ""; 
    yukleniyor.style.display = "block";
    yukleniyor.innerHTML = "⚽ Süper Lig Verileri Hazırlanıyor...";

    fetch('futbol-getir.php')
        .then(res => res.text())
        .then(data => {
            yukleniyor.style.display = "none";
            icerik.innerHTML = data;
        })
        .catch(err => {
            yukleniyor.innerHTML = "❌ Veri çekilemedi!";
        });
}
function geziyiAcKapat() {
    var x = document.getElementById("gezi-icerik");
    if (x.style.display === "none") {
        x.style.display = "block"; // Kapalıysa aç
    } else {
        x.style.display = "none";  // Açıksa kapat
    }
}

// Alt butonlara basınca bilgileri getiren fonksiyon
function icerikGoster(yer) {
    var bilgiler = {
        'kale': {
            t: 'Niğde Kalesi',
            d: 'Şehrin en eski yapılarından biri olan kale, Selçuklu döneminden kalmadır.',
            l: 'https://www.google.com/maps/search/Niğde+Kalesi'
        },
        'manastir': {
            t: 'Gümüşler Manastırı',
            d: 'Kaya oyma kilisesi ve Gülen Meryem freski ile meşhurdur.',
            l: 'https://www.google.com/maps/search/Gümüşler+Manastırı'
        },
        'roma': {
            t: 'Roma Havuzu',
            d: 'Antik Roma döneminden kalan su toplama havuzudur, suyu hala pırıl pırıldır.',
            l: 'https://www.google.com/maps/search/Roma+Havuzu+Niğde'
        }
    };

    document.getElementById("baslik").innerText = bilgiler[yer].t;
    document.getElementById("aciklama").innerText = bilgiler[yer].d;
    document.getElementById("harita-link").href = bilgiler[yer].l;
    document.getElementById("bilgi-paneli").style.display = "block";
}
// Lezzet menüsünü açıp kapatan fonksiyon
function lezzetAcKapat() {
    var y = document.getElementById("lezzet-icerik");
    y.style.display = (y.style.display === "none") ? "block" : "none";
}

// Lezzet verileri
const lezzetVerileri = {
    'tava': {
        t: 'Niğde Tavası',
        d: 'Kuzu eti, kuyruk yağı, domates ve biberin fırında ağır ağır pişmesiyle yapılır. Niğde’nin en meşhur ana yemeğidir.',
        l: 'https://www.google.com/maps/search/niğde+tavası+yenecek+yerler'
    },
    'gazoz': {
        t: 'Niğde Gazozu',
        d: '1962 yılından beri değişmeyen formülü ve ahududu aromasıyla Türkiye’nin en sevilen yerel gazozudur.',
        l: 'https://www.google.com/maps/search/niğde+gazozu+satış+noktaları'
    },
    'elma': {
        t: 'Niğde Elması',
        d: 'Niğde’nin bereketli topraklarında yetişen, sert, sulu ve kendine has aroması olan dünyaca ünlü elmalardır.',
        l: 'https://www.google.com/maps/search/niğde+elma+bahçeleri'
    }
};

function lezzetGoster(id) {
    const veri = lezzetVerileri[id];
    document.getElementById("lezzet-baslik").innerText = veri.t;
    document.getElementById("lezzet-tanim").innerText = veri.d;
    document.getElementById("lezzet-harita").href = veri.l;
    document.getElementById("lezzet-bilgi").style.display = "block";
}
function saatiBaslat() {
    const simdi = new Date();
    const s = String(simdi.getHours()).padStart(2, '0');
    const d = String(simdi.getMinutes()).padStart(2, '0');
    const sn = String(simdi.getSeconds()).padStart(2, '0');
    
    // Saat:Dakika:Saniye formatında yazdırıyoruz
    document.getElementById('dijital-saat').textContent = s + ":" + d + ":" + sn;
}

function otobusDetayAc(baslik, hamMetin) {
    // 1. Panelleri ayarla
    document.getElementById('otobus-panel').style.display = 'none';
    document.getElementById('detay-ekrani').style.display = 'block';

    // 2. Saatleri otomatik bul ve kutula (Regex kullanarak)
    // Bu kısım 6:59 veya 12:05 gibi tüm saatleri bulur ve span içine alır
    let kutulanmisMetin = hamMetin.replace(/(\d{1,2}:\d{2})/g, '<span class="saat-kutusu">$1</span>');
    
    // 3. Tire işaretlerini (–) temizle veya güzelleştir
    kutulanmisMetin = kutulanmisMetin.replace(/ – /g, ' ');

    // 4. İçeriği bas
    document.getElementById('detay-icerik').innerHTML = `<h2>${baslik}</h2>` + kutulanmisMetin;
}
