Fungsi folder dan file
1.)index.php: router/front controller; membaca action dan memanggil controller.
2.)config/: konfigurasi aplikasi, terutama koneksi database.
3.)controllers/:
	*DokterController.php: mengambil dan menampilkan data dokter.
	*AntreanController.php: mengatur form booking, penyimpanan, kuota, dan tiket.
4.)models/:
	*Dokter.php: query data/kuota dokter.
	*Antrean.php: query dan penyimpanan data antrean.
	*Pasien.php: saat ini kosong dan belum dipakai secara terstruktur.
5.)views/: tampilan HTML:
6.)dokter/: daftar dokter.
7.)antrean/: form booking dan tiket.
8.)templates/: header dan footer bersama.
9.)assets/: aset aplikasi, seperti CSS.
10.)css/: folder CSS kedua; perlu diperiksa apakah masih dipakai atau duplikat.
11.)siklinik_db.sql: struktur dan data awal tabel/database.
12.)Readme.txt: dokumentasi alur aplikasi.