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
        return Loan::query()
            ->with(['petugas', 'item.category'])
            ->where('peminjam_id', Auth::id())
            ->when(filled($this->search), function ($query) {
                $query->Where(function ($q) {
                    $q->where('keperluan', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('no_pjm', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('jumlah', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('tgl_pengajuan', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('tgl_dipinjam', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('catatan', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('status', 'LIKE', '%' . $this->search . '%')
                        ->orWhereHas('item', function ($i) {
                            $i->where('nama', 'LIKE', '%' . $this->search . '%')->orWhereHas('category', function ($c) {
                                $c->where('nama', 'LIKE', '%' . $this->search . '%');
                            });
                        })
                        ->orWhereHas('petugas', function ($ps) {
                            $ps->where('nama', 'LIKE', '%' . $this->search . '%')->orWhere('username', 'LIKE', '%' . $this->search . '%');
                        });
                });
            })
            ->latest()
            ->paginate(10);
    }

    public function batal($id)
    {
        $loan = Loan::findOrFail($id);
        if (!in_array($loan->status, ['menunggu'])) {
            Flux::toast(heading: 'Peringatan', text: 'Data dengan status Menunggu yang dapat diproses', variant: 'warning');
            return;
        }

        try {
            $loan->update(['status' => 'dibatalkan']);

            Activity::create([
                'user_id' => Auth::id(),
                'jenis' => 'batal',
                'aktivitas' => 'Membatalkan peminjaman #' . $loan->no_pjm,
            ]);

            Flux::toast(heading: 'Sukses', text: 'Berhasil membatalkan peminjaman', variant: 'success');
        } catch (\Exception $e) {
            Flux::toast(heading: 'Error', text: 'Terjadi kesalahan saat membatalkan data peminjaman. silahkan coba lagi nanti ', variant: 'danger');
        }
    }

    public function kembali($id)
    {
        $loan = Loan::findOrFail($id);
        if (!in_array($loan->status, ['dipinjam'])) {
            Flux::toast(heading: 'Peringatan', text: 'Data dengan status Dipinjam yang dapat diproses', variant: 'warning');
            return;
        }

        if ($loan->returnLoan()->exists()) {
            Flux::toast(heading: 'Peringatan', text: 'Data dengan sudah memiliki pengembalian', variant: 'warning');
            return;
        }

        try {
            $loan->update(['status' => 'ajukan_kembali']);

            Activity::create([
                'user_id' => Auth::id(),
                'jenis' => 'ajukan_kembali',
                'aktivitas' => 'Mengajukan pengembalian data peminjaman #' . $loan->no_pjm,
            ]);

            Flux::toast(heading: 'Sukses', text: 'Berhasil mengajukan pengembalian peminjaman', variant: 'success');
        } catch (\Exception $e) {
            Flux::toast(heading: 'Error', text: 'Terjadi kesalahan saat mengajukan pengembalian data peminjaman. silahkan coba lagi nanti ', variant: 'danger');
        }
    }
};

?>

<div class="mt-5">
    <flux:card>
        <div class="w-100">
            <flux:input type="search" icon="magnifying-glass" placeholder="Cari peminjaman..."
                wire:model.live.debounce.500ms="search" class="w-80!" />
        </div>

        <flux:separator class="my-4!" />

        <flux:table>
            <flux:table.columns>
                <flux:table.column>No</flux:table.column>
                <flux:table.column>No PJM</flux:table.column>
                <flux:table.column>Alat</flux:table.column>
                <flux:table.column>Jumlah</flux:table.column>
                <flux:table.column>Keperluan</flux:table.column>
                <flux:table.column>Tgl Pengajuan</flux:table.column>
                <flux:table.column>Tgl Dipinjam</flux:table.column>
                <flux:table.column>Petugas</flux:table.column>
                <flux:table.column>Max Kembali</flux:table.column>
                <flux:table.column>Status</flux:table.column>
                <flux:table.column>Catatan</flux:table.column>
                <flux:table.column width="8">Aksi</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($this->list as $i => $row)
                    <flux:table.row wire:key="{{ $row->id }}">
                        <flux:table.cell>{{ $this->list->firstItem() + $i }}</flux:table.cell>
                        <flux:table.cell class="text-black font-semibold">{{ $row->no_pjm }}</flux:table.cell>
                        <flux:table.cell class="text-zinc-900">{{ $row->item->nama }}</flux:table.cell>
                        <flux:table.cell class="text-zinc-700">{{ $row->jumlah }}</flux:table.cell>
                        <flux:table.cell class="text-zinc-700">{{ $row->keperluan }}</flux:table.cell>
                        <flux:table.cell class="text-zinc-800">
                            {{ $row->tgl_pengajuan?->translatedFormat('d M Y') ?? '-' }}</flux:table.cell>
                        <flux:table.cell class="text-zinc-800">
                            {{ $row->tgl_dipinjam?->translatedFormat('d M Y') ?? '-' }}</flux:table.cell>
                        <flux:table.cell>
                            <p class="text-zinc-900">{{ $row->petugas?->nama ?? '-' }}</p>
                            <span class="text-zinc-700 text-sm">{{ $row->petugas?->username ?? '-' }}</span>
                        </flux:table.cell>
                        <flux:table.cell class="text-zinc-800">
                            {{ $row->max_kembali?->translatedFormat('d M Y') ?? '-' }}</flux:table.cell>
                        <flux:table.cell>
                            <flux:badge :color="$row->statusColor()" size="sm">
                                {{ str_replace('_', ' ', ucwords($row->status)) }}</flux:badge>
                        </flux:table.cell>
                        <flux:table.cell class="text-zinc-700">{{ $row->catatan ?? '-' }}</flux:table.cell>
                        <flux:table.cell>
                            <div class="flex gap-3">
                                @if ($row->status == 'menunggu')
                                    <flux:modal.trigger name="batal-{{ $row->id }}">
                                        <flux:button variant="outline" color="red" size="sm">Batalkan
                                        </flux:button>
                                    </flux:modal.trigger>
                                @elseif($row->status == 'dipinjam')
                                    <flux:modal.trigger name="kembali-{{ $row->id }}">
                                        <flux:button variant="outline" color="green" size="sm">Ajukan
                                            Kembali</flux:button>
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
        <flux:modal name="batal-{{ $row->id }}" wire:key="{{ $row->id }}" class="w-100">
            <div class="mt-4">
                <flux:heading size="xl">Yakin ingin membatalkan pengajuan</flux:heading>

                <div class="mt-5 flex justify-between items-center">
                    <flux:modal.close>
                        <flux:button variant="ghost" size="sm">Batal</flux:button>
                    </flux:modal.close>
                    <flux:modal.close>

                        <flux:button variant="danger" wire:click="batal({{ $row->id }})" size="sm">Ya, Batal
                        </flux:button>
                    </flux:modal.close>
                </div>
            </div>
        </flux:modal>

        <flux:modal name="kembali-{{ $row->id }}" wire:key="{{ $row->id }}" class="w-100">
            <div class="mt-4">
                <div class="space-y-5">
                    <flux:heading size="xl">Yakin ingin mengajukan kembali</flux:heading>
                </div>
                <div class="mt-5 flex justify-between items-center">
                    <flux:modal.close>
                        <flux:button variant="ghost" size="sm">Batal</flux:button>
                    </flux:modal.close>
                    <flux:modal.close>

                        <flux:button variant="primary" color="green" wire:click="kembali({{ $row->id }})"
                            size="sm">Ya, Ajukan</flux:button>
                    </flux:modal.close>
                </div>
            </div>
        </flux:modal>
    @endforeach
</div>
