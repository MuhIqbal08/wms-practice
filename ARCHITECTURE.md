# SYSTEM ARCHITECTURE BLUEPRINT
## Enterprise Warehouse Management System (WMS)

| Metadata Dokumen | Keterangan |
| :--- | :--- |
| **Referensi Bisnis** | `PRD_Enterprise_WMS_Laravel12.md` (v1.0) |
| **Runtime & Bahasa** | PHP 8.4.27 (Strict Types) |
| **Framework** | Laravel 12.x (Modern Slim Skeleton) |
| **Database & Cache** | MySQL 8.0+ / PostgreSQL 16+, Redis 7+ |
| **Frontend Stack** | Laravel Blade (SSR), Alpine.js 3.x, Tailwind CSS 4.x |
| **Arsitektur** | Modular Monolith, Ledger-Based Inventory, Service-DTO-Policy Pattern |

---

## 1. Tech Stack & Environment

### 1.1 Runtime & Bahasa (PHP 8.4.27)
Seluruh file PHP wajib mendeklarasikan `declare(strict_types=1);`. Fitur spesifik PHP 8.4 dimanfaatkan secara terukur untuk menjaga integritas domain:
* **Readonly Classes & Asymmetric Visibility (`public private(set)`):** Digunakan pada DTO (*Data Transfer Objects*) dan entitas domain/state agar properti dapat dibaca secara publik tanpa *getter* boilerplate, namun mutasinya terkunci ketat hanya dari dalam kelas atau metode transisi yang sah.
* **Property Hooks:** Digunakan pada DTO atau Value Objects (misal: normalisasi kode SKU/Barcode menjadi *uppercase* dan *trimmed* secara otomatis saat inisialisasi properti, atau kalkulasi properti turunan seperti `availableQty` pada objek saldo).
* **Backed Enums dengan Methods:** Digunakan untuk seluruh status dokumen, tipe zona, tipe mutasi stok, dan kode alasan penyesuaian stok (*reason codes*).

### 1.2 Framework & Konfigurasi Laravel 12
Mengikuti struktur direktori modern Laravel 12 (tanpa `app/Http/Kernel.php` maupun `app/Console/Kernel.php`):
* **Bootstrap (`bootstrap/app.php`):** Registrasi global/alias middleware (`EnsureWarehouseAccess`, Spatie `role`/`permission`), konfigurasi *exception rendering* untuk domain exceptions (misal `InsufficientStockException`, `InvalidStateTransitionException`, `SegregationOfDutiesException`), serta penjadwalan tugas (*scheduling* seperti pengecekan *Near-Expiry*).
* **Service Providers (`bootstrap/providers.php`):** Pendaftaran `AppServiceProvider` (konfigurasi `Model::shouldBeStrict()`, `Relation::enforceMorphMap()`, dan binding interface) serta `AuthServiceProvider` (registrasi Policies & Super Admin Gate).
* **Paket Ekosistem Resmi & Teruji:**
  * `spatie/laravel-permission` (RBAC berbasis *permission*).
  * `spatie/laravel-activitylog` (Audit trail otomatis untuk master data & perubahan kritis).
  * `barryvdh/laravel-dompdf` (Cetak *Pick List*, *Packing Slip*, dan *Surat Jalan*).
  * `picqer/php-barcode-generator` (Generasi barcode 1D Code-128 untuk label `Bin`, SKU, dan dokumen).

### 1.3 Frontend & Antarmuka Operasional
* **Laravel Blade (SSR):** Rendering halaman utama, tabel laporan, dan formulir administrasi untuk performa cepat dan keamanan sesi berbasis cookie (`web` guard).
* **Tailwind CSS:** Desain antarmuka responsif yang mendukung dua mode penggunaan: layar desktop (Admin/Manager) dan layar *handheld barcode scanner* / mobile (Operator gudang dengan tombol besar dan fokus otomatis pada input *scan*).
* **Alpine.js:** Mengelola interaktivitas ringan di sisi klien tanpa kompleksitas SPA, seperti *auto-focus* input pemindai barcode, validasi baris *scan* secara lokal sebelum submit, kalkulasi konversi UoM dinamis, dan modal konfirmasi.

### 1.4 Struktur Direktori Aplikasi (`app/`)
```text
app/
├── DTOs/                   # Readonly PHP 8.4 Data Transfer Objects per modul
│   ├── Inbound/
│   ├── Inventory/
│   └── Outbound/
├── Enums/                  # Backed Enums & State Machine transitions
├── Exceptions/             # Domain-specific exceptions (Stock, SoD, State)
├── Http/
│   ├── Controllers/        # Thin controllers (Web & Handheld Scanner views)
│   ├── Middleware/         # WarehouseScoping, ActiveUserCheck
│   └── Requests/           # FormRequest untuk validasi & otorisasi awal
├── Models/                 # Eloquent Models, Scopes, Relations, Casts
├── Policies/               # Authorization & Segregation of Duties (SoD) rules
├── Services/               # Pusat logika bisnis, kalkulasi, & DB transactions
│   ├── Inbound/
│   ├── Inventory/
│   ├── Master/
│   └── Outbound/
└── Support/                # Helpers (Nomor dokumen generator, UoM converter)
```

---

## 2. Database Schema & ERD

Seluruh kuantitas stok disimpan dalam tipe `DECIMAL(15, 4)` dalam satuan dasar (*Base UoM*) untuk menghindari kesalahan pembulatan *floating-point* dan mendukung konversi pecahan.

