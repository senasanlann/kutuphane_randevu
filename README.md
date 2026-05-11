# Kutuphane Masa Rezervasyon Sistemi

Bu proje, kutuphane masalari icin basit bir rezervasyon sistemi sunar. Kullanici tarafinda masa, tarih, saat ve sure secilerek randevu olusturulabilir. Yonetici panelinde kayitlar goruntulenebilir, aranabilir, filtrelenebilir ve durumlari guncellenebilir.

## Ozellikler

- Masa rezervasyonu olusturma
- Masa doluluk kontrolu
- Gecmis randevulari localStorage uzerinden listeleme
- Randevu iptal etme
- Yonetici girisi
- Yonetici panelinde arama, filtreleme ve durum guncelleme
- MySQL veritabani ile rezervasyon kaydi

## Gereksinimler

- PHP 8 veya uzeri
- MySQL / MariaDB
- XAMPP veya benzeri yerel sunucu ortami

## Kurulum

1. Proje dosyalarini web sunucusunun kok dizinine kopyalayin.
2. MySQL uzerinde `library_db` adli bir veritabani olusturun.
3. `library_db.sql` dosyasini veritabanina ice aktarin.
4. `kaydet.php` icindeki veritabani bilgilerini kendi ortaminiza gore kontrol edin:

```php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "library_db";
$port = 3306;
```

5. Uygulamayi tarayicida acin:

```text
http://localhost/kutuphane_randevu/index.html
```

## Yonetici Girisi

Varsayilan yonetici bilgileri:

```text
Kullanici adi: admin
Sifre: admin123
```

Yonetici giris sayfasi:

```text
http://localhost/kutuphane_randevu/kayit.html
```

## Dosya Yapisi

```text
.
├── admin_login.php
├── admin_panel.php
├── index.html
├── kaydet.php
├── kayit.html
├── library_db.sql
├── style.css
└── README.md
```

## Telif Notu

Projeden belediye logosu ve telif riski tasiyabilecek hazir gorseller kaldirilmistir. Arayuzde harici gorsel dosyasi kullanilmaz; arka plan ve gorsel stil CSS ile olusturulur.

## Guvenlik Notu

Bu proje egitim ve yerel gelistirme amaclidir. Canli ortama alinmadan once yonetici girisi, parola saklama yontemi, oturum yonetimi ve form dogrulama mekanizmalari guclendirilmelidir.
