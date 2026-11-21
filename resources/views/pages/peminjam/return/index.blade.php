<x-sidebar title="Pengembalian">
    <div class="flex justify-between items-center mb-4">
        <div>
            <flux:heading size="xl">Pengembalian</flux:heading>
            <flux:text>Lihat data pengembalian</flux:text>
        </div>

    </div>
    <flux:separator />

    @livewire('livewire.peminjam.return.table')
</x-sidebar>
