# Lab Sheet Pertemuan 1: Paradigma Pemrograman Berorientasi Objek

## Identitas Mahasiswa
- **Nama:** Ega Apriliani
- **NIM:** 24.24.032958
- **Kelas:** B (Online)
- **Program Studi:** Pendidikan Teknologi Informasi
- **Fakultas:** Fakultas Bahasa, Ilmu Pengetahuan, dan Teknologi
- **Universitas:** Universitas Muhammadiyah Palangkaraya

## Struktur File
- `prosedural.php` — Implementasi gaya pemrograman prosedural menggunakan array asosiatif dan `foreach` untuk data 3 buku (`judul`, `penulis`, `tahun`).
- `Buku.php` — Definisi `class Buku` dengan properti, `__construct(string $judul, string $penulis, int $tahun)`, dan method `info(): string`.
- `index.php` — Instansiasi 3 object `Buku` dan pemanggilan method `info()`.

## 3 Perbedaan Gaya Prosedural dan OOP yang Dirasakan
1. **Penggabungan Data dan Perilaku:** Pada gaya prosedural, data buku disimpan dalam array dan diolah menggunakan blok perulangan/fungsi terpisah, sedangkan pada OOP data (properti) dan perilaku (`info()`) disatukan dalam satu `class Buku`.
2. **Keamanan Tipe dan Konsistensi Data:** Menggunakan `class` dan `constructor` berparameter tipe (`string $judul`, `string $penulis`, `int $tahun`) membuat struktur setiap objek lebih seragam dan konsisten dibandingkan array asosiatif biasa.
3. **Kemudahan Pengembangan dan Pemeliharaan:** Saat menambahkan aturan atau format tampilan baru, pendekatan OOP lebih rapi karena method dapat dikelola langsung di dalam class tanpa mengubah struktur pengolahan data di banyak tempat.
