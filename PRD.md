# PRD — Web POS Toko Kelontong Mandiri (PaaS Mandiri Dokploy)

## 1. Ringkasan Proyek
- **Nama Aplikasi:** Toko Kelontong Mandiri (Web POS)
- **Konteks:** Projek akhir jurusan SIJA — implementasi layanan *Platform-as-a-Service (PaaS)* mandiri berbasis Dokploy, Docker, dan Traefik HTTPS dengan alur CI/CD otomatis (`git push origin main` → Dokploy auto-build Dockerfile → auto-deploy).
- **Target Pengguna:** Kasir umum toko kelontong pada perangkat **Hybrid (dominan laptop 13–14 inci + nyaman disentuh di tablet)**.
- **Bahasa & Mata Uang:** 100% Bahasa Indonesia, mata uang Rupiah (`Rp 15.000`, tanpa desimal `,00`).
- **Lokasi Proyek Lokal:** `D:\projek-pos\pos-toko-kelontong` (kerangka awal Laravel 12).
- **Catatan Pengujian:** Tidak menggunakan MySQL lokal; verifikasi sintaks dilakukan lokal, sedangkan pengujian fungsional penuh dilakukan langsung di server Dokploy setelah deploy.

---

## 2. Tech Stack & Batasan Arsitektur (TERKUNCI)
Setiap agen/developer **WAJIB** mematuhi batasan berikut tanpa terkecuali:

| Lapisan | Teknologi Terkunci | Aturan Ketat |
| :--- | :--- | :--- |
| **Backend & View** | Laravel 12 Monolith, PHP 8.3, Blade | Tanpa SPA, tanpa API terpisah selain endpoint JSON ringan untuk checkout & detail struk. |
| **Frontend UI** | Tailwind CSS (CDN) + Alpine.js (CDN) | **DILARANG:** React, Vue, Livewire, Inertia, Vite, npm, `package.json` build step, atau bundler aset apa pun. |
| **Database** | MySQL 8.0 | Container terpisah di-provision via Dokploy. |
| **Cache & Session** | Redis 7 + paket `predis/predis` | Wajib `REDIS_CLIENT=predis`, `CACHE_STORE=redis`, `SESSION_DRIVER=redis`. |
| **Keamanan & Env** | Environment Variables (`.env`) | Host DB/Redis, kredensial, dan `APP_KEY` **hanya** dari `.env`, dilarang keras di-hardcode. |
| **Reverse Proxy** | Traefik HTTPS (Dokploy) | Aplikasi wajib mengaktifkan `trustProxies(at: '*')` dan memaksa skema URL `https` di environment `production`. |
| **Resource Target** | Server VM RAM 3 GB | Aplikasi wajib ringan, tanpa upload gambar produk, tanpa query N+1, tanpa library berat. |
| **Containerization** | Multi-stage Docker (`composer` + `serversideup/php:8.3-fpm-nginx`) | Tanpa Node.js di image produksi. |

---

## 3. Sistem Desain UI/UX & Strict Element Whitelist (Anti-AI-Slop)

### 3.1 Arah Visual
- **Mode:** Full Light Mode, lega, bersih, banyak *whitespace* (mengacu pada gaya tablet POS modern yang tenang dan cepat dipindai).
- **Palet Warna Ketat:**
  - Permukaan Utama (Rail, Panel Kanan, Kartu, Tabel): `#FFFFFF` (`bg-white`)
  - Kanvas Area Kerja: `#F8F9FA` (`bg-gray-50` / `bg-[#F8F9FA]`)
  - Garis Pemisah Halus: `#E5E7EB` (`border-gray-200` / `border-gray-100`)
  - Teks Utama: `#111827` (`text-gray-900`)
  - Teks Sekunder: `#6B7280` (`text-gray-500`)
  - **Aksen Tunggal:** Oranye Hangat `#F97316` (`orange-500` / hover `orange-600`, tint lembut `bg-orange-50`) khusus untuk menu aktif, nominal harga, dan tombol CTA utama.
  - **Status Kritis:** Merah `#DC2626` (`red-600`, latar halus `bg-red-50`) khusus indikator stok menipis (`< 5`) dan tombol hapus.
  - **Status Cache Aktif:** Titik hijau kecil `#16A34A` (`emerald-600`) di footer sistem.
