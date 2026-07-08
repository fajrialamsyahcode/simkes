# SIMKES — Design System

Panduan desain untuk project Laravel SIMKES berdasarkan logo **UPT RSUD Andi Makkasau / Dinas Kesehatan Kota Parepare**.

---

## Palette Warna

### Warna Utama (dari logo)

| Nama | Hex | Diambil dari |
|---|---|---|
| Oranye Utama | `#F47920` | Lingkaran latar logo |
| Merah Aksen | `#E8303A` | Tanda plus merah logo |
| Hijau | `#2EA84F` | Garis hijau logo |
| Kuning | `#F5C800` | Garis kuning logo |
| Biru | `#1E6DB7` | Garis biru logo |

### Warna Pendukung (versi muda)

| Nama | Hex | Pasangan dengan |
|---|---|---|
| Oranye Muda | `#FFF3E8` | Oranye `#F47920` |
| Merah Muda | `#FFEAEA` | Merah `#E8303A` |
| Hijau Muda | `#E8F7EC` | Hijau `#2EA84F` |
| Kuning Muda | `#FFFAE0` | Kuning `#F5C800` |
| Biru Muda | `#E6F0FA` | Biru `#1E6DB7` |

### Warna Netral

| Nama | Hex | Fungsi |
|---|---|---|
| Hitam Teks | `#1A1A1A` | Heading, judul |
| Abu Teks | `#5C5C5C` | Body text, label form |
| Border | `#E0E0E0` | Garis tabel, card border |
| Background | `#F5F5F5` | Background halaman |
| Putih | `#FFFFFF` | Card, modal, form |

---

## Penggunaan Warna per Komponen

### Navbar & Header
```css
background-color: #F47920;   /* Oranye utama */
color: #FFFFFF;
border-bottom: 2px solid #D4620F;
```

### Tombol Utama (Primary Button)
```css
background-color: #F47920;
color: #FFFFFF;
border: none;
border-radius: 8px;
```
```css
/* Hover */
background-color: #D4620F;
```

### Tombol Sekunder
```css
background-color: #FFFFFF;
color: #F47920;
border: 1.5px solid #F47920;
border-radius: 8px;
```

### Card
```css
background-color: #FFFFFF;
border: 0.5px solid #E0E0E0;
border-radius: 12px;
padding: 1.25rem;
```

---

## Status Badge / Label

Digunakan di hasil pemeriksaan, antrian, dan status dokumen.

| Status | Background | Teks | Contoh Penggunaan |
|---|---|---|---|
| Negatif / Sehat / Lulus | `#E8F7EC` | `#1B6B38` | Hasil narkoba negatif |
| Positif / Tidak Sehat | `#FFEAEA` | `#A01E1E` | Hasil narkoba positif |
| Menunggu / Proses | `#FFFAE0` | `#7A5800` | Menunggu pemeriksaan |
| Info / Dalam Proses | `#E6F0FA` | `#0D3F7A` | Dokumen sedang diproses |
| Nonaktif / Dibatalkan | `#F5F5F5` | `#5C5C5C` | Data tidak aktif |

### Contoh class CSS

```css
.badge-negatif {
  background-color: #E8F7EC;
  color: #1B6B38;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 500;
}

.badge-positif {
  background-color: #FFEAEA;
  color: #A01E1E;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 500;
}

.badge-proses {
  background-color: #FFFAE0;
  color: #7A5800;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 500;
}
```

---

## Tipografi

```css
/* Font utama — pakai Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap');

body {
  font-family: 'Inter', sans-serif;
  font-size: 14px;
  color: #1A1A1A;
  line-height: 1.6;
}
```

| Elemen | Size | Weight | Warna |
|---|---|---|---|
| H1 — Judul halaman | 24px | 600 | `#1A1A1A` |
| H2 — Sub judul | 20px | 600 | `#1A1A1A` |
| H3 — Card title | 16px | 500 | `#1A1A1A` |
| Body | 14px | 400 | `#1A1A1A` |
| Label form | 13px | 500 | `#5C5C5C` |
| Keterangan kecil | 12px | 400 | `#5C5C5C` |

---

## Sidebar / Navigasi

```css
.sidebar {
  background-color: #1A1A1A;   /* Sidebar gelap */
  color: #FFFFFF;
  width: 240px;
}

.sidebar .menu-item {
  color: #B0B0B0;
  padding: 10px 16px;
  border-radius: 8px;
}

.sidebar .menu-item:hover,
.sidebar .menu-item.active {
  background-color: #F47920;
  color: #FFFFFF;
}

.sidebar .menu-icon {
  color: inherit;
  margin-right: 10px;
}
```

