# Yapı360 ERP

Yapı malzemeleri sektörüne yönelik web tabanlı stok, depo, cari ve Excel yönetim sistemi.

## Projenin Amacı

İşletmelerin Excel dosyalarında dağınık şekilde tuttuğu ürün, müşteri, tedarikçi ve stok kayıtlarını merkezi bir veritabanında yönetmek amacıyla geliştirilmiştir.

## Özellikler

- Ürün kayıt, düzenleme ve arama
- Müşteri ve tedarikçi yönetimi
- Çoklu depo yönetimi
- Stok giriş ve çıkış işlemleri
- Depolar arası stok transferi
- Yetersiz stok kontrolü
- Kritik stok takibi
- Stok hareket geçmişi ve filtreleme
- Excel veri analizi ve temizleme
- Mükerrer ve hatalı kayıt kontrolü
- Onaylı Excel veri aktarımı
- Excel raporlarının dışa aktarılması

## Kullanılan Teknolojiler

| Teknoloji | Sürüm / Kullanım |
|---|---|
| PHP | 8.3 |
| Laravel | 12 |
| MySQL | 8.4 |
| Blade | Dinamik kullanıcı arayüzü |
| HTML ve CSS | Arayüz tasarımı |
| PhpSpreadsheet | 5.12 |
| Composer | Bağımlılık yönetimi |
| Laragon | Geliştirme ortamı |
| Git | Versiyon kontrolü |

## Sistem Mimarisi

Kullanıcı Arayüzü → Laravel Controller → Service → Model → MySQL

Proje MVC mimarisine uygun olarak geliştirilmiştir.
Stok ve Excel işlemlerinde servis tabanlı yapı kullanılmıştır.

## Veritabanı

Temel işletme tabloları:

- uruns: Ürün bilgileri
- caris: Müşteri ve tedarikçiler
- depos: Depo bilgileri
- stoks: Depo bazlı stok miktarları
- stok_hareketleri: Stok işlem geçmişi

## Veri Güvenliği ve İş Kuralları

- Benzersiz ürün, cari ve depo kodları
- Sunucu taraflı veri doğrulama
- Veritabanı transaction kullanımı
- Stok işlemlerinde satır kilitleme
- Negatif stok oluşumunu engelleme
- Pasif kayıtlarla işlem yapılmasını engelleme
- Excel aktarımı öncesinde analiz ve kullanıcı onayı
- Hassas yapılandırma dosyalarının Git dışında tutulması

## Kurulum

Gereksinimler: PHP 8.3, Composer, MySQL ve gerekli PHP uzantıları.

1. Projeyi klonlayın.
2. composer install komutunu çalıştırın.
3. .env.example dosyasını .env olarak kopyalayın.
4. MySQL veritabanını ve kullanıcı hesabını oluşturun.
5. .env dosyasındaki bağlantı bilgilerini düzenleyin.
6. php artisan key:generate komutunu çalıştırın.
7. php artisan migrate komutunu çalıştırın.
8. php artisan serve komutunu çalıştırın.

Uygulama adresi: http://localhost:8000

## Uygulama Sayfaları

| Sayfa | Adres |
|---|---|
| Ürün Yönetimi | /urunler |
| Cari Yönetimi | /cariler |
| Depo Yönetimi | /depolar |
| Stok Yönetimi | /stok |
| Stok Hareketleri | /stok/hareketler |
| Excel Yönetimi | /excel |

## Gelecekte Yapılacak Geliştirmeler

- Alış ve satış yönetimi
- Cari hesap ve ödeme takibi
- Kullanıcı giriş ve yetkilendirme sistemi
- Yönetim paneli ve grafiksel raporlama
- Barkod entegrasyonu
- Kapsamlı otomatik testler

## Proje Durumu

Proje çalışan bir ERP prototipidir.
Üretim ortamına alınmadan önce güvenlik, yetkilendirme ve kapsamlı test çalışmalarının tamamlanması gerekmektedir.

Gerçek işletme verileri, Excel kaynak dosyaları, SQL yedekleri ve erişim bilgileri bu depoda paylaşılmamaktadır.

## Geliştirici

Emre Keyf

- Yönetim Bilişim Sistemleri Lisans Mezunu
- Bilgisayar Mühendisliği Yüksek Lisans Öğrencisi
- GitHub: https://github.com/Emrekeyf

2026 - Yapı360 ERP