- **Tipografi:** Google Fonts `Plus Jakarta Sans` (untuk seluruh UI) dengan `tabular-nums` pada semua angka Rupiah, stok, dan nomor invoice.
- **Ergonomi Hybrid:** Target klik/sentuh minimal tinggi `40px–44px`, setiap tombol memakai label teks Bahasa Indonesia yang jelas.

### 3.2 Strict Element Whitelist (Hanya Komponen Ini yang Boleh Dirender)
1. **Left Icon Rail (Global — Lebar ~84px, `bg-white`, `border-r border-gray-100`):**
   - Monogram/logo kecil "K" di bagian atas.
   - Tepat **3 tautan navigasi vertikal** (ikon garis tipis + label 1 kata): `Kasir`, `Barang`, `Riwayat`.
   - Di layar kecil/tablet portrait, rail tetap rapi atau menjadi top bar ringkas tanpa merusak layout.
2. **Banner Alert Stok Menipis (Global — Muncul di semua halaman bila ada produk berstok `< 5`):**
   - 1 baris ringkas dan tenang (tidak norak) menampilkan jumlah barang berstok `< 5` + tautan langsung ke halaman `Barang`.
   - Tidak dirender sama sekali jika seluruh produk berstok `>= 5`.
3. **Footer Status Sistem (Global — 1 baris tipis `text-xs text-gray-400` di dasar area kerja):**
   - Menampilkan persis dua informasi: `Sumber: Redis cache` atau `Sumber: Database` (dengan titik indikator warna) dan `Waktu respons: X ms`.
4. **Halaman Kasir (`/`):**
   - **Area Katalog (Kiri, ~65%):**
     - Bar pencarian tunggal (`Cari nama atau kode barang...`).
     - Grid 3 kolom (2 kolom di tablet) berisi **Kartu Produk Minimalis (`rounded-2xl bg-white p-5`)**.
     - Tiap kartu hanya berisi **3 baris informasi** (seluruh kartu bisa diklik untuk menambah ke keranjang):
       1. Kode barang kecil (`BRG-001`)
       2. Nama barang tegas (maks 2 baris)
       3. Baris bawah sejajar: Harga Rupiah oranye tebal (kiri) + info stok (kanan: teks abu `"Stok 18"` jika aman, atau badge merah halus `"Stok menipis • 3"` jika `< 5`, atau `"Habis"` jika `0` dan kartu nonaktif).
   - **Panel Pesanan / Keranjang (Kanan, ~35%, `bg-white`, menempel penuh kanan):**
     - Header: Judul `"Pesanan"` + tombol teks `"Kosongkan"`.
     - Daftar item: Nama barang, subtotal item, stepper minimalis `[- qty +]`, dan tombol hapus (`×`).
     - Bagian bawah (pembayaran):
       - Baris `Total` besar dan tebal.
       - 5 tombol nominal cepat sejajar: `Pas`, `10rb`, `20rb`, `50rb`, `100rb`.
       - Input angka `Uang Bayar (Rp)` + tampilan otomatis `Kembalian`.
       - 1 tombol CTA utama: `Bayar` (nonaktif jika keranjang kosong atau uang bayar < total).
   - **Overlay Pasca-Checkout:**
     - **Modal Struk:** Nomor invoice (`INV-YYYYMMDD-0001`), waktu transaksi, daftar item (`qty × harga = subtotal`), Total, Uang Bayar, Kembalian, tombol `Cetak Struk` (menggunakan `@media print` khusus area struk), dan tombol `Transaksi Baru`.
     - **Toast Stok Menipis:** Muncul di pojok kanan atas jika ada barang yang dibeli stoknya kini `< 5`.
