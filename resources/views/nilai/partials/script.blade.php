<script>
    // Membuka modal Absensi
    function openModalAbsensi(id) {
        const modal = document.getElementById(id);

        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    // Menutup modal Absensi
    function closeModalAbsensi(id) {
        const modal = document.getElementById(id);

        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    // Mengisi data ke modal Edit Absensi
    function editDataAbsensi(id, siswaId, tanggal, sesi, status, catatan) {
        const form = document.getElementById('formEditAbsensi');

        form.action = `/absensi/${id}`;

        document.getElementById('edit_siswa_id').value = siswaId;
        document.getElementById('edit_tanggal_absen').value = tanggal;
        document.getElementById('edit_sesi').value = sesi ?? '';
        document.getElementById('edit_status_kehadiran').value = status;
        document.getElementById('edit_catatan').value = catatan ?? '';

        openModalAbsensi('modalEditAbsensi');
    }
</script>