# Sistem Pakar Kelayakan Kredit (Credit Eligibility Expert System)

Sistem Pakar ini dibangun menggunakan **Laravel 12** dan **MongoDB** untuk mengevaluasi kelayakan kredit nasabah menggunakan metode **Forward Chaining**. Sistem menganalisa data finansial nasabah berdasarkan aturan-aturan (rules) yang dinamis.

## 📋 Prerequisites (Prasyarat)

Sebelum memulai, pastikan Anda telah menginstal software berikut di komputer Anda:

1.  **PHP** >= 8.2
2.  **Composer** (Manajer dependensi PHP)
3.  **Node.js** & **NPM**
4.  **MongoDB** (Pastikan service MongoDB sudah berjalan, default port: 27017)

## 🚀 Installation (Instalasi)

Ikuti langkah-langkah berikut untuk menjalankan project ini di komputer lokal Anda:

1.  **Clone Repository**
    ```bash
    git clone https://github.com/KenJaya270/sistem-pendukung-keputusan-kelayakan-kredit.git
    cd sistem-pendukung-keputusan-kelayakan-kredit
    ```

2.  **Install Dependencies**
    Install dependensi PHP dan JavaScript:
    ```bash
    composer install
    npm install
    ```

3.  **Environment Configuration**
    Duplikat file konfigurasi `.env.example` menjadi `.env`:
    ```bash
    cp .env.example .env
    ```

4.  **Generate Application Key**
    ```bash
    php artisan key:generate
    ```

5.  **Konfigurasi Database (MongoDB)**
    Buka file `.env` dan sesuaikan konfigurasi database Anda. Pastikan driver `mongodb` dipilih:

    ```env
    DB_CONNECTION=mongodb
    DB_HOST=127.0.0.1
    DB_PORT=27017
    DB_DATABASE=project_uas
    DB_USERNAME=
    DB_PASSWORD=
    ```
    *Catatan: Jika MongoDB Anda tidak menggunakan username/password (default localhost), kosongkan bagian username dan password.*

6.  **Build Assets**
    Compile aset frontend (Vite):
    ```bash
    npm run build
    ```

7.  **Database Seeding (PENTING)**
    Sistem ini membutuhkan data *rules* (aturan) agar dapat berfungsi. Jalankan perintah berikut untuk mengisi database dengan data awal (termasuk rules dari `database/data/rules.json`):
    ```bash
    php artisan db:seed
    ```

8.  **Jalankan Aplikasi**
    ```bash
    php artisan serve
    ```
    Akses aplikasi di: `http://localhost:8000`

## 💡 Usage (Cara Pemakaian)

### Fitur Utama: Analisa Kelayakan
Sistem ini menggunakan *Inference Engine* untuk menentukan apakah nasabah LAYAK, PERTIMBANGAN, atau TIDAK LAYAK mendapatkan kredit.

1.  **Halaman Utama / Input Data**
    - Buka halaman utama aplikasi.
    - Masukkan data finansial nasabah, seperti:
        - Total Debit (Pemasukan)
        - Total Kredit (Pengeluaran)
        - Jumlah Bulan Aktif
        - Saldo Akhir, dll.

2.  **Proses Analisa**
    - Klik tombol **"Cek Kelayakan"** (atau sejenisnya).
    - Sistem akan memproses data menggunakan algoritma **Forward Chaining**:
        - **Fakta Turunan**: Menghitung rasio debit/kredit dan rata-rata pendapatan.
        - **Aturan Intermediate**: Mengevaluasi aturan perantara (contoh: menentukan status *Balance* apakah High/Low).
        - **Aturan Final**: Mengevaluasi kesimpulan akhir berdasarkan fakta-fakta yang terkumpul.

3.  **Hasil Analisa**
    Sistem akan menampilkan:
    - **Status Kelayakan**: `LAYAK`, `PERTIMBANGAN`, atau `TIDAK_LAYAK`.
    - **Confidence Factor (CF)**: Tingkat kepercayaan sistem terhadap keputusan tersebut.
    - **Alasan/Penjelasan**: Daftar aturan yang terpenuhi yang mendasari keputusan tersebut.

## 🛠️ Struktur Project

-   **`app/Services/InferenceEngine.php`**: Inti logika sistem pakar. Menangani forward chaining dan evaluasi rules.
-   **`database/data/rules.json`**: File master data yang berisi aturan-aturan (rules) sistem pakar.
-   **`database/seeders/RuleSeeder.php`**: Script untuk import `rules.json` ke dalam MongoDB.

`## Instalasi MongoDB di Laravel Menggunakan Laragon
-   Silahkan ekstrak file .zip MongoDB yang sudah saya sediakan di repo ini bernama **`php_mongodb-2.1.4-8.3-ts-vs16-x64.zip`**
-   Ambil file php_mongodb.dll dan copy ke folder **`C:\laragon\bin\php\php-8.3.16-Win32-vs16-x64\ext\`**
- Edit php.ini yang terletak di: **`C:\laragon\bin\php\php-8.3.16-Win32-vs16-x64\php.ini`**
- uncomment baris ini: **`extension=php_mongodb.dll`** (hilangkan titik koma di depannya)
- restart laragon`

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
