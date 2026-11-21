<x-sidebar title="User">
    <div class="flex justify-between items-center mb-4">
        <div>
            <flux:heading size="xl">User</flux:heading>
            <flux:text>Kelola data user</flux:text>
        </div>

        <flux:button variant="primary" color="blue" icon="plus" :href="route('admin.user.create')">Tambah</flux:button>
    </div>
    <flux:separator />

    @livewire('livewire.user.table')
</x-sidebar>