5. **Halaman Daftar Barang (`/products`):**
   - Header: Judul `Daftar Barang` + tombol `+ Tambah Barang`.
   - Form pencarian sederhana (cari berdasarkan kode atau nama) + tombol `Reset` saat pencarian aktif.
   - Tabel bersih 5 kolom: `Kode`, `Nama Barang`, `Harga`, `Stok` (dengan badge `"Stok menipis"` jika `< 5`), `Aksi` (`Edit` dan `Hapus` dengan konfirmasi).
6. **Halaman Form Tambah / Edit Barang (`/products/create` & `/products/{product}/edit`):**
   - Tautan kembali `← Kembali ke Daftar Barang`.
   - Kartu form satu kolom (`max-w-xl`): `Kode Barang`, `Nama Barang`, `Harga (Rp)`, `Stok`, pesan validasi jelas di bawah input, tombol `Batal` & `Simpan`.
7. **Halaman Riwayat Transaksi (`/transactions`):**
   - Header: Judul `Riwayat Transaksi` + keterangan `"Menampilkan 10 transaksi terakhir"`.
   - Tabel bersih 7 kolom: `No. Invoice`, `Waktu`, `Total Item`, `Total Belanja`, `Uang Bayar`, `Kembalian`, `Aksi` (`Lihat Struk` yang membuka Modal Struk yang sama).

### 3.3 Blacklist Keras (DILARANG KERAS DIRENDER)
Agen coding **DILARANG** menambahkan elemen fiktif berikut di halaman mana pun:
- Sidebar gelap (`bg-zinc-900` / hitam), panel keranjang gelap, atau avatar/profil pengguna.
- Tombol `"+ Tambah"` di dalam kartu produk (seluruh kartu adalah area klik).
- Tab kategori barang, foto/gambar produk, atau deskripsi produk.
- Pajak/PPN, diskon/kupon, nama pelanggan, nomor meja, metode bayar QRIS/Kartu/Transfer/Split.
- Indikator palsu seperti *Scanner Ready*, *Register 04*, *Terminal ID*, *Scale*, *Shift Volume*, *Shortcut F1–F4*, *Hold Order*, atau *Refund*.

---

## 4. Arsitektur Data (MySQL 8.0)

### 4.1 Tabel `products`
| Kolom | Tipe | Aturan / Index |
| :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Primary Key, Auto Increment |
| `code` | `VARCHAR(32)` | `UNIQUE`, Indexed (contoh: `BRG-001`) |
| `name` | `VARCHAR(150)` | `NOT NULL`, Indexed untuk pencarian |
| `price` | `UNSIGNED INTEGER` | Harga satuan dalam Rupiah (bilangan bulat) |
| `stock` | `UNSIGNED INTEGER` | Default `0` |
| `created_at` / `updated_at` | `TIMESTAMP` | Standar Laravel |

### 4.2 Tabel `sales`
| Kolom | Tipe | Aturan / Index |
| :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Primary Key, Auto Increment |
| `invoice_number` | `VARCHAR(32)` | `UNIQUE` (format: `INV-YYYYMMDD-0001`) |
| `total_amount` | `UNSIGNED INTEGER` | Total belanja dalam Rupiah |
| `paid_amount` | `UNSIGNED INTEGER` | Uang bayar dari pelanggan |
| `change_amount` | `UNSIGNED INTEGER` | Kembalian (`paid_amount - total_amount`) |
| `created_at` / `updated_at` | `TIMESTAMP` | `created_at` di-index untuk query 10 terakhir |

### 4.3 Tabel `sale_items`
| Kolom | Tipe | Aturan / Index |
| :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Primary Key, Auto Increment |
| `sale_id` | `BIGINT UNSIGNED` | Foreign Key → `sales.id` (`ON DELETE CASCADE`) |
| `product_id` | `BIGINT UNSIGNED` | Foreign Key → `products.id` (`ON DELETE RESTRICT` atau `SET NULL` + snapshot) |
| `product_name` | `VARCHAR(150)` | Snapshot nama barang saat transaksi terjadi |
| `unit_price` | `UNSIGNED INTEGER` | Snapshot harga satuan saat transaksi terjadi |
| `quantity` | `UNSIGNED INTEGER` | Jumlah dibeli (`>= 1`) |
| `subtotal` | `UNSIGNED INTEGER` | `unit_price * quantity` |
| `created_at` / `updated_at` | `TIMESTAMP` | Standar Laravel |

