<x-sidebar title="Edit Peminjaman">
    <div class="flex justify-between items-center mb-4">
        <div>
            <flux:heading size="xl">Edit Peminjaman</flux:heading>
            <flux:text>Edit dan simpan perubahan data</flux:text>
        </div>
"
        <flux:button variant="subtle" icon="arrow-left" :href="route('petugas.loan.index')">Kembali</flux:button>
    </div>
    <flux:separator />

    @livewire('livewire.loan.edit', ['row' => $loan])
</x-sidebar>