### 2.1 Diagram Relasi Entitas (ERD Konseptual)
```text
[warehouses] 1---* [zones] 1---* [racks] 1---* [bins]
     |                                            |
     | (pivot: warehouse_user)                    |
     *---* [users] *---* [roles / permissions]    |
                                                  |
[products] 1---* [product_uoms]                   |
     |                                            |
     +--- 1---* [product_batches]                 |
     |                 |                          |
     +-----------------+--------------------------+---> [inventory_balances] (Unique Composite)
     |                 |                          |
     +-----------------+--------------------------+---> [stock_movements] (Immutable Ledger)
```

### 2.2 Spesifikasi Tabel Master, Auth & Lokasi

#### 1. `users` (Ekstensi tabel bawaan Laravel)
* `id`: `BIGINT UNSIGNED`, PK, Auto Increment
* `employee_code`: `VARCHAR(30)`, Unique, Not Null
* `name`: `VARCHAR(120)`, Not Null
* `email`: `VARCHAR(150)`, Unique, Not Null
* `password`: `VARCHAR(255)`, Not Null
* `is_active`: `BOOLEAN`, Default `true`, Not Null
* `last_login_at`: `TIMESTAMP`, Nullable
* `timestamps` (`created_at`, `updated_at`)
* **Indexes:** `INDEX(is_active)`

#### 2. `warehouse_user` (Pivot Data-Level Scoping)
* `warehouse_id`: `BIGINT UNSIGNED`, FK $\rightarrow$ `warehouses.id` (`onDelete: cascade`)
* `user_id`: `BIGINT UNSIGNED`, FK $\rightarrow$ `users.id` (`onDelete: cascade`)
* `is_default`: `BOOLEAN`, Default `false`
* **Constraints:** `PRIMARY KEY (warehouse_id, user_id)`

#### 3. `warehouses`
* `id`: `BIGINT UNSIGNED`, PK
* `code`: `VARCHAR(20)`, Unique, Not Null (e.g., `WH-JKT-01`)
* `name`: `VARCHAR(120)`, Not Null
* `address`: `TEXT`, Nullable
* `city`: `VARCHAR(80)`, Nullable
* `is_active`: `BOOLEAN`, Default `true`
* `timestamps`, `softDeletes`

#### 4. `zones`
* `id`: `BIGINT UNSIGNED`, PK
* `warehouse_id`: `BIGINT UNSIGNED`, FK $\rightarrow$ `warehouses.id` (`onDelete: restrict`)
* `code`: `VARCHAR(30)`, Not Null
* `name`: `VARCHAR(100)`, Not Null
* `type`: `VARCHAR(30)`, Not Null (Enum: `RECEIVING`, `BULK_STORAGE`, `PICK_FACE`, `QUARANTINE`, `DISPATCH`)
* `is_active`: `BOOLEAN`, Default `true`
* `timestamps`
* **Constraints & Indexes:** `UNIQUE(warehouse_id, code)`, `INDEX(warehouse_id, type)`

#### 5. `racks`
* `id`: `BIGINT UNSIGNED`, PK
* `zone_id`: `BIGINT UNSIGNED`, FK $\rightarrow$ `zones.id` (`onDelete: restrict`)
* `code`: `VARCHAR(30)`, Not Null
* `aisle`: `VARCHAR(20)`, Nullable
* `timestamps`
* **Constraints:** `UNIQUE(zone_id, code)`

#### 6. `bins`
* `id`: `BIGINT UNSIGNED`, PK
* `warehouse_id`: `BIGINT UNSIGNED`, FK $\rightarrow$ `warehouses.id` (`onDelete: restrict`) *(denormalisasi terindeks untuk kecepatan query)*
* `rack_id`: `BIGINT UNSIGNED`, FK $\rightarrow$ `racks.id` (`onDelete: restrict`)
* `code`: `VARCHAR(50)`, Not Null (Barcode lokasi, e.g., `Z1-A01-R02-B03`)
* `pick_sequence`: `INT UNSIGNED`, Default `0`, Not Null (Urutan rute pengambilan)
* `max_weight_kg`: `DECIMAL(10, 2)`, Nullable
* `max_volume_m3`: `DECIMAL(10, 4)`, Nullable
* `is_frozen`: `BOOLEAN`, Default `false`, Not Null (Terkunci saat *Stock Opname*)
* `is_active`: `BOOLEAN`, Default `true`, Not Null
* `timestamps`
* **Constraints & Indexes:** `UNIQUE(warehouse_id, code)`, `INDEX(warehouse_id, is_active, is_frozen, pick_sequence)`

#### 7. `products`
* `id`: `BIGINT UNSIGNED`, PK
* `sku`: `VARCHAR(50)`, Unique, Not Null
* `barcode`: `VARCHAR(80)`, Unique, Nullable
* `name`: `VARCHAR(200)`, Not Null
* `category`: `VARCHAR(100)`, Nullable
* `base_uom`: `VARCHAR(20)`, Not Null (e.g., `PCS`)
* `rotation_method`: `VARCHAR(10)`, Default `'FEFO'`, Not Null (Enum: `FEFO`, `FIFO`)
* `requires_batch`: `BOOLEAN`, Default `false`, Not Null
* `requires_expiry`: `BOOLEAN`, Default `false`, Not Null
* `requires_serial`: `BOOLEAN`, Default `false`, Not Null
* `requires_qc`: `BOOLEAN`, Default `false`, Not Null
* `shelf_life_days`: `INT UNSIGNED`, Nullable
* `min_stock_alert`: `DECIMAL(15, 4)`, Default `0`
* `unit_cost`: `DECIMAL(15, 2)`, Default `0` (Untuk valuasi inventaris)
* `is_active`: `BOOLEAN`, Default `true`
* `timestamps`, `softDeletes`
* **Indexes:** `INDEX(category, is_active)`, `INDEX(name)`

