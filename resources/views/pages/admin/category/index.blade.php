<x-sidebar title="Kategori">
    <div class="flex justify-between items-center mb-4">
        <div>
            <flux:heading size="xl">Kategori</flux:heading>
            <flux:text>Kelola data kategori</flux:text>
        </div>

        <flux:button variant="primary" color="blue" icon="plus" :href="route('admin.category.create')">Tambah</flux:button>
    </div>
    <flux:separator />

    @livewire('livewire.category.table')
</x-sidebar>