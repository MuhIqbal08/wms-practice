# WMS Practice — Enterprise Warehouse Management System

Implementasi **Enterprise Warehouse Management System (WMS)** berstandar industri riil menggunakan **PHP 8.4**, **Laravel**, **Tailwind CSS v4**, dan **Alpine.js** — lengkap dengan **Immutable Stock Ledger**, algoritma rotasi stok **FEFO/FIFO**, **Pessimistic Locking** untuk mencegah *race condition*, serta **RBAC dengan Segregation of Duties (SoD)**.

![PHP](https://img.shields.io/badge/PHP-8.4%2B-777BB4?style=flat-square&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-Framework%20%5E13.17-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-v4.0-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![PHPUnit](https://img.shields.io/badge/PHPUnit-12.5%20%7C%2035%20Tests%20Passing-22C55E?style=flat-square&logo=phpunit&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-1E2563?style=flat-square)

---

## 1. Fitur Utama & Alur Bisnis (Core Modules)

- **Multi-Warehouse & Location Hierarchy**
  Struktur lokasi bertingkat: `Warehouse` -> `Zone` (`RECEIVING`, `BULK_STORAGE`, `PICK_FACE`, `QUARANTINE`, `DISPATCH`) -> `Rack/Aisle` -> `Bin` (dilengkapi `pick_sequence`, kapasitas berat/volume, dan status `is_frozen`).
- **Master Data & Multi-UoM**
  Manajemen `Product`, konversi satuan kemasan (`product_uoms`) ke `base_uom`, pelacakan `Batch/Lot` & `Expiry Date`, serta direktori `Supplier` & `Customer`.
- **Inbound Management**
  Alur terstruktur dari `Purchase Order (PO / ASN)` -> `Goods Receipt (Receiving Dock)` -> `QC Inspection` (`PASSED`, `QUARANTINE`, `REJECTED`) -> `Directed Put-away`. Stok baru berstatus *Available* setelah Put-away dikonfirmasi.
- **Inventory Control**
  - **Immutable Stock Movement Ledger (`stock_movements`):** Buku besar *append-only* yang memblokir `update` dan `delete` di level model.
  - **Real-time Inventory Balances:** Pemisahan tegas antara `qty_on_hand`, `qty_allocated`, `qty_quarantine`, dan `available_qty`.
  - **Stock Transfers:** Pemindahan `BIN_TO_BIN` atomik dan `INTER_WAREHOUSE` (`IN_TRANSIT` -> `COMPLETED`).
  - **Stock Opname & Blind Count:** Penguncian `Bin` (`is_frozen = true`) selama sesi hitung fisik tanpa mengekspos `system_qty` ke operator.
  - **Stock Adjustment (Maker-Checker):** Penyesuaian stok yang mewajibkan persetujuan Warehouse Manager dan melarang keras pembuat pengajuan menyetujui dokumennya sendiri.
- **Outbound Fulfillment**
  `Sales Order (SO)` dengan *Auto-Allocation* berbasis **FEFO** (*First-Expired, First-Out*) atau **FIFO**, generasi *Pick List* terurut berdasarkan `bins.pick_sequence`, verifikasi `Packing`, hingga penerbitan `Delivery Order` & cetak **Surat Jalan** yang memotong saldo stok secara permanen.
- **Handheld Barcode Scanner Mode**
  Antarmuka mobile kontras tinggi (`/scanner`) khusus operator lantai gudang untuk Put-away, Guided Picking, dan Blind Opname.

---

## 2. Arsitektur & Engineering Best Practices

Proyek ini dibangun dengan disiplin arsitektur modular dan strict typing (`declare(strict_types=1);` pada setiap file PHP):

- **Strict Layered Architecture:** *Thin Controllers* -> *Form Requests* (`toDto()`) -> *Readonly DTOs* (PHP 8.4) -> *Domain Services* -> *Policies*. Service dilarang menerima `Request` atau mengembalikan HTTP response.
- **Concurrency & Data Integrity:** Seluruh mutasi stok terpusat pada `StockLedgerService` menggunakan `DB::transaction()` dan *Pessimistic Locking* (`->lockForUpdate()`). Transfer multi-bin mengunci baris berdasar urutan `bin_id ASC` untuk mencegah *database deadlock*.
- **State Machine via Backed Enums:** Transisi status `InboundStatus`, `OutboundStatus`, `PickListStatus`, `TransferStatus`, `OpnameStatus`, dan `AdjustmentStatus` divalidasi oleh method `canTransitionTo()` / `transitionTo()`, dan melempar `InvalidStateTransitionException` jika ilegal.
- **RBAC, Warehouse Scoping & Audit Trail:** Kombinasi `spatie/laravel-permission`, tabel pivot `warehouse_user` (`SetWarehouseContext` middleware), `RolePermissionService` (dengan proteksi anti-lockout & `activity_log`), serta penanganan error terpusat di `bootstrap/app.php` lengkap dengan halaman error kustom (`403`, `404`, `419`, `429`, `500`, `503`).

---

## 3. Tech Stack

| Layer | Teknologi & Versi Aktual |
| :--- | :--- |
| **Runtime & Bahasa** | PHP 8.4 (`declare(strict_types=1);`) |
| **Framework** | Laravel Framework (`^13.17`) |
| **Frontend & Styling** | Laravel Blade SSR, Tailwind CSS (`^4.0.0`), Alpine.js (`^3.17.6`), Vite (`^8.0.0`) |
| **Database** | SQLite (default lokal) / MySQL 8.0+ / PostgreSQL 16+ |
| **RBAC & Audit Trail** | `spatie/laravel-permission` (`^8.5`), `spatie/laravel-activitylog` (`^5.1`) |
| **Testing & Code Quality** | PHPUnit (`^12.5.12`), Laravel Pint (`^1.27`) |

---

## 4. Panduan Instalasi Lokal (Quick Start)

```bash
# 1. Clone repositori
git clone https://github.com/MuhIqbal08/wms-practice.git
cd wms-practice

# 2. Instal dependensi PHP & JavaScript
composer install
npm install

# 3. Siapkan environment & application key
cp .env.example .env
php artisan key:generate

# 4. Jalankan migrasi database & seeder data awal
php artisan migrate:fresh --seed

# 5. Build aset frontend
npm run build

# 6. Jalankan server pengembangan lokal
php artisan serve
```

Akses aplikasi melalui browser di `http://localhost:8000`.

---

## 5. Akun Demo (Hasil Seeder)

`UserSeeder` dan `WarehouseMasterSeeder` menyediakan 2 gudang (`WH-JKT-01` & `WH-SBY-01`), 16 SKU produk dengan batch FEFO/FIFO, serta 7 akun demo (password seluruh akun: **`password`**) untuk menguji RBAC dan *Segregation of Duties*:

| Role | Email | Akses Gudang | Fokus Pengujian |
| :--- | :--- | :--- | :--- |
| **Super Admin** | `superadmin@wms.test` | Semua Gudang | Master Data, Users, & Edit Matrix Role/Permission |
| **Warehouse Manager** | `manager@wms.test` | Semua Gudang | Dashboard, Approve/Reject Stock Adjustment, Reports |
| **Inventory Controller** | `ic@wms.test` | Semua Gudang | Balances, Ledger, Transfers, Opname, Request Adjustment |
| **Inbound Admin** | `inbound@wms.test` | `WH-JKT-01` | Purchase Order / ASN & Goods Receipt di Receiving Dock |
| **Outbound Admin** | `outbound@wms.test` | `WH-JKT-01` | Sales Order (Auto-FEFO), Shipping & Cetak Surat Jalan |
| **QC Inspector** | `qc@wms.test` | `WH-JKT-01` | Inspeksi Karantina QC (`PASSED` / `QUARANTINE` / `REJECTED`) |
| **Warehouse Operator** | `operator@wms.test` | `WH-JKT-01` | Put-away, Guided Picking, Packing, Blind Opname, & Scanner |

---

## 6. Pengujian Otomatis (Testing & Code Quality)

Proyek ini dilengkapi **35 automated tests (302 assertions)** yang mencakup Unit Test (`StockLedgerService`, alokasi FEFO, State Machine & SoD) dan Feature Test (*End-to-End* Inbound, Outbound, Transfer, Opname & Adjustment SoD, RBAC & Warehouse Scoping, Manajemen Permission, serta Custom Error Pages).

```bash
# Jalankan seluruh test suite
php artisan test --compact

# Periksa dan rapikan gaya penulisan kode (PSR-12 / Laravel Pint)
./vendor/bin/pint
```

---

## 7. Dokumentasi Proyek

Seluruh dokumen spesifikasi, arsitektur, desain UI, dan panduan operasional tersedia di repositori ini:

- [PRD.md](PRD.md) — Product Requirements Document & Matriks Segregation of Duties
- [ARCHITECTURE.md](ARCHITECTURE.md) — Cetak Biru Arsitektur, ERD Database & State Machine
- [DESIGN.md](DESIGN.md) — Sistem Desain UI, Palet Warna & Spesifikasi Komponen
- [TASK.md](TASK.md) — Peta Jalan Pengerjaan & Status Checklist Fase 1–3
- [DOCS-FASE1.md](DOCS-FASE1.md) — Penjelasan Lengkap Struktur Database, Model, Factory & Seeder
- [documentation.docx](documentation.docx) — Panduan Pengguna (User Manual) & SOP Operasional Gudang (Non-IT)
