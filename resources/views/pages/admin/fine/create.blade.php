<x-sidebar title="Tambah Denda">
    <div class="flex justify-between items-center mb-4">
        <div>
            <flux:heading size="xl">Tambah Denda</flux:heading>
            <flux:text>Tambah settingan</flux:text>
        </div>
"
        <flux:button variant="subtle" icon="arrow-left" :href="route('admin.fine.index')">Kembali</flux:button>
    </div>
    <flux:separator />

    @livewire('livewire.fine.create')
</x-sidebar>