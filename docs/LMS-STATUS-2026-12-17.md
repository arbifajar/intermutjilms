# Status LMS — 17 Desember 2026

## Kesimpulan saat pemeriksaan

Aplikasi lokal sudah dapat dijalankan. Alur conversation diuji melalui browser pada database uji terpisah: login siswa, membuka topik dari dashboard, memulai sesi, mengirim pesan, menerima balasan demo, menyelesaikan modul, dan memuat ulang riwayat.

**Percakapan dengan provider AI nyata belum terverifikasi dan belum dapat digunakan dengan konfigurasi yang diperiksa:** key Gemini, Groq, OpenAI, dan Google TTS masih kosong. Database utama memiliki 7 modul conversation dan 7 skenario yang cocok. Mode demo database utama tetap OFF.

Server pengembangan lokal dijalankan pada http://127.0.0.1:8000. Ini bukan deployment publik. Server/database demo sementara dihentikan setelah pengujian.

## Prioritas conversation yang diselesaikan

- Tautan View Modules dan View All Subjects pada dashboard diperbaiki ke route yang tersedia.
- Awal percakapan menggunakan pesan pembuka tersimpan sehingga tidak memerlukan panggilan AI.
- Setiap kiriman memakai request UUID, lock sesi, dan balasan tersimpan. Retry dengan UUID yang sama tidak memanggil AI kembali.
- Pesan gagal tidak menghabiskan giliran atau menyimpan setengah percakapan.
- Provider dipilih menurut AI_PROVIDERS. Key kosong dilewati; timeout, kuota, error, balasan kosong, atau respons grading invalid dapat beralih ke provider berikutnya.
- Input maksimal 1.500 karakter; riwayat yang dikirim maksimal 12 pesan dan anggaran 10.000 byte, dengan skenario dibatasi terpisah. Riwayat lengkap tetap disimpan di database.
- Output chat dibatasi 300 token secara default. Groq GPT-OSS menggunakan batas 1.024 termasuk reasoning dan reasoning effort low. Batas output bukan jumlah token aktual yang pasti ditagihkan.
- Tidak ada panggilan AI untuk setiap hasil sementara STT. Siswa memeriksa teks dan menekan kirim.
- STT dan TTS browser tersedia sesuai dukungan perangkat; Google TTS opsional. Mode ketik tetap tersedia bila mikrofon gagal.
- Penilaian AI dilakukan setelah selesai, melalui antrean, bukan setiap giliran. Rubrik menghasilkan nilai dari empat kategori 0–25. Transkrip grading dibatasi 24.000 byte; transkrip terlalu panjang atau layanan gagal memerlukan review guru, tanpa membuat nilai nol palsu.
- Gangguan antrean penilaian tidak lagi mengubah chat yang sudah tersimpan menjadi respons gagal.
- Log usage menyimpan provider/model/jumlah token yang dilaporkan provider, tanpa key dan isi dialog. Efisiensi biaya nyata belum diukur karena key belum tersedia.

## Pengujian

- Pengujian gabungan sebelum perbaikan terakhir: **36 tes lulus, 234 assertions**.
- Pengujian khusus percakapan setelah perbaikan antrean: **17 tes lulus, 87 assertions**.
- Cakupan khusus: fallback quota/timeout/empty response, idempotensi, lock, pembatasan konteks, kepemilikan/enrollment/urutan, TTS gagal, completion, queue gagal.
- Browser menggunakan Laravel dan JavaScript aplikasi sungguhan dengan database uji dan mode demo, tanpa panggilan provider.
- Viewport 390×844 dan 320×640: tidak ada overflow horizontal; input berada dalam viewport.
- Setelah reload, satu sesi dengan tiga pesan tetap ditampilkan dan input terkunci karena selesai.
- Bukti: [percakapan ponsel selesai](screenshots/conversation-tested-2026-12-17.jpg).
- Belum teruji: respons AI/TTS nyata, kualitas pedagogis model, mikrofon/keyboard fisik Android/iOS. Pengujian demo tidak membuktikan kualitas provider.

## Mengaktifkan AI nyata

