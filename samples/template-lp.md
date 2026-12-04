# LP Generator MD

<!--
Instruksi untuk AI agent:
Isi file ini menjadi data landing page yang lengkap, lalu keluarkan hanya isi file MD ini.
Aturan:
1. Jangan mengubah nama field, nama bagian, dan urutan bagian.
2. Slug ditulis huruf kecil dengan tanda hubung, tanpa spasi.
3. Satu halaman untuk satu maksud pencarian. Kata kunci utama dipakai wajar di slug, title, meta, h1, dan awal description.
4. Title maksimal sekitar 60 karakter. Meta description satu sampai dua kalimat.
5. URL gambar dan canonical harus absolut https://. URL tombol boleh berupa path seperti /login yang digabung ke money_domain. URL Daftar pilihan harus URL lengkap diawali https://.
6. Gambar memakai URL absolut. Banner hero, banner popup, dan gambar sorotan memakai gambar persegi 1080 x 1080.
7. FAQ dan ulasan harus sesuai isi halaman yang terlihat. Jangan menulis klaim yang tidak dapat dibuktikan.
8. Bagian yang tidak dipakai boleh dikosongkan barisnya, tetapi judul bagiannya tetap ditulis.
9. Untuk menambah halaman, salin blok "## Halaman:" beserta seluruh bagiannya.
10. Frasa pada bagian Array adalah daftar kata kunci calon halaman baru, satu frasa per baris.
11. Bagian Daftar Pilihan berisi kartu tautan keluar ke URL tujuan lain. Format tiap baris: Nama | URL tujuan lengkap | Tag | Keterangan | URL gambar persegi. URL tujuan wajib diawali https://. Gambar boleh dikosongkan.
12. Field bot_title dan bot_h1 serta bagian Intro Bot, Artikel Bot, dan Penutup Bot adalah tulisan khusus file bot. Kosongkan bila file bot cukup memakai teks manusia. Tulisan bot boleh beda kata dan gaya, tetapi fakta, angka, dan tautan harus sama dengan halaman manusia. Judul bot dan H1 bot harus memuat brand atau kata kunci halaman. Artikel Bot ditulis dengan subjudul #### dan paragraf biasa, minimal 200 karakter dan setidaknya 40 persen dari artikel manusia.
-->
money_domain: https://tujuan.example
domain: https://domain-anda.id
template: emas
amp: ya
mobile_amp: ya
fx: ya
bot_parity: fleksibel
verify_google: 
verify_bing: 
verify_yandex: 
verify_pinterest: 
verify_naver: 
verify_baidu: 
indexnow_key: 
indexnow_auto: ya
verify_file: 

## Halaman: slug-halaman-pertama
brand: Nama Brand Anda
title: Judul halaman maksimal sekitar 60 karakter
meta: Meta description satu sampai dua kalimat yang merangkum isi halaman.
h1: Judul utama yang terlihat di halaman
bot_title: Nama Brand Anda - Ringkasan Judul Halaman untuk Pembaca
bot_h1: Judul Utama Nama Brand Anda
subtitle: Subjudul singkat di bawah judul utama
description: Paragraf pembuka halaman. Tulis dua sampai empat kalimat yang menjelaskan isi halaman dan langkah berikutnya untuk pengunjung.
keyword: kata kunci utama halaman
keywords2: kata kunci tambahan satu, kata kunci tambahan dua
button1_text: LOGIN
button1_url: https://domain-anda.id/login
button2_text: DAFTAR
button2_url: https://domain-anda.id/daftar
canonical: auto
popup: ya
popup_desc: [Teks deskripsi di bawah judul popup. Kosongkan untuk memakai subtitle.]
image_logo: https://domain-anda.id/gambar/logo.png
image_guidelines: https://domain-anda.id/gambar/guidelines.png
image_provider: https://domain-anda.id/gambar/provider.png
image_hero: https://domain-anda.id/gambar/banner-utama.jpg
image_hero_alt: Teks alt banner utama
image_popup: https://domain-anda.id/gambar/banner-popup.jpg
image_popup_alt: Teks alt banner popup
image_hl0: https://domain-anda.id/gambar/sorotan-1.jpg
image_hl1: https://domain-anda.id/gambar/sorotan-2.jpg
image_hl2: https://domain-anda.id/gambar/sorotan-3.jpg
image_svc0: https://domain-anda.id/gambar/ikon-1.png
image_svc1: https://domain-anda.id/gambar/ikon-2.png
image_svc2: https://domain-anda.id/gambar/ikon-3.png
image_av0: https://domain-anda.id/gambar/avatar-1.jpg
image_av1: https://domain-anda.id/gambar/avatar-2.jpg
image_av2: https://domain-anda.id/gambar/avatar-3.jpg
fit_hero: kotak
fit_popup: kotak
fit_hl0: kotak

### Info
- Label info satu: Nilai info satu
- Label info dua: Nilai info dua
- Label info tiga: Nilai info tiga
- Label info empat: Nilai info empat
- Label info lima: Nilai info lima
- Label info enam: Nilai info enam

### Manfaat
- Manfaat pertama yang dirasakan pengunjung
- Manfaat kedua yang dirasakan pengunjung
- Manfaat ketiga yang dirasakan pengunjung
- Manfaat keempat yang dirasakan pengunjung