#### 8. `product_uoms`
* `id`: `BIGINT UNSIGNED`, PK
* `product_id`: `BIGINT UNSIGNED`, FK $\rightarrow$ `products.id` (`onDelete: cascade`)
* `uom_name`: `VARCHAR(20)`, Not Null (e.g., `BOX`, `CARTON`, `PALLET`)
* `conversion_factor`: `DECIMAL(15, 4)`, Not Null (Jumlah dalam `base_uom`, misal `12.0000`)
* `barcode`: `VARCHAR(80)`, Unique, Nullable (Barcode khusus kemasan karton/box)
* `timestamps`
* **Constraints:** `UNIQUE(product_id, uom_name)`

#### 9. `product_batches`
* `id`: `BIGINT UNSIGNED`, PK
* `product_id`: `BIGINT UNSIGNED`, FK $\rightarrow$ `products.id` (`onDelete: restrict`)
* `batch_number`: `VARCHAR(80)`, Not Null
* `manufactured_date`: `DATE`, Nullable
* `expiry_date`: `DATE`, Nullable
* `timestamps`
* **Constraints & Indexes:** `UNIQUE(product_id, batch_number)`, `INDEX(product_id, expiry_date, created_at)`

---

### 2.3 Spesifikasi Tabel Inventory Core (Ledger & Balance)

#### 10. `inventory_balances`
Menyimpan saldo aktual secara *real-time* pada level granuler paling detail.
* `id`: `BIGINT UNSIGNED`, PK
* `warehouse_id`: `BIGINT UNSIGNED`, FK $\rightarrow$ `warehouses.id` (`onDelete: restrict`)
* `bin_id`: `BIGINT UNSIGNED`, FK $\rightarrow$ `bins.id` (`onDelete: restrict`)
* `product_id`: `BIGINT UNSIGNED`, FK $\rightarrow$ `products.id` (`onDelete: restrict`)
* `batch_id`: `BIGINT UNSIGNED`, Nullable, FK $\rightarrow$ `product_batches.id` (`onDelete: restrict`)
* `qty_on_hand`: `DECIMAL(15, 4)`, Default `0`, Not Null (Fisik layak edar di rak)
* `qty_allocated`: `DECIMAL(15, 4)`, Default `0`, Not Null (Terkunci untuk Outbound SO)
* `qty_quarantine`: `DECIMAL(15, 4)`, Default `0`, Not Null (Tertahan untuk QC / Reject)
* `timestamps`
* **Constraints & Indexes:**
  * `UNIQUE(warehouse_id, bin_id, product_id, batch_id)` *(Catatan: di MySQL/PostgreSQL, jika `batch_id` NULL, gunakan nilai sentinel atau generated column `batch_key` `COALESCE(batch_id, 0)` pada unique index agar tidak terjadi duplikasi baris untuk produk non-batch).*
  * `INDEX(warehouse_id, product_id, qty_on_hand)`

#### 11. `stock_movements` (Immutable Ledger)
Tabel *append-only*. Tidak memiliki `updated_at` maupun `deleted_at`.
* `id`: `BIGINT UNSIGNED`, PK
* `movement_number`: `VARCHAR(40)`, Unique, Not Null (e.g., `MOV-202612-000001`)
* `warehouse_id`: `BIGINT UNSIGNED`, FK $\rightarrow$ `warehouses.id` (`onDelete: restrict`)
* `bin_id`: `BIGINT UNSIGNED`, FK $\rightarrow$ `bins.id` (`onDelete: restrict`)
* `product_id`: `BIGINT UNSIGNED`, FK $\rightarrow$ `products.id` (`onDelete: restrict`)
* `batch_id`: `BIGINT UNSIGNED`, Nullable, FK $\rightarrow$ `product_batches.id` (`onDelete: restrict`)
* `movement_type`: `VARCHAR(30)`, Not Null (Enum: `INBOUND_RECEIVE`, `PUTAWAY_IN`, `PUTAWAY_OUT`, `OUTBOUND_SHIP`, `TRANSFER_OUT`, `TRANSFER_IN`, `ADJUSTMENT_PLUS`, `ADJUSTMENT_MINUS`, `QC_QUARANTINE`, `QC_RELEASE`, `QC_REJECT`)
* `qty_before`: `DECIMAL(15, 4)`, Not Null
* `qty_change`: `DECIMAL(15, 4)`, Not Null (Positif untuk masuk, negatif untuk keluar)
* `qty_after`: `DECIMAL(15, 4)`, Not Null
* `reference_type`: `VARCHAR(60)`, Not Null (Morph map alias: `inbound`, `outbound`, `transfer`, `adjustment`, `qc_inspection`)
* `reference_id`: `BIGINT UNSIGNED`, Not Null
* `notes`: `VARCHAR(255)`, Nullable
* `created_by`: `BIGINT UNSIGNED`, FK $\rightarrow$ `users.id` (`onDelete: restrict`)
* `created_at`: `TIMESTAMP`, Not Null
* **Indexes:**
  * `INDEX(warehouse_id, product_id, created_at)` (Optimasi Laporan Kartu Stok)
  * `INDEX(reference_type, reference_id)`
  * `INDEX(bin_id, created_at)`

---

### 2.4 Spesifikasi Tabel Transaksi Operasional

#### 12. `inbounds` & `inbound_items`
* **`inbounds`:**
  * `id` (PK), `inbound_number` (Unique, `INB-...`), `warehouse_id` (FK), `reference_po_number` (`VARCHAR(60)`, Index), `supplier_name` (`VARCHAR(150)`), `expected_date` (`DATE`), `received_at` (`TIMESTAMP`, Nullable), `status` (`VARCHAR(30)`, Enum `InboundStatus`), `notes` (`TEXT`, Nullable), `created_by` (FK `users`), `timestamps`.
