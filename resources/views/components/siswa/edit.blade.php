<x-ui.modal id="modal-edit-siswa" form-id="form-edit-siswa" title="Edit Data Siswa" method="PUT"
    submit="Simpan Perubahan" width="max-w-3xl">
    <x-slot:subtitle>
        ID siswa: <span id="edit-siswa-id" class="font-semibold text-white">-</span>
    </x-slot:subtitle>

    <x-siswa.form prefix="edit" />
</x-ui.modal>
