Kesalahan pertama: Logika login Yoga hanya mengecek "Apakah email ini ada di database?". Kalau ada, langsung diizinkan masuk tanpa mengecek kecocokan password.
Kesalahan kedua: Rute URL untuk fitur admin dibiarkan telanjang tanpa penjaga. Siapa saja yang iseng mengetik URL /admin di browser langsung tembus.
Kesalahan ketiga: Yoga menyimpan teks password persis seperti yang diketik user saat register (misal: "kucing123"). Jika database bocor, semua akun hangus.