* **`inbound_items`:**
  * `id` (PK), `inbound_id` (FK `inbounds`, `onDelete: cascade`), `product_id` (FK), `batch_id` (FK, Nullable), `expected_qty` (`DECIMAL(15,4)`), `received_qty` (`DECIMAL(15,4)`, Default `0`), `qc_passed_qty` (`DECIMAL(15,4)`, Default `0`), `qc_rejected_qty` (`DECIMAL(15,4)`, Default `0`), `putaway_qty` (`DECIMAL(15,4)`, Default `0`), `staging_bin_id` (FK `bins`, Nullable), `timestamps`.

#### 13. `qc_inspections`
* `id` (PK), `qc_number` (Unique, `QC-...`), `warehouse_id` (FK), `inbound_item_id` (FK `inbound_items`, Nullable), `product_id` (FK), `batch_id` (FK, Nullable), `inspected_qty` (`DECIMAL(15,4)`), `passed_qty` (`DECIMAL(15,4)`), `rejected_qty` (`DECIMAL(15,4)`), `status` (`VARCHAR(20)`, Enum: `PASSED`, `QUARANTINE`, `REJECTED`), `failure_reason` (`TEXT`, Nullable), `inspected_by` (FK `users`), `inspected_at` (`TIMESTAMP`), `timestamps`.

#### 14. `outbounds` & `outbound_items`
* **`outbounds`:**
  * `id` (PK), `outbound_number` (Unique, `OUT-...`), `warehouse_id` (FK), `reference_so_number` (`VARCHAR(60)`, Index), `customer_name` (`VARCHAR(150)`), `shipping_address` (`TEXT`), `requested_ship_date` (`DATE`), `dispatched_at` (`TIMESTAMP`, Nullable), `tracking_number` (`VARCHAR(100)`, Nullable), `courier_name` (`VARCHAR(100)`, Nullable), `status` (`VARCHAR(30)`, Enum `OutboundStatus`), `created_by` (FK `users`), `dispatched_by` (FK `users`, Nullable), `timestamps`.
* **`outbound_items`:**
  * `id` (PK), `outbound_id` (FK `outbounds`, `onDelete: cascade`), `product_id` (FK), `requested_qty` (`DECIMAL(15,4)`), `allocated_qty` (`DECIMAL(15,4)`, Default `0`), `picked_qty` (`DECIMAL(15,4)`, Default `0`), `packed_qty` (`DECIMAL(15,4)`, Default `0`), `timestamps`.

#### 15. `pick_lists` & `pick_list_items`
* **`pick_lists`:**
  * `id` (PK), `pick_number` (Unique, `PCK-...`), `warehouse_id` (FK), `outbound_id` (FK `outbounds`), `assigned_to` (FK `users`, Nullable), `status` (`VARCHAR(30)`, Enum: `PENDING`, `IN_PROGRESS`, `COMPLETED`, `CANCELLED`), `started_at` (`TIMESTAMP`, Nullable), `completed_at` (`TIMESTAMP`, Nullable), `timestamps`.
* **`pick_list_items`:**
  * `id` (PK), `pick_list_id` (FK `pick_lists`, `onDelete: cascade`), `outbound_item_id` (FK `outbound_items`), `bin_id` (FK `bins`), `product_id` (FK), `batch_id` (FK, Nullable), `qty_to_pick` (`DECIMAL(15,4)`), `qty_picked` (`DECIMAL(15,4)`, Default `0`), `picked_by` (FK `users`, Nullable), `picked_at` (`TIMESTAMP`, Nullable), `timestamps`.
  * **Index:** `INDEX(pick_list_id, bin_id)`

#### 16. `packages` (Outbound Packing)
* `id` (PK), `package_number` (Unique, `PKG-...`), `outbound_id` (FK `outbounds`, `onDelete: cascade`), `weight_kg` (`DECIMAL(10,2)`, Nullable), `dimensions` (`VARCHAR(50)`, Nullable), `packed_by` (FK `users`), `packed_at` (`TIMESTAMP`), `timestamps`.

#### 17. `stock_transfers` & `stock_transfer_items`
* **`stock_transfers`:**
  * `id` (PK), `transfer_number` (Unique, `TRF-...`), `source_warehouse_id` (FK `warehouses`), `destination_warehouse_id` (FK `warehouses`), `type` (`VARCHAR(20)`, Enum: `BIN_TO_BIN`, `INTER_WAREHOUSE`), `status` (`VARCHAR(30)`, Enum: `DRAFT`, `IN_TRANSIT`, `COMPLETED`, `CANCELLED`), `created_by` (FK `users`), `completed_by` (FK `users`, Nullable), `timestamps`.
* **`stock_transfer_items`:**
  * `id` (PK), `stock_transfer_id` (FK `stock_transfers`, `onDelete: cascade`), `product_id` (FK), `batch_id` (FK, Nullable), `source_bin_id` (FK `bins`), `destination_bin_id` (FK `bins`, Nullable), `qty` (`DECIMAL(15,4)`), `timestamps`.

#### 18. `stock_opnames` & `stock_opname_items`
* **`stock_opnames`:**
  * `id` (PK), `opname_number` (Unique, `OPN-...`), `warehouse_id` (FK), `zone_id` (FK `zones`, Nullable), `status` (`VARCHAR(30)`, Enum: `DRAFT`, `COUNTING`, `REVIEW`, `COMPLETED`, `CANCELLED`), `scheduled_date` (`DATE`), `created_by` (FK `users`), `completed_at` (`TIMESTAMP`, Nullable), `timestamps`.
