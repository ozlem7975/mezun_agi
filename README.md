# Mezun Bilgi ve Kariyer Ağı

Bu proje Dicle Üniversitesi Ergani MYO 2026-2027 Güz Dönemi İnternet Programcılığı 2 dersi kapsamında gerçekleştirilmiştir.

Mezun öğrencilerin çalıştıkları kurumları paylaşabildiği ve staj ilanı açabildiği PHP/MySQL portalı.

- **Üniversite:** T.C. Dicle Üniversitesi - Ergani Meslek Yüksekokulu
- **Program / Ders:** Bilgisayar Programcılığı - İnternet Programcılığı II
- **Öğrenci:** Özlem Şakar - 257040009
- **Proje kategorisi:** Eğitim ve Okul Yönetimi

![Panel](ekran_goruntuleri/panel.png)

## İçindekiler

1. [Canlı Demo](#canlı-demo)
2. [Özellikler](#özellikler)
3. [Değerlendirme Kriterlerinin Karşılanması](#değerlendirme-kriterlerinin-karşılanması)
4. [Kullanılan Teknolojiler](#kullanılan-teknolojiler)
5. [Kurulum](#kurulum)
6. [Veritabanı Tasarımı](#veritabanı-tasarımı)
7. [Roller ve Yetkiler](#roller-ve-yetkiler)
8. [Güvenlik](#güvenlik)
9. [Ekran Görüntüleri](#ekran-görüntüleri)
10. [Proje Yapısı](#proje-yapısı)

## Canlı Demo
Projenin canlı haline buradan ulaşabilirsiniz: [Mezun Ağı](http://mezunagi.nfy.fyi)

## Özellikler

- Kayıt olma, giriş ve çıkış (oturum tabanlı)
- İki rol: **Admin** ve **Mezun**
- **Kurumlar:** listeleme, arama, ekleme (herkes); düzenleme ve silme (admin)
- **Staj ilanları:** listeleme, arama, kuruma göre filtreleme, ilan açma; mezun sadece kendi ilanını düzenler ve siler, admin hepsini yönetir
- **Profilim:** bölüm, mezuniyet yılı, çalıştığı kurum ve pozisyon
- **Mezunlar:** tüm mezun profillerinin kurum bilgisiyle listesi, arama ve filtreleme
- **Kullanıcı yönetimi (admin):** rol değiştirme ve kullanıcı silme

## Değerlendirme Kriterlerinin Karşılanması

| Kriter | Nasıl karşılandı | İlgili dosyalar |
|---|---|---|
| 1. Veritabanı tasarımı (PDO) | 4 ilişkili tablo, foreign key'ler, PDO ile bağlantı | `veritabani/mezun_agi.sql`, `config/db.php` |
| 2. Oturum ve yetkilendirme | Session ile giriş/çıkış, `password_hash()`, `admin` ve `mezun` rolleri | `giris.php`, `kayit.php`, `cikis.php`, `config/auth.php` |
| 3. Tam CRUD | Kurumlar ve staj ilanlarında ekleme, listeleme/filtreleme, güncelleme, silme | `kurumlar.php`, `kurum_form.php`, `kurum_sil.php`, `ilanlar.php`, `ilan_form.php`, `ilan_sil.php` |
| 4. Güvenlik ve veri doğrulama | Prepared Statements, `htmlspecialchars()`, sunucu tarafı form doğrulama | Tüm PHP dosyaları |
| 5. GitHub teslimi | Kaynak kod, `.sql` dosyası, kurulum adımları ve ekran görüntüleri bu README'de | Bu depo |

## Kullanılan Teknolojiler

PHP, MySQL (PDO), HTML. Yerel sunucu olarak XAMPP kullanılmıştır.

## Kurulum

1. [XAMPP](https://www.apachefriends.org) kurun ve **Apache** ile **MySQL** servislerini başlatın.
2. Bu depoyu indirin ve klasörün adını `mezun_agi` yapıp `C:\xampp\htdocs\` içine koyun.
3. Tarayıcıda `http://localhost/phpmyadmin` adresini açın. **Yeni** bağlantısıyla `mezun_agi` adında boş bir veritabanı oluşturun (karşılaştırma: `utf8mb4_turkish_ci`). Sonra soldan `mezun_agi` veritabanına tıklayın, **İçe aktar** sekmesinden `veritabani/mezun_agi.sql` dosyasını seçip içe aktarın.
4. `config/db.php` dosyasındaki bağlantı bilgilerini kontrol edin. XAMPP varsayılanı: kullanıcı `root`, şifre boş.
5. Tarayıcıda `http://localhost/mezun_agi/kayit.php` adresinden bir hesap oluşturun.

### Admin hesabı oluşturma

Kayıt olan her hesap `mezun` rolüyle başlar. Bir hesabı admin yapmak için phpMyAdmin'de **SQL** sekmesinde şunu çalıştırın (e-postayı kendi hesabınızla değiştirin):

```sql
UPDATE kullanicilar SET rol = 'admin' WHERE eposta = 'kendi@eposta.com';
```

Sonra çıkış yapıp yeniden giriş yapın. Diğer kullanıcıların rolünü **Kullanıcı Yönetimi** sayfasından değiştirebilirsiniz.

## Veritabanı Tasarımı

Veritabanı adı: `mezun_agi` (MySQL / MariaDB, PDO ile bağlantı, karakter seti `utf8mb4`).

### İlişki Diyagramı

```mermaid
erDiagram
    kullanicilar {
        int id PK
        varchar eposta UK
        varchar ad_soyad
        varchar sifre "password_hash"
        enum rol "admin veya mezun"
        timestamp olusturma_tarihi
    }
    kurumlar {
        int id PK
        varchar kurum_adi
        varchar sektor
        varchar sehir
        varchar web_sitesi
    }
    mezun_profilleri {
        int id PK
        int kullanici_id FK
        int kurum_id FK
        varchar bolum
        year mezuniyet_yili
        varchar pozisyon
    }
    staj_ilanlari {
        int id PK
        int kullanici_id FK
        int kurum_id FK
        varchar baslik
        text aciklama
        date son_basvuru
        timestamp olusturma_tarihi
    }
    kullanicilar ||--o| mezun_profilleri : sahip
    kurumlar |o--o{ mezun_profilleri : calisanlari
    kullanicilar ||--o{ staj_ilanlari : acar
    kurumlar ||--o{ staj_ilanlari : icerir
```

*PK: birincil anahtar, FK: yabancı anahtar, UK: benzersiz (UNIQUE).*

### Tablolar

**kullanicilar**: giriş bilgileri ve rol

| Alan | Tip | Açıklama |
|---|---|---|
| id | INT, PK, AUTO_INCREMENT | Kullanıcı numarası |
| ad_soyad | VARCHAR(100) | Ad soyad |
| eposta | VARCHAR(150), UNIQUE | Giriş e-postası |
| sifre | VARCHAR(255) | `password_hash()` çıktısı |
| rol | ENUM('admin','mezun') | Yetki rolü, varsayılan `mezun` |
| olusturma_tarihi | TIMESTAMP | Kayıt zamanı |

**kurumlar**: şirket ve kurum bilgileri

| Alan | Tip | Açıklama |
|---|---|---|
| id | INT, PK, AUTO_INCREMENT | Kurum numarası |
| kurum_adi | VARCHAR(150) | Kurum adı |
| sektor | VARCHAR(100) | Sektör |
| sehir | VARCHAR(80) | Şehir |
| web_sitesi | VARCHAR(200) | Web adresi |

**mezun_profilleri**: mezunun bölüm, yıl, kurum ve pozisyon bilgisi

| Alan | Tip | Açıklama |
|---|---|---|
| id | INT, PK, AUTO_INCREMENT | Profil numarası |
| kullanici_id | INT, FK, UNIQUE | `kullanicilar.id` (her kullanıcının tek profili) |
| kurum_id | INT, FK, NULL olabilir | `kurumlar.id` (çalıştığı kurum) |
| bolum | VARCHAR(100) | Bölüm |
| mezuniyet_yili | YEAR | Mezuniyet yılı |
| pozisyon | VARCHAR(100) | Pozisyon |

**staj_ilanlari**: kurumlar için açılan staj ilanları

| Alan | Tip | Açıklama |
|---|---|---|
| id | INT, PK, AUTO_INCREMENT | İlan numarası |
| kullanici_id | INT, FK | `kullanicilar.id` (ilanı açan) |
| kurum_id | INT, FK | `kurumlar.id` (ilanın kurumu) |
| baslik | VARCHAR(150) | İlan başlığı |
| aciklama | TEXT | İlan açıklaması |
| son_basvuru | DATE | Son başvuru tarihi |
| olusturma_tarihi | TIMESTAMP | Oluşturulma zamanı |

### İlişkiler

| İlişki | Tür | Silme davranışı |
|---|---|---|
| kullanicilar → mezun_profilleri | 1 - 1 | Kullanıcı silinince profili de silinir (CASCADE) |
| kurumlar → mezun_profilleri | 1 - N | Kurum silinince profildeki kurum boşalır (SET NULL) |
| kullanicilar → staj_ilanlari | 1 - N | Kullanıcı silinince ilanları da silinir (CASCADE) |
| kurumlar → staj_ilanlari | 1 - N | Kurum silinince ilanları da silinir (CASCADE) |

## Roller ve Yetkiler

| İşlem | Mezun | Admin |
|---|---|---|
| Kayıt olma, giriş, çıkış | Evet | Evet |
| Profilini düzenleme | Evet | Evet |
| Mezunları ve kurumları görme | Evet | Evet |
| Kurum ekleme | Evet | Evet |
| Kurum düzenleme ve silme | Hayır | Evet |
| İlan açma | Evet | Evet |
| İlan düzenleme ve silme | Sadece kendi ilanı | Tüm ilanlar |
| Kullanıcı yönetimi (rol değiştirme, silme) | Hayır | Evet |

Giriş yapmamış kullanıcılar sadece kayıt ve giriş sayfalarını görebilir.

## Güvenlik

| Konu | Uygulama |
|---|---|
| SQL Injection | Tüm sorgularda PDO Prepared Statements, `ATTR_EMULATE_PREPARES => false` |
| XSS | Ekrana basılan tüm veriler `htmlspecialchars()` ile |
| Form doğrulama | Uzunluk, e-posta, URL, tarih ve yıl kontrolleri sunucu tarafında |
| Şifre güvenliği | `password_hash()` ile saklama, `password_verify()` ile doğrulama |
| Oturum güvenliği | Girişte `session_regenerate_id(true)` |
| Yetkilendirme | Rol ve sahiplik kontrolü sunucu tarafında (`config/auth.php`) |
| Silme işlemleri | Sadece POST isteğiyle ve onay penceresiyle |

## Ekran Görüntüleri

### Giriş
![Giriş](ekran_goruntuleri/giris.png)

### Panel
![Panel](ekran_goruntuleri/panel.png)

### Kurumlar
![Kurumlar](ekran_goruntuleri/kurumlar.png)

### Staj İlanları
![Staj İlanları](ekran_goruntuleri/ilanlar.png)

### Mezunlar
![Mezunlar](ekran_goruntuleri/mezunlar.png)

## Proje Yapısı

```
mezun_agi/
├── config/
│   ├── auth.php
│   └── db.php
├── ekran_goruntuleri/
├── veritabani/
│   └── mezun_agi.sql
├── cikis.php
├── giris.php
├── ilan_form.php
├── ilan_sil.php
├── ilanlar.php
├── kayit.php
├── kullanicilar.php
├── kurum_form.php
├── kurum_sil.php
├── kurumlar.php
├── mezunlar.php
├── panel.php
└── profil.php
```
