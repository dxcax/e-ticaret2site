# 🛡️ Web Security Lab: Vulnerability & Mitigation Practices

Bu proje, temel web güvenliği zafiyetlerini (Vulnerabilities) anlamak ve bu zafiyetlere karşı güvenli kodlama (Secure Coding) pratiklerini uygulamak amacıyla geliştirilmiş bir e-ticaret web simülasyonudur.

Fırat Üniversitesi Dijital Adli Bilişim Mühendisliği web güvenliği çalışmaları kapsamında hazırlanmıştır. Proje, aynı yapının hem **zafiyetli (unsecure)** hem de **güvenli (secure)** versiyonlarını yan yana inceleme imkanı sunar.

## 🚀 Teknolojiler
- **Backend:** PHP, MySQL (MySQLi ve PDO)
- **Frontend:** HTML5, CSS3, Vanilla JavaScript
- **Veritabanı:** XAMPP (MariaDB)

## 🎯 İncelenen Zafiyetler ve Çözümleri

Bu projede toplam 5 adet güvenlik zafiyeti kasıtlı olarak oluşturulmuş ve ardından kod seviyesinde yamalanmıştır:

| # | Zafiyet Türü | Hedef Alan | Güvenli Çözüm (Mitigation) |
|---|---|---|---|
| 1 | **SQL Injection (Login Bypass)** | Admin Giriş Formu | PDO Prepared Statements (Parametrik Sorgular) |
| 2 | **SQL Injection (Data Dump)** | Ürün Arama Kutusu | PDO Prepared Statements |
| 3 | **Cross-Site Scripting (Reflected XSS)** | Ürün Arama Kutusu | Output Encoding (`htmlspecialchars()`) |
| 4 | **Cross-Site Scripting (Stored XSS)** | İletişim / Mesaj Formu | Kayıt ve gösterim anında `htmlspecialchars()` |
| 5 | **HTML Injection** | İletişim / Mesaj Formu | Output Encoding (`nl2br()` & `htmlspecialchars()`) |

## 📁 Proje Mimarisi

Sistemdeki her bir fonksiyon, karşılaştırmalı analiz yapılabilmesi için iki farklı dosya yapısıyla kurgulanmıştır:

- `unsecure*.php/html`: Zafiyet barındıran, filtreleme içermeyen güvensiz kod blokları.
- `secure*.php/html`: PDO ve veri sanitizasyon (sanitization) işlemleri kullanılarak yamalanmış güvenli kod blokları.

## 🛠️ Kurulum ve Çalıştırma
1. Projeyi bilgisayarınıza klonlayın.
2. Klasörü XAMPP `htdocs` dizininin içine (veya yerel sunucunuza) taşıyın.
3. XAMPP Control Panel üzerinden **Apache** ve **MySQL** servislerini başlatın.
4. `http://localhost/phpmyadmin` adresine giderek `eticaret` adında bir veritabanı oluşturun.
5. Proje dizinindeki `database.sql` dosyasını bu veritabanına içe aktarın (import).
6. Tarayıcınızda `http://localhost/proje-klasor-adi/anasayfa.html` adresine giderek projeyi çalıştırın.

## 👨‍💻 Geliştirici
**Yusuf Emir Şahin**  
*Fırat Üniversitesi - Dijital Adli Bilişim Mühendisliği*
