<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use App\Models\Loan;
use App\Models\ReturnLoan;
use App\Models\Activity;
use App\Models\Fine;
use Flux\Flux;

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
        return ReturnLoan::query()
            ->with(['user', 'loan.peminjam', 'loan.item.category'])
            ->when(filled($this->search), function ($query) {
                $query->Where(function ($q) {
                    $q->where('kena_denda', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('hari_telat', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('total_denda', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('tgl_kembali', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('catatan', 'LIKE', '%' . $this->search . '%')
                        ->orWhereHas('loan', function ($q) {
                            $q->where('keperluan', 'LIKE', '%' . $this->search . '%')
                                ->orWhere('tgl_dipinjam', 'LIKE', '%' . $this->search . '%')
                                ->orWhere('no_pjm', 'LIKE', '%' . $this->search . '%')
                                ->orWhereHas('item', function ($i) {
                                    $i->where('nama', 'LIKE', '%' . $this->search . '%')->orWhereHas('category', function ($c) {
                                        $c->where('nama', 'LIKE', '%' . $this->search . '%');
                                    });
                                })
                                ->orWhereHas('peminjam', function ($p) {
                                    $p->where('nama', 'LIKE', '%' . $this->search . '%')->orWhere('username', 'LIKE', '%' . $this->search . '%');
                                })
                                ->orWhereHas('petugas', function ($ps) {
                                    $ps->where('nama', 'LIKE', '%' . $this->search . '%')->orWhere('username', 'LIKE', '%' . $this->search . '%');
                                });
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
            <flux:input type="search" icon="magnifying-glass" placeholder="Cari pengembalian..."
                wire:model.live.debounce.500ms="search" class="w-80!" />
        </div>

        <flux:separator class="my-4!" />

        <flux:table>
            <flux:table.columns>
                <flux:table.column>No</flux:table.column>
                <flux:table.column>No PJM</flux:table.column>
                <flux:table.column>Peminjam</flux:table.column>
                <flux:table.column>Alat</flux:table.column>
                <flux:table.column>Keperluan</flux:table.column>
                <flux:table.column>Masa Peminjam</flux:table.column>
                <flux:table.column>Tgl Kembali</flux:table.column>
                <flux:table.column>Petugas menerima</flux:table.column>
                <flux:table.column>Kena Denda</flux:table.column>
                <flux:table.column>Hari Telat</flux:table.column>
                <flux:table.column>Total Denda</flux:table.column>
                <flux:table.column>Catatan</flux:table.column>
                <flux:table.column width="8">Aksi</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($this->list as $i => $row)
                    <flux:table.row wire:key="{{ $row->id }}">
                        <flux:table.cell>{{ $this->list->firstItem() + $i }}</flux:table.cell>
                        <flux:table.cell class="text-black font-semibold">{{ $row->loan->no_pjm }}</flux:table.cell>
                        <flux:table.cell>
                            <p class="text-zinc-900">{{ $row->loan->peminjam->nama }}</p>
                            <span class="text-zinc-700 text-sm">{{ $row->loan->peminjam->username }}</span>
                        </flux:table.cell>
                        <flux:table.cell class="text-zinc-900">
                            {{ $row->loan->item->nama . ' (' . $row->loan->item->category->nama . ')' }} <br> Jumlah:
                            {{ $row->loan->jumlah }}</flux:table.cell>
                        <flux:table.cell class="text-zinc-700">{{ $row->loan->keperluan }}</flux:table.cell>
                        <flux:table.cell class="text-zinc-800">
                            Dipinjam :{{ $row->loan->tgl_dipinjam?->translatedFormat('d M Y') ?? '-' }} <br>
                            Max Kembali: {{ $row->loan->max_kembali?->translatedFormat('d M Y') ?? '-' }}
                        </flux:table.cell>
                        <flux:table.cell class="text-zinc-800">
                            {{ $row->tgl_kembali?->translatedFormat('d M Y') ?? '-' }}
                        </flux:table.cell>
                        <flux:table.cell>
                            <p class="text-zinc-900">{{ $row->user?->nama ?? '-' }}</p>
                            <span class="text-zinc-700 text-sm">{{ $row->user?->username ?? '-' }}</span>
                        </flux:table.cell>
                        <flux:table.cell>
                            <flux:badge :color="$row->kena_denda ? 'red' : 'zinc'" size="sm">
                                {{ $row->kena_denda ? 'Iya' : 'Tidak' }}</flux:badge>
                        </flux:table.cell>
                        <flux:table.cell class="text-zinc-700">{{ $row->hari_telat }} hari</flux:table.cell>
                        <flux:table.cell class="text-zinc-700">Rp{{ number_format($row->total_denda, 0, '.', '.') }}
                        </flux:table.cell>
                        <flux:table.cell class="text-zinc-700">{{ $row->catatan ?? '-' }}</flux:table.cell>
                        <flux:table.cell>
                            <div class="flex gap-3">


                                <flux:button variant="primary" icon="pencil-square" color="yellow"
                                    :href="route(auth()->user()->role . '.return.edit', $row->id)" size="sm" />

                                @if (auth()->user()->role == 'admin')
                                    <flux:modal.trigger name="delete-{{ $row->id }}">
                                        <flux:button variant="danger" size="sm" icon="trash" />
                                    </flux:modal.trigger>
                                @endif


                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="20">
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
                <flux:text>Apakah kamu yakin ingin hapus data ini? data peminjaman juga akan ikut terhapus dan tidak
                    dapat
                    dikembalikan lagi</flux:text>

                <form action="{{ route('admin.return.destroy', $row->loan->id) }}" method="post">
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