* **`stock_opname_items`:**
  * `id` (PK), `stock_opname_id` (FK `stock_opnames`, `onDelete: cascade`), `bin_id` (FK `bins`), `product_id` (FK), `batch_id` (FK, Nullable), `system_qty` (`DECIMAL(15,4)` - *disembunyikan dari UI Operator*), `counted_qty` (`DECIMAL(15,4)`, Nullable), `counted_by` (FK `users`, Nullable), `counted_at` (`TIMESTAMP`, Nullable), `timestamps`.

#### 19. `stock_adjustments` & `stock_adjustment_items`
* **`stock_adjustments`:**
  * `id` (PK), `adjustment_number` (Unique, `ADJ-...`), `warehouse_id` (FK), `stock_opname_id` (FK `stock_opnames`, Nullable), `reason_code` (`VARCHAR(30)`, Enum: `OPNAME_VARIANCE`, `DAMAGED`, `EXPIRED`, `LOST`, `FOUND`), `notes` (`TEXT`, Not Null), `status` (`VARCHAR(30)`, Enum: `PENDING_APPROVAL`, `APPROVED`, `REJECTED`), `requested_by` (FK `users`), `approved_by` (FK `users`, Nullable), `approved_at` (`TIMESTAMP`, Nullable), `rejection_reason` (`TEXT`, Nullable), `timestamps`.
* **`stock_adjustment_items`:**
  * `id` (PK), `stock_adjustment_id` (FK `stock_adjustments`, `onDelete: cascade`), `bin_id` (FK `bins`), `product_id` (FK), `batch_id` (FK, Nullable), `qty_before` (`DECIMAL(15,4)`), `qty_adjustment` (`DECIMAL(15,4)` - *bisa positif/negatif*), `qty_after` (`DECIMAL(15,4)`), `timestamps`.

---

## 3. Application Architecture (Separation of Concerns)

### 3.1 Form Requests (`app/Http/Requests`)
Setiap endpoint yang memodifikasi data wajib menggunakan kelas `FormRequest` khusus:
* **Otorisasi Awal (`authorize()`):** Memeriksa permission dasar via `$this->user()->can(...)` dan memastikan `warehouse_id` pada input termasuk dalam daftar gudang yang diizinkan bagi user tersebut.
* **Validasi Input (`rules()`):** Validasi tipe data, eksistensi foreign key di gudang yang sama (`Rule::exists('bins', 'id')->where('warehouse_id', $warehouseId)`), serta validasi bersyarat (misal: `batch_number` dan `expiry_date` wajib diisi jika `Product::find($id)->requires_batch === true`).
* **Konversi ke DTO (`toDto()`):** Menyediakan helper method `toDto()` di dalam `FormRequest` untuk memetakan data tervalidasi menjadi objek PHP 8.4 `readonly class`.

### 3.2 DTO / Value Objects (`app/DTOs`)
Menggunakan `readonly class` PHP 8.4 dengan *property hooks* untuk menjamin tipe data ketat antara Controller dan Service:
* `ReceiveInboundItemDTO`: `productId`, `receivedQtyBase` (sudah dikonversi dari UoM input), `batchNumber`, `manufacturedDate`, `expiryDate`, `stagingBinId`.
* `ExecutePutawayDTO`: `inboundItemId`, `targetBinId`, `qty`, `operatorId`.
* `StockMutationDTO`: `warehouseId`, `binId`, `productId`, `batchId`, `movementType` (`MovementType` Enum), `qtyChange`, `referenceType`, `referenceId`, `actorId`, `notes`.
* `ConfirmPickItemDTO`: `pickListItemId`, `scannedBinCode`, `scannedProductBarcode`, `qtyPicked`, `operatorId`.
* `CreateStockAdjustmentDTO`: `warehouseId`, `opnameId`, `reasonCode`, `notes`, `requestedBy`, `items` (array of `AdjustmentItemDTO`).

### 3.3 Services (`app/Services`)
Seluruh logika bisnis, orkestrasi multi-model, dan kontrol transaksi database terpusat pada layer Service:

#### Domain: `Inventory`
1. **`StockLedgerService`** (Jantung mutasi stok — satu-satunya class yang diizinkan mengubah `inventory_balances` dan menulis `stock_movements`):
   * `recordMovement(StockMutationDTO $dto): StockMovement` — Mengunci `inventory_balances` dengan `lockForUpdate()`, memvalidasi stok tidak negatif, memperbarui saldo, dan membuat baris *immutable* di `stock_movements`.
   * `allocateStock(int $warehouseId, int $binId, int $productId, ?int $batchId, float $qty): void` — Mengunci baris saldo dan menambah `qty_allocated` setelah memastikan `(qty_on_hand - qty_allocated) >= $qty`.
   * `releaseAllocation(int $warehouseId, int $binId, int $productId, ?int $batchId, float $qty): void` — Mengurangi `qty_allocated` (saat order dibatalkan atau sebelum dipotong permanen saat *dispatch*).
   * `moveQuarantineStock(int $warehouseId, int $binId, int $productId, ?int $batchId, float $qty, bool $toAvailable): void` — Memindahkan saldo dari `qty_quarantine` ke `qty_on_hand` (saat QC *Passed*) atau menghapus dari karantina (saat QC *Rejected*).