> **Catatan Integritas:** Menyimpan `product_name` dan `unit_price` sebagai *snapshot* di `sale_items` (serta `product_id` nullable `ON DELETE SET NULL`) memastikan riwayat struk tetap utuh dan tidak rusak meskipun harga produk diubah atau produk dihapus di kemudian hari.

### 4.4 Data Awal (Database Seeder)
Seeder bersifat *idempotent* (`updateOrCreate` berdasarkan `code`) berisi **12 produk kelontong Indonesia realistis**, termasuk minimal **3 produk dengan stok `< 5`** (misal stok 2, 3, dan 4) agar fitur badge dan banner alert stok menipis langsung aktif saat demo pertama.

---

## 5. Spesifikasi Fungsional & Aturan Bisnis

1. **Manajemen Barang (CRUD):**
   - Validasi: `code` wajib unik (mengabaikan ID sendiri saat edit), `name` wajib diisi, `price` integer `>= 0`, `stock` integer `>= 0`.
   - Pencarian pada `code` dan `name` menggunakan query `LIKE`.
   - Setiap operasi `store`, `update`, atau `destroy` wajib menghapus/meng-invalidate cache katalog Redis.
2. **Kasir Satu Layar (Alpine.js):**
   - Katalog produk dari server dirender ke Blade/Alpine agar pencarian langsung (*instant client-side filtering*) dan penambahan item ke keranjang berjalan instan tanpa reload halaman.
   - Penambahan qty di keranjang dibatasi maksimal sesuai `stock` tersedia di katalog.
   - Tombol nominal cepat (`Pas`, `10rb`, `20rb`, `50rb`, `100rb`) mengisi input `Uang Bayar` secara langsung dan menghitung `Kembalian` secara reaktif.
3. **Checkout Atomik (`POST /pos/checkout`):**
   - Memvalidasi payload item (`product_id`, `quantity >= 1`) dan `paid_amount`.
   - Menjalankan seluruh proses dalam `DB::transaction()`:
     - Mengambil produk terkait dengan `lockForUpdate()` agar aman dari *race condition*.
     - Menghitung ulang total dari harga resmi di database (tidak mempercayai total dari client).
     - Menolak transaksi (HTTP `422`) dengan pesan jelas Bahasa Indonesia jika stok barang tidak mencukupi atau `paid_amount < total_amount`.
     - Membuat nomor invoice berurutan per hari (`INV-YYYYMMDD-0001`, reset ke `0001` setiap ganti tanggal sesuai zona waktu `Asia/Jakarta`).
     - Menyimpan `sales` dan `sale_items`, lalu mengurangi `products.stock` secara atomik.
   - Setelah transaksi *commit*: invalidate cache katalog Redis, kumpulkan daftar produk terdampak yang kini berstok `< 5`, dan kembalikan response JSON berisi data struk lengkap + array `low_stock_alerts` + stok terbaru.
4. **Alert Stok Menipis (`< 5`):**
   - **Banner Global:** Dihitung di layer shared view/View Composer agar otomatis muncul di semua halaman.
   - **Toast Checkout:** Ditampilkan otomatis oleh Alpine.js segera setelah checkout sukses jika `low_stock_alerts` tidak kosong.
5. **Riwayat Transaksi:**
   - Menampilkan maksimal **10 transaksi terbaru** (`latest()->limit(10)` dengan eager loading `items`).
   - Menyediakan aksi `Lihat Struk` yang menampilkan modal struk identik dengan modal checkout (termasuk tombol `Cetak Struk`).
