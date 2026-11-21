<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\Fine;

new class extends Component {
    public function mount()
    {
        if (Fine::count() > 1) {
            $denda = Fine::first();
            fine::where('id', '!=', $denda->id)->delete();
        }
    }

    #[Computed]
    public function list()
    {
        return Fine::all();
    }
};
?>

<div class="mt-5">
    <flux:card>
        <flux:table>
            <flux:table.columns>
                <flux:table.column>No</flux:table.column>
                <flux:table.column>Denda Per Hari</flux:table.column>
                <flux:table.column width="8">Aksi</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($this->list as $i => $row)
                    <flux:table.row wire:key="{{ $row->id }}">
                        <flux:table.cell>{{ 1 + $i }}</flux:table.cell>
                        <flux:table.cell class="text-zinc-900">Rp{{ number_format($row->denda, 0, '.', '.') }}
                        </flux:table.cell>
                        <flux:table.cell>
                            <div class="flex gap-3">
                                <flux:button variant="primary" icon="pencil-square" color="yellow"
                                    :href="route('admin.fine.edit', $row->id)" size="sm" />
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="10">
                            <div class="text-center mt-10">
                                <p class="mb-3">Belum ada setting denda</p>
                                <flux:button size="sm" variant="primary" color="blue" icon="plus"
                                    :href="route('admin.fine.create')">Tambah</flux:button>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>
</div>