---

## Form Input

```css
.form-control {
  border: 1px solid #E0E0E0;
  border-radius: 8px;
  padding: 10px 12px;
  font-size: 14px;
  color: #1A1A1A;
  background-color: #FFFFFF;
}

.form-control:focus {
  outline: none;
  border-color: #F47920;
  box-shadow: 0 0 0 3px rgba(244, 121, 32, 0.15);
}

.form-label {
  font-size: 13px;
  font-weight: 500;
  color: #5C5C5C;
  margin-bottom: 6px;
}
```

---

## Tabel Data

```css
.table th {
  background-color: #FFF3E8;   /* Oranye muda */
  color: #7A3500;
  font-size: 13px;
  font-weight: 600;
  padding: 10px 14px;
  border-bottom: 2px solid #F47920;
}

.table td {
  padding: 10px 14px;
  font-size: 13px;
  color: #1A1A1A;
  border-bottom: 0.5px solid #E0E0E0;
}

.table tr:hover td {
  background-color: #FFF3E8;
}
```

---

## Variabel CSS (Taruh di `app.css` atau `variables.css`)

```css
:root {
  /* Warna utama */
  --color-primary:       #F47920;
  --color-primary-dark:  #D4620F;
  --color-primary-light: #FFF3E8;

  /* Warna aksen */
  --color-danger:        #E8303A;
  --color-danger-light:  #FFEAEA;

  --color-success:       #2EA84F;
  --color-success-light: #E8F7EC;

  --color-warning:       #F5C800;
  --color-warning-light: #FFFAE0;

  --color-info:          #1E6DB7;
  --color-info-light:    #E6F0FA;

  /* Netral */
  --color-text-primary:   #1A1A1A;
  --color-text-secondary: #5C5C5C;
  --color-border:         #E0E0E0;
  --color-bg:             #F5F5F5;
  --color-white:          #FFFFFF;

  /* Radius */
  --radius-sm: 6px;
  --radius-md: 8px;
  --radius-lg: 12px;
  --radius-pill: 20px;

  /* Transisi */
  --transition: 0.2s ease;
}
```

---

## Cara Pakai di Blade / Tailwind

### Jika pakai Tailwind CSS, tambahkan ke `tailwind.config.js`:

```js
module.exports = {
  theme: {
    extend: {
      colors: {
        primary:   { DEFAULT: '#F47920', dark: '#D4620F', light: '#FFF3E8' },
        danger:    { DEFAULT: '#E8303A', light: '#FFEAEA' },
        success:   { DEFAULT: '#2EA84F', light: '#E8F7EC' },
        warning:   { DEFAULT: '#F5C800', light: '#FFFAE0' },
        info:      { DEFAULT: '#1E6DB7', light: '#E6F0FA' },
        netral:    { DEFAULT: '#5C5C5C', bg: '#F5F5F5', border: '#E0E0E0' },
      },
      fontFamily: {
        sans: ['Inter', 'sans-serif'],
      },
    },
  },
}
```

### Contoh penggunaan di Blade:

```html
<!-- Tombol utama -->
<button class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-primary-dark transition">
  Daftar Sekarang
</button>

<!-- Badge status -->
<span class="bg-success-light text-success text-xs font-medium px-3 py-1 rounded-full">
  Negatif
</span>

<!-- Badge positif -->
<span class="bg-danger-light text-danger text-xs font-medium px-3 py-1 rounded-full">
  Positif
</span>

<!-- Badge proses -->
<span class="bg-warning-light text-warning text-xs font-medium px-3 py-1 rounded-full">
  Menunggu
</span>
```

---

## Panduan Umum Desain

- **Warna dominan** halaman adalah putih `#FFFFFF` dan abu muda `#F5F5F5`
- **Oranye `#F47920`** hanya untuk navbar, tombol utama, dan aksen penting — jangan terlalu banyak dipakai agar tidak lelah di mata
- **Merah** hanya untuk kondisi berbahaya / hasil positif narkoba / error
- **Hijau** hanya untuk kondisi sehat / negatif / sukses
- **Kuning** untuk status menunggu atau proses
- **Biru** untuk informasi, link, dan elemen informatif
- Gunakan **bayangan tipis** `box-shadow: 0 2px 8px rgba(0,0,0,0.08)` pada card agar terasa ringan
- Semua sudut komponen menggunakan `border-radius: 8px` (md) atau `12px` (lg)
- Hindari terlalu banyak warna dalam satu halaman — maksimal 3 warna dominan per tampilan
