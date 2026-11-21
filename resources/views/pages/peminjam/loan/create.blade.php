<x-sidebar title="Tambah Peminjaman">
    <div class="flex justify-between items-center mb-4">
        <div>
            <flux:heading size="xl">Tambah Peminjaman</flux:heading>
            <flux:text>Tambah data baru</flux:text>
        </div>

        <flux:button variant="subtle" icon="arrow-left" :href="route('admin.loan.index')">Kembali</flux:button>
    </div>
    <flux:separator />

    @livewire('livewire.peminjam.loan.create')
</x-sidebar>