6. **Cache Redis & Telemetry Footer:**
   - Katalog produk di-cache menggunakan `Cache::remember('pos:products:catalog', ...)` melalui driver `predis`.
   - Sistem mencatat secara akurat apakah data katalog pada request tersebut berasal dari **Redis cache** (cache hit) atau **Database** (cache miss / halaman non-cached), bukan nilai palsu/hardcoded.
   - Waktu respons diukur dalam milidetik (`ms`) sejak awal request (`LARAVEL_START`) hingga sebelum view dirender, lalu ditampilkan di footer semua halaman.
   - Penanganan aman: jika koneksi Redis sempat tidak siap, cache/telemetry tidak boleh membocorkan kredensial di pesan error.

---

## 6. Peta Routing Utama

| Method | URI | Fungsi |
| :--- | :--- | :--- |
| `GET` | `/` | Halaman Kasir satu layar (memuat katalog dari Redis cache) |
| `POST` | `/pos/checkout` | Proses checkout atomik (mengembalikan JSON struk + alert stok) |
| `GET` | `/products` | Daftar barang + pencarian |
| `GET` | `/products/create` | Form tambah barang |
| `POST` | `/products` | Simpan barang baru + invalidate cache |
| `GET` | `/products/{product}/edit` | Form edit barang |
| `PUT` | `/products/{product}` | Perbarui barang + invalidate cache |
| `DELETE` | `/products/{product}` | Hapus barang + invalidate cache |
| `GET` | `/transactions` | Halaman riwayat 10 transaksi terakhir |
| `GET` | `/transactions/{sale}` | Endpoint JSON detail struk transaksi (untuk modal "Lihat Struk") |

---

## 7. Infrastruktur & Deployment Dokploy (Produksi)
- **Dockerfile (Multi-Stage, Tanpa Node.js):**
  - Stage 1 (`composer:2`): salin `composer.json` & `composer.lock`, jalankan `composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist`.
  - Stage 2 (`serversideup/php:8.3-fpm-nginx`): salin aplikasi & folder `vendor/` dari Stage 1, atur permission `storage` & `bootstrap/cache`, sertakan `deploy.sh` sebagai entrypoint/post-start atau perintah release.
- **`.dockerignore`:** mengecualikan `.git`, `.env`, `node_modules`, `vendor`, `storage/logs/*`, `tests`, dan file lokal IDE agar image build cepat dan bersih.
- **`deploy.sh`:** menjalankan `php artisan migrate --force` dan `php artisan config:cache` (serta seeding opsional/terkendali tanpa menduplikasi data).
- **Environment Variable Wajib di Dokploy:**
  `APP_NAME`, `APP_ENV=production`, `APP_KEY`, `APP_DEBUG=false`, `APP_URL=https://...`, `APP_TIMEZONE=Asia/Jakarta`, `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT=3306`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `REDIS_CLIENT=predis`, `REDIS_HOST`, `REDIS_PORT=6379`, `REDIS_PASSWORD`, `CACHE_STORE=redis`, `SESSION_DRIVER=redis`.

---

## 8. Roadmap Implementasi Antigravity (6 Prompt Berurutan)
- **Prompt 0:** Aturan global, pembacaan `PRD.md`, dan verifikasi konfigurasi dasar (proxy HTTPS, timezone, `predis/predis`).
- **Fase 1:** Migrasi (`products`, `sales`, `sale_items`), Model Eloquent + relasi, dan `ProductSeeder` idempotent.
- **Fase 2:** Layout utama (`layouts/app.blade.php` dengan Strict UI Whitelist), CRUD Barang lengkap + pencarian + badge stok menipis.
- **Fase 3:** Halaman Kasir satu layar (Alpine.js), Checkout atomik (`DB::transaction`, `INV-YYYYMMDD-0001`), Modal Struk siap cetak, dan Halaman Riwayat 10 transaksi terakhir.
- **Fase 4:** Alert stok menipis global (banner semua halaman + toast pasca-checkout) + Redis Cache (`Cache::remember`, invalidasi otomatis) + Telemetry footer (`Sumber: Redis cache / Database` & `ms`).
- **Fase 5:** `Dockerfile` multi-stage, `.dockerignore`, `deploy.sh`, dan verifikasi kesiapan deploy ke Dokploy via GitHub `main`.