<x-sidebar title="Peminjaman">
    <div class="flex justify-between items-center mb-4">
        <div>
            <flux:heading size="xl">Peminjaman</flux:heading>
            <flux:text>Kelola data peminjaman</flux:text>
        </div>

    </div>
    <flux:separator />

    @livewire('livewire.loan.table')
</x-sidebar>