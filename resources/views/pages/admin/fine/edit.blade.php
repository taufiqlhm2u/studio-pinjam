<x-sidebar title="Edit Denda">
    <div class="flex justify-between items-center mb-4">
        <div>
            <flux:heading size="xl">Edit Denda</flux:heading>
            <flux:text>Edit dan simpan perubahan data</flux:text>
        </div>
"
        <flux:button variant="subtle" icon="arrow-left" :href="route('admin.fine.index')">Kembali</flux:button>
    </div>
    <flux:separator />

    @livewire('livewire.fine.edit', ['row' => $fine])
</x-sidebar>