### Artikel
#### Judul bagian artikel pertama
Paragraf artikel pertama. Tulis penjelasan yang membantu pengunjung memahami topik halaman ini sebelum mengambil langkah berikutnya.
#### Judul bagian artikel kedua
Paragraf artikel kedua. Lanjutkan penjelasan dengan contoh nyata dan tutup dengan arahan yang jelas.
#### Judul bagian artikel ketiga
Paragraf artikel ketiga. Ringkas poin terpenting dan arahkan pengunjung ke tombol atau halaman terkait.

### Intro Bot
Paragraf pembuka khusus file bot. Sampaikan isi halaman dan langkah berikutnya untuk pengunjung dengan kalimat yang ringkas dan jelas.

### Artikel Bot
#### Penjelasan Awal untuk Pembaca
Tulis ulang penjelasan artikel manusia dengan kata sendiri. Bantu pengunjung memahami topik halaman ini sejak awal, dengan fakta yang sama persis seperti artikel manusia.
#### Contoh dan Arahan Berikutnya
Lanjutkan dengan contoh nyata yang sama seperti artikel manusia, lalu tutup dengan arahan yang jelas menuju tombol atau halaman terkait.
#### Ringkasan Poin Penting
Ringkas poin terpenting dari artikel manusia tanpa menambah angka atau tautan baru, lalu arahkan pengunjung ke langkah berikutnya.

### Penutup Bot
Terima kasih sudah membaca ringkasan halaman ini. Lanjutkan ke tombol utama bila Anda siap memulai langkah berikutnya.

### FAQ
- Pertanyaan pertama yang sering diajukan? | Jawaban pertama yang singkat dan jelas.
- Pertanyaan kedua yang sering diajukan? | Jawaban kedua yang singkat dan jelas.
- Pertanyaan ketiga yang sering diajukan? | Jawaban ketiga yang singkat dan jelas.
- Pertanyaan keempat yang sering diajukan? | Jawaban keempat yang singkat dan jelas.
- Pertanyaan kelima yang sering diajukan? | Jawaban kelima yang singkat dan jelas.
- Pertanyaan keenam yang sering diajukan? | Jawaban keenam yang singkat dan jelas.
- Pertanyaan ketujuh yang sering diajukan? | Jawaban ketujuh yang singkat dan jelas.

### Ulasan
- Nama Pengulas 1 | Teks ulasan pertama yang sesuai pengalaman pengunjung. | 2026-01-01
- Nama Pengulas 2 | Teks ulasan kedua yang sesuai pengalaman pengunjung. | 2026-01-02
- Nama Pengulas 3 | Teks ulasan ketiga yang sesuai pengalaman pengunjung. | 2026-01-03
- Nama Pengulas 4 | Teks ulasan keempat yang sesuai pengalaman pengunjung. | 2026-01-04
- Nama Pengulas 5 | Teks ulasan kelima yang sesuai pengalaman pengunjung. | 2026-01-05
- Nama Pengulas 6 | Teks ulasan keenam yang sesuai pengalaman pengunjung. | 2026-01-06

### Jadwal
- Senin | 90 | Contoh
- Selasa | 88 | Contoh
- Rabu | 92 | Contoh
- Kamis | 85 | Contoh
- Jumat | 89 | Contoh
- Sabtu | 91 | Contoh
- Minggu | 87 | Contoh

### Kuis
- Pertanyaan kuis pertama? | Pilihan satu; Pilihan dua; Pilihan tiga | Teks hasil yang tampil setelah pengunjung memilih.
- Pertanyaan kuis kedua? | Pilihan satu; Pilihan dua; Pilihan tiga | Teks hasil yang tampil setelah pengunjung memilih.
- Pertanyaan kuis ketiga? | Pilihan satu; Pilihan dua; Pilihan tiga | Teks hasil yang tampil setelah pengunjung memilih.

### Popup Info
- Label popup satu: Nilai popup satu
- Label popup dua: Nilai popup dua
- Label popup tiga: Nilai popup tiga
- Label popup empat: Nilai popup empat

### Daftar Pilihan
- Nama pilihan | https://domain-tujuan.com/path-tujuan | Tag singkat | Keterangan singkat | https://contoh.id/gambar-persegi.webp

### Tautan Terkait
- teks tautan ke halaman lain | https://domain-anda.id/halaman-lain/
- teks tautan kedua | https://domain-anda.id/halaman-kedua/

## Halaman: slug-halaman-kedua
brand: Nama Brand Anda
title: Judul halaman kedua
meta: Meta description halaman kedua.
h1: Judul utama halaman kedua
subtitle: Subjudul halaman kedua
description: Paragraf pembuka halaman kedua.
keyword: kata kunci halaman kedua
keywords2: kata kunci tambahan
button1_text: LOGIN
button1_url: https://domain-anda.id/login
button2_text: DAFTAR
button2_url: https://domain-anda.id/daftar
canonical: auto
popup: tidak
image_hero: https://domain-anda.id/gambar/banner-kedua.jpg

### Info
- Label info: Nilai info

### Manfaat
- Manfaat halaman kedua

### Artikel
#### Judul artikel halaman kedua
Paragraf artikel halaman kedua.

### FAQ
- Pertanyaan halaman kedua? | Jawaban halaman kedua.

### Ulasan
- Nama Pengulas | Teks ulasan halaman kedua. | 2026-01-07

### Popup Info
- Label popup: Nilai popup

### Tautan Terkait
- teks tautan ke halaman pertama | https://domain-anda.id/slug-halaman-pertama/

## Array
- frasa kata kunci calon halaman satu
- frasa kata kunci calon halaman dua
- frasa kata kunci calon halaman tiga
