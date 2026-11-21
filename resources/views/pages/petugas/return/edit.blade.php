<x-sidebar title="Edit Pengembalian">
    <div class="flex justify-between items-center mb-4">
        <div>
            <flux:heading size="xl">Edit Pengembalian</flux:heading>
            <flux:text>Edit dan simpan perubahan data</flux:text>
        </div>
"
        <flux:button variant="subtle" icon="arrow-left" :href="route('petugas.return.index')">Kembali</flux:button>
    </div>
    <flux:separator />

    @livewire('livewire.return.edit', ['row' => $return])
</x-sidebar>