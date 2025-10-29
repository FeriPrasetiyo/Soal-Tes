# 🧾 Point of Sales (POS) — CodeIgniter 4 Project

## 📌 Deskripsi

Aplikasi **Point of Sales (POS)** berbasis web menggunakan **CodeIgniter 4**.  
Dikembangkan untuk perusahaan retail dengan beberapa outlet.  
Mendukung fitur **promo dinamis**, transaksi per outlet, dan laporan penjualan lengkap.

---

## ⚙️ Fitur Utama

- Transaksi penjualan per outlet.
- Promo otomatis berdasarkan hari, jam, dan item tertentu.
- Master barang & promo dinamis.
- Laporan total penjualan per outlet.
- Detail transaksi & item per struk.

---

## 🧰 Teknologi

| Komponen   | Teknologi           |
| ---------- | ------------------- |
| Framework  | CodeIgniter 4.6.3   |
| Bahasa     | PHP 8.3             |
| Database   | MySQL 9.5           |
| Web Server | Apache (Homebrew)   |
| Frontend   | Bootstrap 5, jQuery |

---

## 🗃️ Struktur Database

Tabel utama:

- `masterbarang`
- `discountheader`
- `discountdetail`
- `transaksi_header`
- `transaksi_detail`
- `users`

---

## 👨‍💻 Instalasi

```bash
git clone https://github.com/username/ci4-pos.git
cd ci4-pos
composer install
cp env .env
```
