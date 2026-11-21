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

    public $catatan_kembali = '';

    public function updated()
    {
        $this->resetPage();
    }

    #[Computed]
    public function list()
    {
        return Loan::query()
            ->with(['petugas', 'peminjam', 'item.category'])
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
                        ->orWhereHas('peminjam', function ($p) {
                            $p->where('nama', 'LIKE', '%' . $this->search . '%')->orWhere('username', 'LIKE', '%' . $this->search . '%');
                        })
                        ->orWhereHas('petugas', function ($ps) {
                            $ps->where('nama', 'LIKE', '%' . $this->search . '%')->orWhere('username', 'LIKE', '%' . $this->search . '%');
                        });
                });
            })
            ->latest()
            ->paginate(10);
    }

    public function kembali($id)
    {
        $loan = Loan::findOrFail($id);
        if (!in_array($loan->status, ['ajukan_kembali'])) {
            Flux::toast(heading: 'Peringatan', text: 'Data dengan status Ajukan kembali yang dapat diproses', variant: 'warning');
            return;
        }

        if ($loan->returnLoan()->exists()) {
            Flux::toast(heading: 'Peringatan', text: 'Data dengan sudah memiliki pengembalian', variant: 'warning');
            return;
        }

        try {
            $denda = Fine::first();

            $hari_telat = max(0, $loan->max_kembali->startOfDay()->diffInDays(now()->startOfDay(), false));
            $kena = $hari_telat > 0;
            $total = $hari_telat * ($denda?->denda ?? 0);

            $return = ReturnLoan::create([
                'loan_id' => $loan->id,
                'tgl_kembali' => now(),
                'catatan' => $this->catatan_kembali ?? null,
                'kena_denda' => $kena,
                'hari_telat' => $hari_telat,
                'total_denda' => $total,
                'user_id' => Auth::id(),
            ]);

            $loan->update(['status' => 'dikembalikan']);

            Activity::create([
                'user_id' => Auth::id(),
                'jenis' => 'kembali',
                'aktivitas' => 'Menerima pengembalian data peminjaman #' . $loan->no_pjm,
            ]);

            $this->reset('catatan_kembali');

            Flux::toast(heading: 'Sukses', text: 'Berhasil menerima peminjaman', variant: 'success');
        } catch (\Exception $e) {
            Flux::toast(heading: 'Error', text: 'Terjadi kesalahan saat menerima pengembalian data peminjaman. silahkan coba lagi nanti ', variant: 'danger');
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
                <flux:table.column>Peminjam</flux:table.column>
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
                        <flux:table.cell>
                            <p class="text-zinc-900">{{ $row->peminjam->nama }}</p>
                            <span class="text-zinc-700 text-sm">{{ $row->peminjam->username }}</span>
                        </flux:table.cell>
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
                                    <flux:button variant="outline"
                                        :href="route(auth()->user()->role . '.loan.proses', $row->id)" color="blue"
                                        size="sm">Proses
                                    </flux:button>
                                @elseif($row->status == 'ajukan_kembali')
                                    <flux:modal.trigger name="kembali-{{ $row->id }}">
                                        <flux:button variant="outline" color="green" size="sm">Tandai Sudah
                                            Kembali</flux:button>
                                    </flux:modal.trigger>
                                @else
                                    @if (auth()->user()->role == 'admin')
                                        @if ($row->status == 'dipinjam')
                                            <flux:button variant="primary" icon="pencil-square" color="yellow"
                                                :href="route('admin.loan.edit', $row->id)" size="sm" />
                                        @else
                                            <flux:modal.trigger name="delete-{{ $row->id }}">
                                                <flux:button variant="danger" size="sm" icon="trash" />
                                            </flux:modal.trigger>
                                        @endif
                                    @endif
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
                <flux:text>Apakah kamu yakin ingin hapus data ini? data terkait juga akan ikut terhapus dan tidak dapat
                    dikembalikan lagi</flux:text>

                <form action="{{ route('admin.loan.destroy', $row->id) }}" method="post">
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

        <flux:modal name="kembali-{{ $row->id }}" wire:key="{{ $row->id }}" class="w-100">
            <div>
                <flux:heading size="xl">Konfirmasi Pengembalian</flux:heading>
             

                <div class="my-5">
                    <flux:input label="Catatan kembali" placeholder="optional" wire:model="catatan_kembali" />
                </div>

                    <div class="mt-5 flex justify-between items-center">
                        <flux:modal.close>
                            <flux:button variant="ghost" size="sm">Batal</flux:button>
                        </flux:modal.close>
                        <flux:modal.close>
                            
                            <flux:button variant="primary" color="green" wire:click="kembali({{ $row->id }})" size="sm">Ya, Terima</flux:button>
                        </flux:modal.close>
                    </div>
            </div>
        </flux:modal>
    @endforeach
</div>
