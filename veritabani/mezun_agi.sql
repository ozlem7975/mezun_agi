-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 08 Ara 2026, 12:17:47
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `mezun_agi`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `kullanicilar`
--

CREATE TABLE `kullanicilar` (
  `id` int(11) NOT NULL,
  `ad_soyad` varchar(100) NOT NULL,
  `eposta` varchar(150) NOT NULL,
  `sifre` varchar(255) NOT NULL,
  `rol` enum('admin','mezun') NOT NULL DEFAULT 'mezun',
  `olusturma_tarihi` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

--
-- Tablo döküm verisi `kullanicilar`
--

INSERT INTO `kullanicilar` (`id`, `ad_soyad`, `eposta`, `sifre`, `rol`, `olusturma_tarihi`) VALUES
(1, 'Özlem Şakar', 'ozlemm7975@gmail.com', '$2y$10$f/BChCkMXxvdNQEEyVCKu.4jv4eY0q/SkFlpnti2d8jHmIi893pci', 'admin', '2026-12-08 09:41:40'),
(2, 'melek şakar', 'melek777@gmail.com', '$2y$10$mnFy2qhQFlE5lfG19Oy6POZQ0Cy9rOgqUN3m1q0gdm9k9u2h8Nxl6', 'mezun', '2026-12-08 09:42:30');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `kurumlar`
--

CREATE TABLE `kurumlar` (
  `id` int(11) NOT NULL,
  `kurum_adi` varchar(150) NOT NULL,
  `sektor` varchar(100) DEFAULT NULL,
  `sehir` varchar(80) DEFAULT NULL,
  `web_sitesi` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

--
-- Tablo döküm verisi `kurumlar`
--

INSERT INTO `kurumlar` (`id`, `kurum_adi`, `sektor`, `sehir`, `web_sitesi`) VALUES
(1, 'Dicle elektrik', 'Enerji', 'Diyarbakır', 'https://example.com'),
(2, 'ABC Yazılım', 'sektör Yazılım', 'Elazığ', NULL);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `mezun_profilleri`
--

CREATE TABLE `mezun_profilleri` (
  `id` int(11) NOT NULL,
  `kullanici_id` int(11) NOT NULL,
  `kurum_id` int(11) DEFAULT NULL,
  `bolum` varchar(100) DEFAULT NULL,
  `mezuniyet_yili` year(4) DEFAULT NULL,
  `pozisyon` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

--
-- Tablo döküm verisi `mezun_profilleri`
--

INSERT INTO `mezun_profilleri` (`id`, `kullanici_id`, `kurum_id`, `bolum`, `mezuniyet_yili`, `pozisyon`) VALUES
(1, 1, 2, 'Bilgisayar Programcılığı', '2024', 'Web Geliştirici'),
(2, 2, 2, 'inşaat mühendisi', '2025', 'Yazılım Uzmanı');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `staj_ilanlari`
--

CREATE TABLE `staj_ilanlari` (
  `id` int(11) NOT NULL,
  `kullanici_id` int(11) NOT NULL,
  `kurum_id` int(11) NOT NULL,
  `baslik` varchar(150) NOT NULL,
  `aciklama` text NOT NULL,
  `son_basvuru` date DEFAULT NULL,
  `olusturma_tarihi` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

--
-- Tablo döküm verisi `staj_ilanlari`
--

INSERT INTO `staj_ilanlari` (`id`, `kullanici_id`, `kurum_id`, `baslik`, `aciklama`, `son_basvuru`, `olusturma_tarihi`) VALUES
(3, 1, 2, 'Web Geliştirme Stajyeri', 'yazılım teknikeri', '2026-12-30', '2026-12-08 09:53:06'),
(4, 1, 1, 'elektrik Teknikeri Stajyeri', 'elektrik elekronik mühendisi', '2026-12-30', '2026-12-08 09:54:44');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `kullanicilar`
--
ALTER TABLE `kullanicilar`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `eposta` (`eposta`);

--
-- Tablo için indeksler `kurumlar`
--
ALTER TABLE `kurumlar`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `mezun_profilleri`
--
ALTER TABLE `mezun_profilleri`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kullanici_id` (`kullanici_id`),
  ADD KEY `kurum_id` (`kurum_id`);

--
-- Tablo için indeksler `staj_ilanlari`
--
ALTER TABLE `staj_ilanlari`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kullanici_id` (`kullanici_id`),
  ADD KEY `kurum_id` (`kurum_id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `kullanicilar`
--
ALTER TABLE `kullanicilar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `kurumlar`
--
ALTER TABLE `kurumlar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `mezun_profilleri`
--
ALTER TABLE `mezun_profilleri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `staj_ilanlari`
--
ALTER TABLE `staj_ilanlari`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `mezun_profilleri`
--
ALTER TABLE `mezun_profilleri`
  ADD CONSTRAINT `mezun_profilleri_ibfk_1` FOREIGN KEY (`kullanici_id`) REFERENCES `kullanicilar` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `mezun_profilleri_ibfk_2` FOREIGN KEY (`kurum_id`) REFERENCES `kurumlar` (`id`) ON DELETE SET NULL;

--
-- Tablo kısıtlamaları `staj_ilanlari`
--
ALTER TABLE `staj_ilanlari`
  ADD CONSTRAINT `staj_ilanlari_ibfk_1` FOREIGN KEY (`kullanici_id`) REFERENCES `kullanicilar` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `staj_ilanlari_ibfk_2` FOREIGN KEY (`kurum_id`) REFERENCES `kurumlar` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
