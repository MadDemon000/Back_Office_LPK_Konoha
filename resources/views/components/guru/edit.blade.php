<x-ui.modal id="modal-edit-guru" form-id="form-edit-guru" title="Edit Data Guru" method="PUT"
    submit="Simpan Perubahan" width="max-w-3xl">
    <x-slot:subtitle>
        ID guru: <span id="edit-guru-id" class="font-semibold text-white">-</span>
    </x-slot:subtitle>

    <x-guru.form prefix="edit" />
</x-ui.modal>
