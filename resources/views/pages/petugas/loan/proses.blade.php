<x-sidebar title="Proses Peminjaman">
    <div class="flex justify-between items-center mb-4">
        <div>
            <flux:heading size="xl">Proses Peminjaman</flux:heading>
            <flux:text>Setuju atau tolak peminjaman</flux:text>
        </div>
"
        <flux:button variant="subtle" icon="arrow-left" :href="route('petugas.loan.index')">Kembali</flux:button>
    </div>
    <flux:separator />

    @livewire('livewire.loan.proses', ['row' => $loan])
</x-sidebar>