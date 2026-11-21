<x-sidebar title="Alat">
    <div class="flex justify-between items-center mb-4">
        <div>
            <flux:heading size="xl">Alat</flux:heading>
            <flux:text>Kelola data alat</flux:text>
        </div>

    </div>
    <flux:separator />

    @livewire('livewire.item.table')
</x-sidebar>