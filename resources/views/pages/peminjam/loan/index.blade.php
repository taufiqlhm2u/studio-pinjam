<x-sidebar title="Peminjaman">
    <div class="flex justify-between items-center mb-4">
        <div>
            <flux:heading size="xl">Peminjaman</flux:heading>
            <flux:text>Kelola data peminjaman</flux:text>
        </div>

        <flux:button variant="primary" color="blue" icon="plus" :href="route('peminjam.loan.create')">Tambah</flux:button>
    </div>
    <flux:separator />

    @livewire('livewire.peminjam.loan.table')
</x-sidebar>