# Yapı360 ERP

Yapı malzemeleri sektörüne yönelik web tabanlı stok, depo, cari, sipariş, irsaliye, fatura, tahsilat ve Excel yönetim sistemi.

## Projenin Amacı

İşletmelerin Excel dosyalarında dağınık şekilde tuttuğu ürün, müşteri, tedarikçi ve stok kayıtlarını merkezi bir veritabanında yönetmek amacıyla geliştirilmiştir.

Yapı360 ERP; stok takibinden sipariş yönetimine, ürün teslimatından faturalandırmaya ve tahsilat takibine kadar temel işletme süreçlerini tek bir platformda birleştirmeyi hedeflemektedir.

## Özellikler

### Ürün, Depo ve Stok Yönetimi
- Ürün kayıt, düzenleme ve arama
- Müşteri ve tedarikçi yönetimi
- Çoklu depo yönetimi
- Stok giriş ve çıkış işlemleri
- Depolar arası stok transferi
- Yetersiz stok kontrolü
- Kritik stok takibi
- Stok hareket geçmişi ve filtreleme

### Excel Veri Yönetimi
- Excel veri analizi ve temizleme
- Mükerrer ve hatalı kayıt kontrolü
- Veri doğrulama ve önizleme
- Onaylı Excel veri aktarımı
- Excel raporlarının dışa aktarılması

### Sipariş ve İrsaliye Yönetimi
- Sipariş oluşturma ve listeleme
- Sipariş kalemlerinin yönetimi
- Siparişin depoyla ilişkilendirilmesi
- Siparişe bağlı irsaliye oluşturma
- Kısmi teslimat desteği
- İrsaliye üzerinden stok düşümü
- Teslimat durumunun takibi

### Fatura ve Tahsilat Yönetimi
- İrsaliyeden fatura oluşturma
- Fatura kalemleri ve tutar hesaplama
- KDV ve genel toplam hesaplama
- Cari hesap hareketlerinin oluşturulması
- Nakit ve diğer tahsilat işlemleri
- Fatura ödeme durumunun takibi
- Kalan borç tutarının hesaplanması

### Çek Yönetimi
- Çek kaydı oluşturma
- Çek numarası ve vade takibi
- Portföydeki çeklerin takibi
- Tahsil edilen çeklerin işlenmesi
- Karşılıksız çek durumunun takibi
- Tahsilat ve cari hareketlerinin ilişkilendirilmesi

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

- Controller katmanı HTTP isteklerini yönetir.
- Service katmanı iş kurallarını ve işlem süreçlerini yürütür.
- Model katmanı veritabanı ilişkilerini yönetir.
- MySQL verileri kalıcı olarak saklar.
- Blade kullanıcı arayüzünü oluşturur.

Özellikle stok, fatura ve tahsilat işlemlerinde servis tabanlı yapı ve veritabanı transaction mekanizmaları kullanılmıştır.

## Temel İş Akışı

Sipariş → İrsaliye → Fatura → Tahsilat

1. Müşteri için sipariş oluşturulur.
2. Siparişe bağlı irsaliye hazırlanır.
3. İrsaliye kesinleştirildiğinde ilgili depodaki stok miktarı güncellenir.
4. İrsaliyeden fatura oluşturulur.
5. Fatura üzerinden tahsilat işlemleri gerçekleştirilir.
6. Tahsilat ve cari hesap hareketleri ilişkilendirilir.

Kısmi teslimat ve kısmi ödeme senaryoları desteklenmektedir. Fatura oluşturulması tek başına ikinci bir stok düşümüne neden olmaz.

## Veritabanı

Temel işletme tabloları:

- `uruns`: Ürün bilgileri
- `caris`: Müşteri ve tedarikçiler
- `depos`: Depo bilgileri
- `stoks`: Depo bazlı stok miktarları
- `stok_hareketleri`: Stok işlem geçmişi
- `siparis`: Sipariş kayıtları
- `siparis_kalemis`: Sipariş satırları
- `irsaliyes`: İrsaliye kayıtları
- `irsaliye_kalemis`: İrsaliye satırları
- `faturas`: Fatura kayıtları
- `fatura_kalemis`: Fatura satırları
- `tahsilatlar`: Tahsilat kayıtları
- `cekler`: Çek kayıtları
- `cari_hareketleri`: Cari borç ve alacak hareketleri

