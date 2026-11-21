<x-sidebar title="Tambah User">
    <div class="flex justify-between items-center mb-4">
        <div>
            <flux:heading size="xl">Tambah User</flux:heading>
            <flux:text>Tambah data baru</flux:text>
        </div>
"
        <flux:button variant="subtle" icon="arrow-left" :href="route('admin.user.index')">Kembali</flux:button>
    </div>
    <flux:separator />

    @livewire('livewire.user.create')
</x-sidebar>