2. **`StockTransferService`**
   * `executeBinTransfer(int $transferId, int $actorId): StockTransfer` — Memindahkan stok antar-`Bin` dalam satu gudang secara atomik (`TRANSFER_OUT` dari bin asal, `TRANSFER_IN` ke bin tujuan).
   * `dispatchInterWarehouseTransfer(int $transferId, int $actorId): StockTransfer` — Memotong stok gudang asal dan mengubah status menjadi `IN_TRANSIT`.
   * `receiveInterWarehouseTransfer(int $transferId, array $destinationBins, int $actorId): StockTransfer` — Menambah stok ke bin gudang tujuan dan menyelesaikan transfer.

3. **`StockOpnameService`**
   * `createOpnameSession(CreateOpnameDTO $dto): StockOpname` — Membuat jadwal opname dan mem-snapshot `system_qty` saat itu.
   * `startCounting(int $opnameId): StockOpname` — Mengubah status ke `COUNTING` dan mengatur `is_frozen = true` pada seluruh `Bin` yang terlibat.
   * `submitBlindCount(int $opnameItemId, float $countedQty, int $operatorId): StockOpnameItem` — Menyimpan hasil hitung fisik operator tanpa mengekspos `system_qty`.
   * `finalizeReview(int $opnameId): StockOpname` — Melepas kunci `is_frozen = false` pada `Bin` dan mengubah status ke `REVIEW`.

4. **`StockAdjustmentService`**
   * `requestAdjustment(CreateStockAdjustmentDTO $dto): StockAdjustment` — Membuat dokumen penyesuaian berstatus `PENDING_APPROVAL`.
   * `approveAdjustment(int $adjustmentId, int $approverId): StockAdjustment` — Memvalidasi aturan *Segregation of Duties* (`$adjustment->requested_by !== $approverId`), memanggil `StockLedgerService::recordMovement()` untuk setiap item, dan mengubah status ke `APPROVED`.
   * `rejectAdjustment(int $adjustmentId, int $approverId, string $reason): StockAdjustment` — Menolak pengajuan tanpa mengubah stok.

#### Domain: `Inbound`
5. **`InboundService`**
   * `createAsn(CreateInboundDTO $dto): Inbound` — Membuat dokumen ekspektasi kedatangan barang.
   * `receiveItems(int $inboundId, array $itemsDto, int $actorId): Inbound` — Mencatat penerimaan fisik di *Receiving Dock*. Jika produk `requires_qc = true`, saldo masuk ke `qty_quarantine` dan status menjadi `QC_PENDING`; jika tidak, saldo masuk ke `qty_on_hand` di *Receiving Bin* dan status menjadi `PUTAWAY_PENDING`.
   * `recordQcInspection(QcInspectionDTO $dto): QcInspection` — Mencatat hasil inspeksi QC dan merilis stok lolos ke status siap *Put-away*.
   * `executePutaway(ExecutePutawayDTO $dto): InboundItem` — Memvalidasi kapasitas & status `Bin` tujuan, memindahkan stok dari *Receiving Dock* ke *Storage Bin* melalui `StockLedgerService`, dan memperbarui status `Inbound` menjadi `COMPLETED` jika seluruh item telah ditempatkan.

#### Domain: `Outbound`
6. **`OutboundAllocationService`**
   * `allocateOrder(int $outboundId, int $actorId): Outbound` — Menjalankan algoritma pencarian stok tersedia di gudang berdasarkan metode rotasi produk (**FEFO**: `ORDER BY expiry_date ASC NULLS LAST, created_at ASC`; **FIFO**: `ORDER BY created_at ASC`), memanggil `StockLedgerService::allocateStock()`, dan menghasilkan dokumen `PickList` yang diurutkan berdasarkan `bins.pick_sequence`.
   * `deallocateOrder(int $outboundId, int $actorId): Outbound` — Melepaskan seluruh reservasi stok jika order dibatalkan sebelum *shipped*.

7. **`OutboundExecutionService`**
   * `confirmPickItem(ConfirmPickItemDTO $dto): PickListItem` — Memvalidasi kecocokan barcode `Bin` dan barcode `Product/Batch` yang dipindai operator dengan instruksi pada `PickListItem`, lalu mencatat progres pengambilan.
   * `packOrder(int $outboundId, array $packagesDto, int $packerId): Outbound` — Memverifikasi seluruh item telah ter-pick, membuat data koli (`packages`), dan mengubah status order menjadi `PACKED`.
   * `dispatchOrder(int $outboundId, DispatchDTO $dto): Outbound` — Memverifikasi status `PACKED`, melepaskan `qty_allocated`, memotong `qty_on_hand` via `StockLedgerService::recordMovement()`, dan mengubah status ke `SHIPPED`.

### 3.4 Controllers (`app/Http/Controllers`)
Controller dijaga tetap tipis (*thin controller*) dengan pola seragam:
1. Menerima `FormRequest` yang sudah tervalidasi.
2. Melakukan otorisasi melalui `$this->authorize(...)` (memanggil Policy).
3. Memanggil satu method pada Service terkait menggunakan objek DTO.
4. Menangani domain exception (seperti `InsufficientStockException`) dan mengembalikan `RedirectResponse` dengan *flash message* error/sukses, atau `View` untuk halaman tampilan.

### 3.5 Policies (`app/Policies`)
Setiap model utama memiliki Policy yang memeriksa tiga lapisan:
1. **Permission Check:** `$user->can('module.action')` (via Spatie Permission).
2. **Warehouse Scoping:** `$user->warehouses()->where('warehouses.id', $model->warehouse_id)->exists()`.
3. **Business / SoD Rules:**
   * `StockAdjustmentPolicy::approve(User $user, StockAdjustment $adjustment)`: Mengembalikan `false` jika `$adjustment->requested_by === $user->id` atau jika status bukan `PENDING_APPROVAL` (Hard Enforcement untuk *Segregation of Duties*).
   * `InboundPolicy::update(User $user, Inbound $inbound)`: Mengembalikan `false` jika status sudah `COMPLETED` atau `CANCELLED`.
   * `OutboundPolicy::cancel(User $user, Outbound $outbound)`: Mengembalikan `false` jika status sudah `SHIPPED`.

