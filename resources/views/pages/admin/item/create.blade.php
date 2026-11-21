<x-sidebar title="Tambah Alat">
    <div class="flex justify-between items-center mb-4">
        <div>
            <flux:heading size="xl">Tambah Alat</flux:heading>
            <flux:text>Tambah data baru</flux:text>
        </div>
"
        <flux:button variant="subtle" icon="arrow-left" :href="route('admin.item.index')">Kembali</flux:button>
    </div>
    <flux:separator />

    @livewire('livewire.item.create')
</x-sidebar>