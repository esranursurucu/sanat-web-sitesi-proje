# 🎨 Pastel Sanat — Sanat Galerisi ve Biyografi Web Sitesi

Ünlü tabloları kart tabanlı galeri düzeniyle sergileyen, ressamların biyografilerini ve sanat eserlerinin hikâyelerini pastel pembe-mor tonlarda sunan statik web tasarım projesidir.

![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=flat&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=flat&logo=css3&logoColor=white)
![Status](https://img.shields.io/badge/Durum-Tamamlandı-ff99cc?style=flat)

## ✨ Öne Çıkan Özellikler

- **Modern Galeri Düzeni:** Ana sayfada 8 ikonik eseri **CSS Grid** ile dinamik olarak sıralayan ve hover animasyonlu kart tasarımı.
- **Tutarlı Sayfa Mimarisi:** Tüm sayfalarda ortak **Flexbox** üst bilgi (`header`), yan menü (`nav`) ve alt bilgi (`footer`) yerleşimi.
- **Eser ve Sanatçı Detay Sayfaları:** Galeri ve yan menü üzerinden doğrudan ulaşılabilen biyografi (`sayfa2.html`) ve tablo inceleme (`sayfa3.html`) sayfaları.
- **Pastel Tema ve Tipografi:** Özel arka plan görseli, pembe-mor renk paleti, metin gölgelendirme (`text-shadow`) ve **Google Fonts** (`Cinzel`, `Playfair Display`) entegrasyonu.

---

## 📂 Proje Yapısı

| Dosya | Açıklama |
| :--- | :--- |
| `sayfa1.html` | **Ana Sayfa** — 8 eserlik sanat galerisi, üst başlık ve kategorize yan menü |
| `sayfa2.html` | **Sanatçı Biyografisi** — Vincent van Gogh'un hayatı ve sanat üslubu |
| `sayfa3.html` | **Eser İncelemesi** — *Yıldızlı Gece* tablosunun tarihçesi ve analizi |
| `*.jpg / *.webp / *.png` | Sayfa arka planı, logo, menü ikonu ve sergilenen tablo görselleri |

---

## 🖼️ İçerik Kataloğu

### Ana Sayfa Galerisi
- **Yıldızlı Gece** *(Detay sayfası aktif)*
- **Mona Lisa**
- **Kaplumbağa Terbiyecisi**
- **Kafe Terasta Gece**
- **İnci Küpeli Kız**
- **Onbeş Ayçiçekli Vazo**
- **Otoportre**
- **Gece Mekan**

### Yan Menü Kategorileri
- **Ressamlar:** Vincent van Gogh *(aktif)*, Leonardo Da Vinci, Raffaello Sanzio, Salvador Dalí
- **Tablolar:** İnci Küpeli Kız, Yıldızlı Gece *(aktif)*, Belleğin Azmi
- **Kitaplar:** Sanatın Öyküsü, Çağdaş Sanatın Sahtekarlığı, Retrospektif

---

## 🛠️ Kullanılan Teknolojiler

- **HTML5:** Semantik yapı (`header`, `nav`, `main`, `article`, `footer`)
- **CSS3:** Flexbox sayfa yerleşimi, CSS Grid galeri, `transition` hover efektleri
- **Google Fonts:** Klasik sanat atmosferine uygun serif yazı tipleri

---

## ⚙️ Kurulum ve Çalıştırma

Proje tamamen statiktir; ek bir kurulum veya sunucu gerektirmez.

1. Repoyu bilgisayarınıza indirin:
   ```bash
   git clone [https://github.com/esranursurucu/sanat-web-sitesi-proje.git](https://github.com/esranursurucu/sanat-web-sitesi-proje.git)
   cd sanat-web-sitesi-proje
   ```
2. `sayfa1.html` dosyasını tarayıcınızda çift tıklayarak açın.

---

## 🚀 Gelecek Geliştirmeler

- `sayfa1.html` dosyasını `index.html` olarak adlandırıp **GitHub Pages** üzerinden canlı yayınlamak
- Ortak stilleri harici tek bir `style.css` dosyasında toplamak
- Menüdeki diğer ressam, tablo ve kitaplar için detay sayfalarını eklemek
- **Giriş Yap** butonu için kullanıcı giriş modalı oluşturmak
