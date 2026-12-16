<x-ui.modal id="modal-create-guru" title="Tambah Data Guru" subtitle="ID guru dibuat otomatis saat data disimpan."
    :action="url('guru')" submit="Simpan Guru" width="max-w-3xl">
    <x-guru.form prefix="create" />
</x-ui.modal>
