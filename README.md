# Mezun Bilgi ve Kariyer Ağı

Mezun öğrencilerin çalıştıkları kurumları paylaşabildiği ve staj ilanı açabildiği PHP/MySQL portalı.

- **Üniversite:** T.C. Dicle Üniversitesi - Ergani Meslek Yüksekokulu
- **Program / Ders:** Bilgisayar Programcılığı - İnternet Programcılığı II
- **Öğrenci:** Özlem Şakar - 257040009
- **Proje kategorisi:** Eğitim ve Okul Yönetimi

## Özellikler

- Kayıt olma, giriş ve çıkış (oturum tabanlı)
- İki rol: **Admin** ve **Mezun**
- **Kurumlar:** listeleme, arama, ekleme (herkes); düzenleme ve silme (admin)
- **Staj ilanları:** listeleme, arama, kuruma göre filtreleme, ilan açma; mezun sadece kendi ilanını düzenler ve siler, admin hepsini yönetir
- **Profilim:** bölüm, mezuniyet yılı, çalıştığı kurum ve pozisyon
- **Mezunlar:** tüm mezun profillerinin kurum bilgisiyle listesi, arama ve filtreleme
- **Kullanıcı yönetimi (admin):** rol değiştirme ve kullanıcı silme

## Kullanılan Teknolojiler

PHP, MySQL (PDO), HTML. Yerel sunucu olarak XAMPP kullanılmıştır.

## Kurulum

1. [XAMPP](https://www.apachefriends.org) kurun ve **Apache** ile **MySQL** servislerini başlatın.
2. Bu depoyu indirin ve klasörün adını `mezun_agi` yapıp `C:\xampp\htdocs\` içine koyun.
3. Tarayıcıda `http://localhost/phpmyadmin` adresini açın, **İçe aktar** sekmesinden `veritabani/mezun_agi.sql` dosyasını seçip içe aktarın. Bu işlem `mezun_agi` veritabanını ve tabloları oluşturur.
4. `config/db.php` dosyasındaki bağlantı bilgilerini kontrol edin. XAMPP varsayılanı: kullanıcı `root`, şifre boş.
5. Tarayıcıda `http://localhost/mezun_agi/kayit.php` adresinden bir hesap oluşturun.

### Admin hesabı oluşturma

Kayıt olan her hesap `mezun` rolüyle başlar. Bir hesabı admin yapmak için phpMyAdmin'de **SQL** sekmesinde şunu çalıştırın (e-postayı kendi hesabınızla değiştirin):

```sql
UPDATE kullanicilar SET rol = 'admin' WHERE eposta = 'kendi@eposta.com';
```

Sonra çıkış yapıp yeniden giriş yapın. Diğer kullanıcıların rolünü admin olarak **Kullanıcı Yönetimi** sayfasından değiştirebilirsiniz.

## Veritabanı Yapısı

| Tablo | Açıklama |
|---|---|
| `kullanicilar` | Giriş bilgileri ve rol |
| `kurumlar` | Şirket / kurum bilgileri |
| `mezun_profilleri` | Mezunun bölüm, yıl, kurum ve pozisyonu (`kullanicilar` ve `kurumlar` ile ilişkili) |
| `staj_ilanlari` | İlanı açan kullanıcı ve kurum ile ilişkili ilanlar |

İlişkiler (foreign key):
- `mezun_profilleri.kullanici_id` → `kullanicilar.id`
- `mezun_profilleri.kurum_id` → `kurumlar.id`
- `staj_ilanlari.kullanici_id` → `kullanicilar.id`
- `staj_ilanlari.kurum_id` → `kurumlar.id`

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