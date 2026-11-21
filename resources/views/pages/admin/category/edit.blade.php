<x-sidebar title="Edit Kategori">
    <div class="flex justify-between items-center mb-4">
        <div>
            <flux:heading size="xl">Edit Kategori</flux:heading>
            <flux:text>Edit dan simpan perubahan data</flux:text>
        </div>
"
        <flux:button variant="subtle" icon="arrow-left" :href="route('admin.category.index')">Kembali</flux:button>
    </div>
    <flux:separator />

    @livewire('livewire.category.edit', ['row' => $category])
</x-sidebar>