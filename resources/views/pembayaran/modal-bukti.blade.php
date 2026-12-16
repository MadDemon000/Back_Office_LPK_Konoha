
<div id="modalBukti" tabindex="-1" aria-hidden="true"
    class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-[#142344]/70 p-4 backdrop-blur-sm">

    <div class="relative my-auto w-full max-w-3xl">
        <div class="overflow-hidden rounded-2xl bg-white shadow-2xl">

            
            <div class="bg-[#142344] px-6 py-5">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-widest text-[#F5A8B7]">
                            LPK Konoha
                        </span>

                        <h3 class="mt-1 text-xl font-bold text-white">
                            Bukti Pembayaran
                        </h3>

                        <p id="namaFileBukti" class="mt-1 text-sm text-slate-300">
                            Nama file bukti
                        </p>
                    </div>

                    <button type="button" onclick="tutupBukti()"
                        class="rounded-lg p-2 text-white/70 transition hover:bg-white/10 hover:text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            
            <div class="flex min-h-[350px] items-center justify-center bg-gray-50 p-5">

                <img id="gambarBukti" src="" alt="Bukti Pembayaran"
                    class="hidden max-h-[65vh] max-w-full rounded-lg object-contain shadow-sm">

                <iframe id="pdfBukti" src="" title="Dokumen Bukti Pembayaran"
                    class="hidden h-[65vh] w-full rounded-lg border border-gray-200 bg-white">
                </iframe>

                <div id="buktiKosong" class="hidden text-center">
                    <p id="pesanBukti" class="text-sm font-medium text-gray-500">
                        Format bukti tidak dapat ditampilkan.
                    </p>
                    <p id="alamatBukti" class="mt-2 break-all text-xs text-gray-400"></p>
                </div>

            </div>

            
            <div class="flex justify-end border-t border-gray-200 px-6 py-4">
                <button type="button" onclick="tutupBukti()"
                    class="rounded-lg bg-gray-100 px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-200">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>


<script>
    function lihatBukti(url) {
        const modal = document.getElementById('modalBukti');
        const gambar = document.getElementById('gambarBukti');
        const pdf = document.getElementById('pdfBukti');
        const kosong = document.getElementById('buktiKosong');
        const namaFile = document.getElementById('namaFileBukti');
        const pesan = document.getElementById('pesanBukti');
        const alamatBukti = document.getElementById('alamatBukti');

        gambar.onerror = null;
        gambar.src = '';
        pdf.src = '';

        gambar.classList.add('hidden');
        pdf.classList.add('hidden');
        kosong.classList.add('hidden');

        const alamat = new URL(url, window.location.href);
        const nama = decodeURIComponent((alamat.searchParams.get('path') || alamat.pathname).split('/').pop());
        namaFile.textContent = nama;

        const ekstensi = nama.split('.').pop().toLowerCase();

        if (['jpg', 'jpeg', 'png', 'webp'].includes(ekstensi)) {
            // Jika gambar gagal dimuat, tampilkan penyebabnya (kode HTTP) agar mudah dilacak
            gambar.onerror = function () {
                gambar.classList.add('hidden');
                kosong.classList.remove('hidden');

                fetch(url, { credentials: 'same-origin' })
                    .then(function (r) {
                        pesan.textContent = 'Gambar gagal dimuat (HTTP ' + r.status + ').';
                    })
                    .catch(function () {
                        pesan.textContent = 'Gambar gagal dimuat (tidak dapat terhubung ke server).';
                    })
                    .finally(function () {
                        alamatBukti.textContent = url;
                    });
            };

            gambar.src = url;
            gambar.classList.remove('hidden');
        } else if (ekstensi === 'pdf') {
            pdf.src = url;
            pdf.classList.remove('hidden');
        } else {
            kosong.classList.remove('hidden');
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupBukti() {
        const modal = document.getElementById('modalBukti');

        modal.classList.add('hidden');
        modal.classList.remove('flex');

        document.getElementById('gambarBukti').src = '';
        document.getElementById('pdfBukti').src = '';
    }

    // TUTUP KETIKA KLIK AREA LUAR MODAL
    document.addEventListener('click', function(event) {
        const modal = document.getElementById('modalBukti');

        if (event.target === modal) {
            tutupBukti();
        }
    });

    // TUTUP MENGGUNAKAN TOMBOL ESCAPE
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            tutupBukti();
        }
    });

</script>
