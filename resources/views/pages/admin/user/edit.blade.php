<x-sidebar title="Edit User">
    <div class="flex justify-between items-center mb-4">
        <div>
            <flux:heading size="xl">Edit User</flux:heading>
            <flux:text>Edit dan simpan perubahan data</flux:text>
        </div>
"
        <flux:button variant="subtle" icon="arrow-left" :href="route('admin.user.index')">Kembali</flux:button>
    </div>
    <flux:separator />

    @livewire('livewire.user.edit', ['row' => $user])
</x-sidebar>