---

## 4. State Machine & Critical Flows

### 4.1 Matriks Transisi Status Dokumen

#### A. Inbound Status (`App\Enums\InboundStatus`)
| Status Awal | Status Tujuan Valid | Kondisi / Pemicu | Status Terlarang (Contoh) |
| :--- | :--- | :--- | :--- |
| `DRAFT` | `SCHEDULED`, `CANCELLED` | Konfirmasi jadwal ASN | `COMPLETED`, `PUTAWAY_PENDING` |
| `SCHEDULED` | `RECEIVING`, `CANCELLED` | Barang tiba di *Receiving Dock* | `COMPLETED` |
| `RECEIVING` | `QC_PENDING`, `PUTAWAY_PENDING` | Selesai hitung fisik penerimaan | `DRAFT`, `CANCELLED` |
| `QC_PENDING` | `PUTAWAY_PENDING`, `COMPLETED` | Semua item selesai inspeksi QC | `DRAFT`, `RECEIVING` |
| `PUTAWAY_PENDING` | `COMPLETED` | Seluruh item telah dipindah ke *Storage Bin* | `DRAFT`, `CANCELLED` |
| `COMPLETED` | *(Terminal State)* | Tidak dapat diubah lagi | Semua status |
| `CANCELLED` | *(Terminal State)* | Tidak dapat diubah lagi | Semua status |

#### B. Outbound Status (`App\Enums\OutboundStatus`)
| Status Awal | Status Tujuan Valid | Kondisi / Pemicu | Status Terlarang (Contoh) |
| :--- | :--- | :--- | :--- |
| `DRAFT` | `ALLOCATED`, `CANCELLED` | Berhasil alokasi stok FEFO/FIFO | `PICKING`, `SHIPPED` |
| `ALLOCATED` | `PICKING`, `CANCELLED` | Operator mulai memindai *Pick List* | `PACKED`, `SHIPPED` |
| `PICKING` | `PICKED`, `CANCELLED` | Seluruh item pada *Pick List* selesai diambil | `DRAFT`, `SHIPPED` |
| `PICKED` | `PACKING` | Barang tiba di meja *Packing* | `DRAFT`, `ALLOCATED` |
| `PACKING` | `PACKED` | Verifikasi item & pembuatan koli selesai | `CANCELLED` |
| `PACKED` | `SHIPPED` | Serah terima armada & cetak Surat Jalan | `DRAFT`, `ALLOCATED` |
| `SHIPPED` | *(Terminal State)* | Stok fisik telah terpotong permanen | Semua status |
| `CANCELLED` | *(Terminal State)* | Alokasi stok telah dilepaskan | Semua status |

#### C. Stock Adjustment Status (`App\Enums\AdjustmentStatus`)
| Status Awal | Status Tujuan Valid | Kondisi / Pemicu | Status Terlarang |
| :--- | :--- | :--- | :--- |
| `PENDING_APPROVAL` | `APPROVED`, `REJECTED` | Keputusan Warehouse Manager (bukan pembuat) | `PENDING_APPROVAL` |
| `APPROVED` | *(Terminal State)* | Mutasi stok telah dicatat ke Ledger | Semua status |
| `REJECTED` | *(Terminal State)* | Pengajuan ditolak tanpa mutasi stok | Semua status |

### 4.2 Daftar Method Kritis Wajib Atomic Transaction & Pessimistic Locking
Seluruh method di bawah ini **wajib** membungkus eksekusi dalam `DB::transaction()` dan mengunci baris `inventory_balances` menggunakan `->lockForUpdate()` untuk mencegah *race condition* dan stok minus:

1. `StockLedgerService::recordMovement()` — Mengunci baris saldo target sebelum membaca `qty_on_hand`, menghitung `qty_after`, dan menyisipkan baris ke `stock_movements`.
2. `StockLedgerService::allocateStock()` — Mengunci kandidat baris saldo FEFO/FIFO agar dua *Outbound Admin* yang memproses order bersamaan tidak mengalokasikan stok fisik yang sama.
3. `StockLedgerService::moveQuarantineStock()` — Mengunci baris saldo saat perpindahan dari status karantina ke tersedia.
4. `InboundService::executePutaway()` — Mengunci baris saldo *Receiving Bin* dan *Destination Bin* secara berurutan (diurutkan berdasarkan `bin_id ASC` untuk mencegah *database deadlock*).
5. `OutboundExecutionService::dispatchOrder()` — Mengunci seluruh baris saldo yang dialokasikan untuk order tersebut sebelum memotong `qty_on_hand` dan `qty_allocated` secara bersamaan.
6. `StockAdjustmentService::approveAdjustment()` — Mengunci baris saldo terkait dan memvalidasi ulang bahwa penyesuaian negatif tidak menyebabkan `qty_on_hand < qty_allocated`.
7. `StockTransferService::executeBinTransfer()` — Mengunci *source bin* dan *destination bin* dengan pengurutan ID (`min(bin_id)` terlebih dahulu) untuk menghindari *deadlock*.

---

## 5. Routing & Blade Structure

### 5.1 Struktur Pengelompokan Route (`routes/web.php`)
Seluruh route menggunakan sesi `web`, middleware `auth`, `verified`, `active.user`, dan pemilihan konteks gudang aktif (`warehouse.context`).

