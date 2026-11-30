# Kitaplık Yönetimi — PHP & SQLite

PHP 8.x, PDO ve SQLite kullanılarak hazırlanmış ilişkisel kitap katalog uygulaması.

## Veritabanı yapısı
- `books`: 100 kitap kaydı bulunan ana varlık tablosu.
- `authors`: yazarlar.
- `publishers`: yayınevleri.
- `categories`: kitap kategorileri.

`books` tablosu diğer üç tabloya foreign key ile bağlıdır. Listeleme ekranı JOIN sorgusu kullanır.

## Özellikler
- Kitap listeleme ve çok alanlı arama (kitap adı, yazar, yayınevi, kategori, ISBN)
- Kitap ekleme, güncelleme ve silme
- İlişkili tablolardan gelen yazar/yayınevi/kategori seçimleri
- Parametreli PDO sorguları ve HTML çıktı kaçışlama

## Çalıştırma (Windows / VS Code)
1. PHP 8.x ve `pdo_sqlite` eklentisinin kurulu/etkin olduğundan emin olun.
2. Klasörü VS Code ile açın.
3. Terminalde `php -m` komutuyla `pdo_sqlite` satırını doğrulayın.
4. `baslat.bat` dosyasını çalıştırın veya terminalde `php -S localhost:8000` yazın.
5. Tarayıcıda http://localhost:8000 adresini açın.

Veritabanı dosyası `kutuphane.db` proje klasöründedir; ayrıca kurulum/seed komutu gerekmez.
