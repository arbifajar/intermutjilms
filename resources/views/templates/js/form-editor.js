// Pastikan skrip berjalan setelah dokumen selesai dimuat
document.addEventListener("DOMContentLoaded", () => {
    // 1. Pilih SEMUA wadah editor
    // Kita gunakan '.mb-0' agar bisa mengakses
    // '.feditor' dan 'input' di dalamnya dengan mudah.
    const editorContainers = document.querySelectorAll(".mb-0");

    // 2. Lakukan loop pada setiap wadah
    editorContainers.forEach((container) => {
        // 3. Temukan elemen editor dan input di dalam *hanya* wadah ini
        const editorDiv = container.querySelector(".feditor");
        const hiddenInput = container.querySelector('input[type="hidden"]');

        // 4. Periksa apakah elemen ditemukan (pencegahan error)
        if (!editorDiv || !hiddenInput) {
            console.error("Struktur HTML untuk editor tidak ditemukan.");
            return; // Lanjut ke container berikutnya
        }

        // 5. Inisialisasi Quill pada div editor
        const quill = new Quill(editorDiv, {
            bounds: "#full-container .editor",
            modules: {
                toolbar: [
                    [{ font: [] }, { size: [] }],
                    ["bold", "italic", "underline", "strike"],
                    [{ color: [] }, { background: [] }],
                    [{ script: "super" }, { script: "sub" }],
                    [
                        { list: "ordered" },
                        { list: "bullet" },
                        { indent: "-1" },
                        { indent: "+1" },
                    ],
                    ["direction", { align: [] }],
                    ["link", "image", "video"],
                    ["clean"],
                ],
            },
            theme: "snow", // 'snow' adalah tema standar yang modern
        });

        // 6. INI BAGIAN PENTING: Sinkronkan data
        // Saat teks di Quill berubah...
        quill.on("text-change", (delta, oldDelta, source) => {
            // ...salin konten HTML lengkap dari Quill...
            // ...ke dalam 'value' dari input tersembunyi kita.
            hiddenInput.value = quill.root.innerHTML;

            // (Opsional) Log untuk debugging
            // console.log(`Input ${hiddenInput.name} diupdate:`, hiddenInput.value);
        });

        // 7. (Penting) Isi input tersembunyi dengan konten awal saat memuat
        // Jika tidak, konten awal (default) tidak akan tersimpan jika pengguna tidak mengetik apa-apa
        hiddenInput.value = quill.root.innerHTML;
    });
});