Isi minimal satu key langsung dalam .env; dua atau lebih diperlukan untuk fallback. Jangan menaruh key di chat atau commit Git.

    GEMINI_API_KEY=...
    GROQ_API_KEY=...
    OPENAI_API_KEY=...
    AI_PROVIDERS=gemini,groq,openai
    DEMO_MODE=false

Gunakan nama model yang tersedia untuk akun/provider Anda. Model dapat diganti melalui GEMINI_MODEL, GROQ_MODEL, OPENAI_MODEL tanpa mengubah kode.

    php artisan config:clear
    php artisan conversation:check

Perintah pemeriksaan hanya menampilkan status konfigurasi, nama model, dan kesiapan schema, tanpa mengungkap key. Untuk uji koneksi dengan satu prompt kecil per provider yang terisi:

    php artisan conversation:check --probe

Opsi --probe menggunakan token API; tidak mengirim transkrip siswa. Probe tetap dapat dilewati oleh cooldown provider setelah kegagalan sebelumnya.

Untuk menjalankan penilaian otomatis:

    php artisan queue:work database --sleep=3 --tries=3 --timeout=55

Sesudah perubahan konfigurasi pada worker yang sudah berjalan:

    php artisan queue:restart

Tanpa worker, chat tetap dapat selesai, sementara penilaian menunggu. Guru dapat menilai atau mencoba ulang dari Assessments → subject → Scores → detail siswa. Untuk akses ponsel di server publik gunakan HTTPS; localhost pada komputer bukan alamat yang bisa dibuka langsung dari ponsel lain.

## Kelanjutan audit sebelumnya

- Role middleware membatasi admin/guru/siswa; guru dibatasi ke sekolahnya pada daftar, perubahan siswa, penilaian, dan ekspor.
- Pretest → materi → posttest, modul berurutan, dan exam setelah seluruh modul ditegakkan di server.
- Pembukaan halaman hanya mencatat kunjungan. Completion menggunakan completed_at yang terverifikasi.
- Jawaban esai menunggu nilai guru; nilai pilihan ganda dan rapor dinormalisasi ke 0–100. Jawaban duplikat tidak dijumlahkan.
- Sertifikat/rapor topik hanya dibuka setelah seluruh pembelajaran dan penilaian siap. Nilai akhir menghitung setiap modul dan exam sekali.
- Bobot esai dapat diatur pada editor soal; video menggunakan URL embed YouTube yang tervalidasi.
- Logout dan penghapusan memakai request terlindungi CSRF, bukan GET.
- Secret API kutipan yang tertanam pada source dihapus; dashboard memakai kutipan lokal. Key lama tersebut perlu dirotasi di penyedianya apabila masih aktif.
- PDF telah diuji melalui endpoint; pemeriksaan visual menyeluruh PDF ditunda untuk memprioritaskan conversation.

## Database lokal dan progres lama

Migrasi request_id serta verified_learning_progress telah diterapkan. Backup sebelum perubahan lanjutan:

    storage/app/private/database-before-lms-recovery-20261215-085138.sqlite

Sesuai pilihan pengguna, progres lama diverifikasi berdasarkan jawaban/riwayat. Rekonsiliasi dengan cutoff backup 2026-12-15 08:51:38 telah diterapkan:

- 74 tes terverifikasi.
- 370 jawaban pilihan ganda dihitung ulang dari bobot soal.
- 0 modul memiliki bukti lengkap yang memenuhi kriteria seluruh tahap.
- Kunjungan dan jawaban historis tetap disimpan; modul yang belum terbukti selesai tetap perlu dikerjakan.
- Jawaban lengkap pre/post menjadi bukti tidak langsung tahap materi. Esai tetap memerlukan grading yang dapat diverifikasi.

Perintah rekonsiliasi bersifat dry run tanpa --apply. Jangan mengganti cutoff ke waktu sembarang setelah siswa kembali aktif, karena jawaban baru yang belum disubmit final tidak boleh dianggap bukti lama.

Status ini memprioritaskan conversation; bukan pernyataan bahwa setiap fitur legacy dan kesiapan produksi telah diaudit penuh.
