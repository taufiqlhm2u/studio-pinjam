<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use App\Models\Activity;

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
        return Activity::query()
            ->with('user')
            ->when(filled($this->search), function ($query) {
                $query->Where(function ($q) {
                    $q->where('aktivitas', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('jenis', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('created_at', 'LIKE', '%' . $this->search . '%')
                        ->orWherehas('user', function ($u) {
                            $u->where('nama', 'LIKE', '%' . $this->search . '%')
                                ->orWhere('username', 'LIKE', '%' . $this->search . '%')
                                ->orWhere('role', 'LIKE', '%' . $this->search . '%');
                        });
                });
            })
            ->latest()
            ->paginate(10);
    }
};
?>

<div class="mt-5">
    <flux:card>
        <div class="w-100">
            <flux:input type="search" icon="magnifying-glass" placeholder="Cari aktivitas..."
                wire:model.live.debounce.500ms="search" class="w-80!" />
        </div>

        <flux:separator class="my-4!" />

        <flux:table>
            <flux:table.columns>
                <flux:table.column>No</flux:table.column>
                <flux:table.column>User</flux:table.column>
                <flux:table.column>Jenis</flux:table.column>
                <flux:table.column>Aktivitas</flux:table.column>
                <flux:table.column>Waktu</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($this->list as $i => $row)
                    <flux:table.row wire:key="{{ $row->id }}">
                        <flux:table.cell>{{ $this->list->firstItem() + $i }}</flux:table.cell>
                        <flux:table.cell class="text-zinc-900">
                            <p>{{ $row->user->nama }}</p>
                            <div>
                                <flux:badge :color="$row->user->roleColor()" size="sm">
                                    {{ ucwords($row->user->role) }}</flux:badge>
                                <span>{{ $row->user->username }}</span>
                            </div>
                        </flux:table.cell>
                        <flux:table.cell>
                            <flux:badge :color="$row->jenisColor()" size="sm">{{ ucwords($row->jenis) }}
                            </flux:badge>
                        </flux:table.cell>
                        <flux:table.cell class="text-zinc-700">
                            {{ $row->aktivitas }}
                        </flux:table.cell>
                        <flux:table.cell class="text-zinc-900">
                            {{ $row->created_at->translatedFormat('d M Y, H:i') }} WIB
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
</div>
