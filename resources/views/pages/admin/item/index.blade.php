<x-sidebar title="Alat">
    <div class="flex justify-between items-center mb-4">
        <div>
            <flux:heading size="xl">Alat</flux:heading>
            <flux:text>Kelola data alat</flux:text>
        </div>

        <flux:button variant="primary" color="blue" icon="plus" :href="route('admin.item.create')">Tambah</flux:button>
    </div>
    <flux:separator />

    @livewire('livewire.item.table')
</x-sidebar>