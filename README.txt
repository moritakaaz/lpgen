LP Generator
============

LP Generator dipasang langsung di web target. Tidak ada fitur ekspor.
Halaman digenerate otomatis ke folder penyimpanan di server, dan URL
publik tetap domain.com/slug/ lewat rewrite internal.

Tutorial interaktif
Saat pertama dibuka, tur interaktif berjalan otomatis dan menyorot
elemen UI satu per satu, termasuk preset CMS, folder penyimpanan
tersembunyi, generate otomatis, dan status generate. Tur bisa diulang
dari tombol Panduan, yang juga berisi checklist latihan yang tercentang
otomatis dan panduan tertulis lengkap.

Cara pasang
1. Unggah folder lpgen satu tingkat di bawah document root web target.
   WordPress dan PHP polos: public_html/lpgen. Laravel dan CodeIgniter:
   public/lpgen. Drupal Composer: web/lpgen. Magento: pub/lpgen.
2. Jangan pindahkan folder lpgen ke folder uploads karena eksekusi PHP
   di uploads sering dimatikan hosting.
3. Buka https://domainkamu/lpgen/generator.php dan buat kata sandi
   generator yang kuat. Subfolder boleh diganti nama yang tidak mudah
   ditebak.
4. Ikuti tur interaktif yang berjalan otomatis.
5. Isi Domain dasar dengan alamat web target.
6. Buka tab Generate, pilih preset CMS, lalu periksa folder penyimpanan.
7. Isi data lewat Impor MD, manual, Array, dataset, atau sitemap.
   Setiap perubahan digenerate otomatis selama tidak ada kesalahan.

Yang terjadi saat generate
- Halaman ditulis ke folder penyimpanan: slug/index.html dan
  slug/amp/index.html, assets/, sitemap-lp.xml, nginx-lpgen.txt,
  webconfig-lpgen.txt.
- Pada Apache dan LiteSpeed, blok rewrite digabung otomatis ke .htaccess
  document root di atas blok CMS atau framework, di antara penanda BEGIN
  dan END LP Generator. File lama dicadangkan sebagai
  .htaccess.lpgen-bak bertanggal sebelum diubah.
- Pada Nginx, admin meng-include nginx-lpgen.txt ke server block. Pada
  IIS, admin menggabung webconfig-lpgen.txt ke web.config.
- Baris Sitemap ditambahkan ke robots.txt bila belum ada, dengan cadangan.
- index.php dan file aplikasi lain tidak ditimpa.
- PrestaShop bisa menulis ulang .htaccess saat pengaturan SEO disimpan,
  jalankan Generate Sekarang lagi setelah itu.

Catatan
- Folder penyimpanan harus berada di dalam document root agar rewrite
  bisa melayaninya.
- Slug LP tidak boleh bentrok dengan halaman CMS yang sudah ada.
- Daftarkan https://domainkamu/sitemap-lp.xml di Google Search Console.
- CMS hosted tanpa akses server seperti Wix tidak bisa dipasangi.

Domain tujuan dan Daftar Pilihan
Domain dasar adalah alamat web ini (canonical dan sitemap). Domain tujuan adalah alamat web akhir tempat tombol dan kartu Daftar pilihan mengarah. Isi path seperti /login pada tombol atau pilihan, dan generator menggabungkannya ke domain tujuan. URL lengkap dipakai apa adanya.
