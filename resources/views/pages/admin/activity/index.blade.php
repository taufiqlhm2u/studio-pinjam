<x-sidebar title="Histori Aktivitas">
    <div class="flex justify-between items-center mb-4">
        <div>
            <flux:heading size="xl">Histori Aktivitas</flux:heading>
            <flux:text>Lihat semua aktivitas</flux:text>
        </div>

    </div>
    <flux:separator />

    @livewire('livewire.activity.table')
</x-sidebar>