## Veri Güvenliği ve İş Kuralları

- Benzersiz ürün, cari ve depo kodları
- Sunucu taraflı veri doğrulama
- Veritabanı transaction kullanımı
- Stok işlemlerinde satır kilitleme
- Negatif stok oluşumunu engelleme
- Pasif kayıtlarla işlem yapılmasını engelleme
- Excel aktarımı öncesinde analiz ve kullanıcı onayı
- Tahsilat durumuna göre cari hareketi oluşturulması
- Hassas yapılandırma dosyalarının Git dışında tutulması

## Kurulum

### Gereksinimler

- PHP 8.3
- Composer
- MySQL
- Gerekli PHP uzantıları

### Kurulum Adımları

1. Projeyi klonlayın:

   ```bash
   git clone https://github.com/Emrekeyf/Yapi360-ERP.git
   cd Yapi360-ERP
   ```

2. Bağımlılıkları yükleyin:

   ```bash
   composer install
   ```

3. `.env.example` dosyasını `.env` olarak kopyalayın.

4. MySQL üzerinde bir veritabanı oluşturun.

5. `.env` dosyasındaki veritabanı bağlantı bilgilerini düzenleyin.

6. Uygulama anahtarını oluşturun:

   ```bash
   php artisan key:generate
   ```

7. Veritabanı migration işlemlerini çalıştırın:

   ```bash
   php artisan migrate
   ```

8. Uygulamayı başlatın:

   ```bash
   php artisan serve
   ```

Uygulama adresi: `http://127.0.0.1:8000`

## Uygulama Sayfaları

| Sayfa | Adres |
|---|---|
| Ürün Yönetimi | `/urunler` |
| Cari Yönetimi | `/cariler` |
| Depo Yönetimi | `/depolar` |
| Stok Yönetimi | `/stok` |
| Stok Hareketleri | `/stok/hareketler` |
| Excel Yönetimi | `/excel` |

Sipariş, irsaliye, fatura, tahsilat ve çek sayfalarının güncel adresleri Laravel route tanımları üzerinden belirlenmektedir.

## Test ve Proje Durumu

Projenin temel iş akışları yerel geliştirme ortamında manuel olarak test edilmiştir.

Test edilen başlıca senaryolar:

- Sipariş oluşturma ve teslimat
- Kısmi irsaliye oluşturma
- İrsaliye kesinleştirme ve stok düşümü
- İrsaliyeden fatura oluşturma
- Nakit tahsilat işlemi
- Çek oluşturma ve tahsilat durumları
- Karşılıksız çek senaryosu
- Cari hareketlerinin kontrolü

Otomatik test kapsamı henüz tamamlanmamıştır. Özellikle test veritabanı yapılandırması ve entegrasyon testleri üzerinde ek çalışma gerekmektedir.

## Gelecekte Yapılacak Geliştirmeler

- Kullanıcı giriş ve rol bazlı yetkilendirme sistemi
- Alış ve satın alma yönetimi
- Gelişmiş cari hesap raporları
- Yönetim paneli ve grafiksel raporlama
- Barkod entegrasyonu
- Kapsamlı otomatik testler
- Üretim ortamına dağıtım

## Önemli Notlar

Proje çalışan bir ERP prototipidir. Üretim ortamına alınmadan önce kimlik doğrulama, yetkilendirme, güvenlik kontrolleri ve kapsamlı test çalışmalarının tamamlanması gerekmektedir.

Gerçek işletme verileri, Excel kaynak dosyaları, SQL yedekleri ve erişim bilgileri bu depoda paylaşılmamaktadır.

## Geliştirici

**Emre Keyf**

- Yönetim Bilişim Sistemleri Lisans Mezunu
- Bilgisayar Mühendisliği Yüksek Lisans Öğrencisi
- GitHub: https://github.com/Emrekeyf

2026 - Yapı360 ERP