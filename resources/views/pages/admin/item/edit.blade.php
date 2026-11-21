<x-sidebar title="Edit Alat">
    <div class="flex justify-between items-center mb-4">
        <div>
            <flux:heading size="xl">Edit Alat</flux:heading>
            <flux:text>Edit dan simpan perubahan data</flux:text>
        </div>
"
        <flux:button variant="subtle" icon="arrow-left" :href="route('admin.item.index')">Kembali</flux:button>
    </div>
    <flux:separator />

    @livewire('livewire.item.edit', ['row' => $item])
</x-sidebar>