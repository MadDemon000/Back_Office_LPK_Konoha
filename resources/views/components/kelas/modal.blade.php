@props(['id', 'title', 'action' => '#', 'method' => 'POST', 'submit' => 'Simpan', 'width' => 'max-w-2xl'])

<x-ui.modal :id="$id" :title="$title" :action="$action" :method="$method" :submit="$submit" :width="$width">
    <x-slot:hidden>
        <input type="hidden" name="_modal" value="{{ $id }}">
        <input type="hidden" name="_action" value="{{ $action }}">
    </x-slot:hidden>

    {{ $slot }}
</x-ui.modal>