```text
routes/web.php
├── /login, /logout, /profile (Auth & User Profile)
├── /select-warehouse (Pemilihan gudang aktif bagi user dengan akses multi-gudang)
│
└── Group: middleware(['auth', 'active.user', 'warehouse.context'])
    ├── GET  /dashboard                          -> dashboard.index
    │
    ├── Prefix: /master | Name: master.*
    │   ├── Resource: warehouses               -> master.warehouses.*
    │   ├── Resource: zones                    -> master.zones.*
    │   ├── Resource: racks                    -> master.racks.*
    │   ├── Resource: bins                     -> master.bins.* (termasuk cetak label barcode)
    │   ├── Resource: products                 -> master.products.*
    │   └── Resource: users                    -> master.users.* (Manajemen User & Role)
    │
    ├── Prefix: /inbound | Name: inbound.*
    │   ├── Resource: orders (ASN/Receiving)   -> inbound.orders.*
    │   ├── POST /orders/{inbound}/receive     -> inbound.orders.receive
    │   ├── GET|POST /qc                       -> inbound.qc.*
    │   └── GET|POST /putaway                  -> inbound.putaway.* (Tampilan Handheld Scan)
    │
    ├── Prefix: /inventory | Name: inventory.*
    │   ├── GET  /balances                     -> inventory.balances.index (Stok per Bin/Batch)
    │   ├── GET  /ledger                       -> inventory.ledger.index (Kartu Stok)
    │   ├── Resource: transfers                -> inventory.transfers.*
    │   ├── Resource: opnames                  -> inventory.opnames.*
    │   ├── GET|POST /opnames/{opname}/count   -> inventory.opnames.count (Blind Count UI)
    │   └── Resource: adjustments              -> inventory.adjustments.* (approve / reject)
    │
    ├── Prefix: /outbound | Name: outbound.*
    │   ├── Resource: orders (SO/Delivery)     -> outbound.orders.*
    │   ├── POST /orders/{outbound}/allocate   -> outbound.orders.allocate
    │   ├── GET|POST /picking/{pickList}       -> outbound.picking.execute (Guided Scan UI)
    │   ├── GET|POST /packing/{outbound}       -> outbound.packing.execute
    │   ├── POST /orders/{outbound}/dispatch   -> outbound.orders.dispatch
    │   └── GET  /orders/{outbound}/print-do   -> outbound.orders.print-do (PDF Surat Jalan)
    │
    └── Prefix: /reports | Name: reports.*
        ├── GET  /stock-card                   -> reports.stock-card
        ├── GET  /near-expiry                  -> reports.near-expiry
        └── GET  /audit-logs                   -> reports.audit-logs
```

### 5.2 Hierarki Folder View (`resources/views/`)
Desain Blade dipisahkan antara tampilan desktop administrasi dan tampilan ringkas *handheld scanner* untuk operator lapangan.

```text
resources/views/
├── layouts/
│   ├── app.blade.php               # Layout utama desktop (Sidebar, Topbar, Warehouse Switcher)
│   ├── scanner.blade.php           # Layout minimalis kontras tinggi untuk perangkat handheld barcode
│   ├── guest.blade.php             # Layout halaman login
│   └── pdf.blade.php               # Layout dasar dokumen cetak (Surat Jalan, Pick List, Label)
│
├── components/                     # Blade Anonymous Components yang dapat digunakan ulang
│   ├── badge-status.blade.php      # Badge warna otomatis berdasarkan Enum status
│   ├── barcode-input.blade.php     # Input khusus scanner dengan auto-focus & sound feedback (Alpine.js)
│   ├── modal-confirm.blade.php     # Modal konfirmasi aksi kritis (Approve, Dispatch, Cancel)
│   ├── pagination.blade.php
│   └── alert-flash.blade.php
│
├── partials/
│   ├── sidebar.blade.php           # Navigasi dinamis berdasarkan @can(...)
│   ├── topbar.blade.php            # Info user aktif & dropdown ganti gudang aktif
│   └── audit-history.blade.php     # Komponen riwayat perubahan dokumen
│
├── dashboard/
│   └── index.blade.php             # KPI Gudang (Inbound pending, Outbound to ship, Near-expiry alert)
│
├── master/
│   ├── warehouses/                 # index, create, edit
│   ├── locations/                  # zones, racks, bins, print-labels.blade.php
│   ├── products/                   # index, create, edit, show (beserta tab UoM & Batches)
│   └── users/                      # index, create, edit (penugasan Role & Warehouse Access)
│
├── inbound/
│   ├── orders/                     # index, create, show, receive.blade.php
│   ├── qc/                         # index, inspect.blade.php
│   └── putaway/                    # index, scan.blade.php (menggunakan layouts.scanner)
│
├── inventory/
│   ├── balances/                   # index.blade.php (Filter per Zone, Bin, SKU, Batch)
│   ├── ledger/                     # index.blade.php (Mutasi stok immutable)
│   ├── transfers/                  # index, create, show
│   ├── opnames/                    # index, create, show, blind-count.blade.php (layouts.scanner)
│   └── adjustments/                # index, create, show (tombol Approve/Reject dengan SoD check)
│
├── outbound/
│   ├── orders/                     # index, create, show
│   ├── picking/                    # index, scan.blade.php (Guided route picking - layouts.scanner)
│   ├── packing/                    # index, execute.blade.php
│   └── print/                      # pick-list-pdf.blade.php, delivery-order-pdf.blade.php
│
└── reports/
    ├── stock-card.blade.php
    ├── near-expiry.blade.php
    └── audit-logs.blade.php
```