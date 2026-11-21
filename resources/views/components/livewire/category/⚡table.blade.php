<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use App\Models\Category;

new class extends Component {
    use WithoutUrlPagination, WithPagination;

    public $search = '';

    public function updated()
    {
        $this->resetPage();
    }

    #[Computed]
    public function list()
    {
        return Category::query()
            ->when(filled($this->search), function ($query) {
                $query->Where(function ($q) {
                    $q->where('nama', 'LIKE', '%' . $this->search . '%');
                });
            })
            ->orderBy('nama', 'asc')
            ->paginate(10);
    }
};
?>

<div class="mt-5">
    <flux:card>
        <div class="w-100">
            <flux:input type="search" icon="magnifying-glass" placeholder="Cari kategori..."
                wire:model.live.debounce.500ms="search" class="w-80!" />
        </div>

        <flux:separator class="my-4!" />

        <flux:table>
            <flux:table.columns>
                <flux:table.column>No</flux:table.column>
                <flux:table.column>Nama</flux:table.column>
                <flux:table.column width="8">Aksi</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($this->list as $i => $row)
                    <flux:table.row wire:key="{{ $row->id }}">
                        <flux:table.cell>{{ $this->list->firstItem() + $i }}</flux:table.cell>
                        <flux:table.cell class="text-zinc-900">{{ $row->nama }}</flux:table.cell>
                        <flux:table.cell>
                            <div class="flex gap-3">
                                <flux:button variant="primary" icon="pencil-square" color="yellow"
                                    :href="route('admin.category.edit', $row->id)" size="sm" />
                                <flux:modal.trigger name="delete-{{ $row->id }}">
                                    <flux:button variant="danger" size="sm" icon="trash" />
                                </flux:modal.trigger>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="10">
                            <p class="text-center mt-10">Tidak ada data yang ditemukan</p>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>

        <div class="mt-5">
            {{ $this->list->links() }}
        </div>
    </flux:card>

    @foreach ($this->list as $row)
        <flux:modal name="delete-{{ $row->id }}" wire:key="{{ $row->id }}" class="w-100">
            <div>
                <flux:heading size="xl">Konfirmasi Hapus</flux:heading>
                <flux:text>Apakah kamu yakin ingin hapus data ini? data terkait juga akan ikut terhapus dan tidak dapat
                    dikembalikan lagi</flux:text>

                <form action="{{ route('admin.category.destroy', $row->id) }}" method="post">
                    @csrf
                    @method('DELETE')
                    <div class="mt-5 flex justify-between items-center">
                        <flux:modal.close>
                            <flux:button variant="ghost" size="sm">Batal</flux:button>
                        </flux:modal.close>
                        <flux:button variant="danger" type="submit" size="sm">Ya, Hapus</flux:button>
                    </div>
                </form>
            </div>
        </flux:modal>
    @endforeach
</div>
