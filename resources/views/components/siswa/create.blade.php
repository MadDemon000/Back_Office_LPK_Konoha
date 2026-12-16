<x-ui.modal id="modal-create-siswa" title="Tambah Data Siswa" subtitle="ID siswa dibuat otomatis saat data disimpan."
    :action="url('siswa')" submit="Simpan Siswa" width="max-w-3xl">
    <x-siswa.form prefix="create" />
</x-ui.modal>
