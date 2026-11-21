<x-sidebar title="Tambah Kategori">
    <div class="flex justify-between items-center mb-4">
        <div>
            <flux:heading size="xl">Tambah Kategori</flux:heading>
            <flux:text>Tambah data baru</flux:text>
        </div>
"
        <flux:button variant="subtle" icon="arrow-left" :href="route('admin.category.index')">Kembali</flux:button>
    </div>
    <flux:separator />

    @livewire('livewire.category.create')
</x-sidebar>