# EcoReport

Aplikasi pelaporan dan tindak lanjut sampah berbasis Laravel, menggunakan dataset laporan sampah anonim.

## Tema
Pelaporan sampah dan tindak lanjut petugas. Alur utama: warga membuat laporan, petugas memperbarui status, warga melihat riwayat.

## Instalasi
```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Akun demo
- Petugas: `officer@demo.local` / `password`
- Warga: `citizen@demo.local` / `password`

## Dataset
Seeder membaca 500 baris pertama dari `../get_it_done_illegal_dumping_requests_datasd.csv` dan memetakannya ke tabel `reports`. CSV berisi data anonim; akun yang digunakan aplikasi sintetis.

## Peran
- **Citizen:** daftar/login, membuat laporan, mengubah/menghapus laporan berstatus `New`, dan melihat laporan miliknya/laporan anonim.
- **Officer:** melihat semua laporan, mengubah status, memeriksa/menghapus laporan, dan menulis tindak lanjut.

## Kontribusi orisinal
Deteksi laporan berdekatan berdasarkan kesamaan `issue_type` dan koordinat mendekati ±0.002 lintang/bujur. Laporan baru ditautkan ke laporan lama yang belum ditutup.

## Entitas
`users`, `reports`, `report_updates`. Relasi: satu user memiliki banyak report; satu report memiliki banyak update; satu report dapat merujuk report lain.

## Pengujian
```bash
php artisan test
```

Hasil terbaru: 13 pengujian lulus dan 32 assertion lulus. Pengujian mencakup login, registrasi, validasi, CRUD, otorisasi, status petugas, duplikasi, hapus, koordinat tidak valid, dan penutupan laporan.

## Penggunaan AI
AI generatif digunakan untuk membantu struktur MVC, kerangka pengujian, dan dokumentasi. Semua kode diverifikasi melalui migrasi, seeder, dan PHPUnit.
