<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\Loan;
use App\Models\Item;
use App\Models\User;
use App\Models\Activity;
use Flux\Flux;

new class extends Component {
    public $data;

    public $alat = '';
    public $peminjam = '';
    public $keperluan = '';
    public $jumlah = '';
    public $status = '';
    public $max_kembali = '';
    public $catatan = '';
    public $tgl_pengajuan = '';

    public function mount(Loan $row)
    {
        $this->data = $row;
        $this->alat = $row->item_id;
        $this->peminjam = $row->peminjam_id;
        $this->keperluan = $row->keperluan;
        $this->jumlah = $row->jumlah;
        $this->tgl_pengajuan = $row->tgl_pengajuan?->translatedFormat('Y-m-d');
    }

    #[Computed]
    public function peminjamList()
    {
        return User::where('role', 'peminjam')->orderBy('nama', 'asc')->get();
    }

    #[Computed]
    public function itemList()
    {
        return Item::with('category')->orderBy('nama', 'asc')->get();
    }

    public function save()
    {
        $validated = $this->validate([
            // 'alat' => 'required|exists:items,id',
            // 'peminjam' => 'required|exists:users,id',
            'keperluan' => 'required|string|max:100',
            'jumlah' => 'required|integer|min:1',
            'status' => 'required',
            'max_kembali' => 'required_if:status,dipinjam|nullable|date|after_or_equal:today',
            'catatan' => 'nullable|string|max:100',
        ]);

        try {
            $item = Item::findOrFail($this->alat);

            if ($this->status == 'dipinjam') {
                if ($item->tersedia() < $this->jumlah) {
                    Flux::toast(heading: 'Peringatan', text: 'Jumlah alat melebihi yang tersedia', variant: 'warning');
                    return;
                }
            }

            $col = Loan::findOrFail($this->data->id);

            $col->update([
                'keperluan' => $validated['keperluan'],
                'petugas_id' => Auth::id(),
                'max_kembali' => $this->status == 'dipinjam' ? $validated['max_kembali'] : null,
                'tgl_dipinjam' => now(),
                'status' => $validated['status'],
                'catatan' => $validated['catatan'],
            ]);

            $setuju = $this->status == 'dipinjam';

            Activity::create([
                'user_id' => Auth::id(),
                'jenis' => $setuju ? 'setuju' : 'tolak',
                'aktivitas' => $setuju ? 'Menyetujui data peminjaman #' . $col->no_pjm : 'Menolak  data peminjaman #' . $col->no_pjm,
            ]);

            return redirect()
                ->route(auth()->user()->role . '.loan.index')
                ->with('success', 'Berhasil memproses data peminjaman');
        } catch (\Exception $e) {
            Flux::toast(heading: 'Error', text: 'Terjadi kesalahan saat memproses data peminjaman. silahkan coba lagi nanti ' . $e->getMessage(), variant: 'danger');
        }
    }
};
?>

<div class="mt-5">
    <flux:card>
        <form wire:submit="save">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <flux:select label="Peminjam" wire:model.live="peminjam" disabled>
                    <flux:select.option value="">-- pilih --</flux:select.option>
                    @foreach ($this->peminjamList as $c)
                        <flux:select.option value="{{ $c->id }}">{{ $c->nama . ' (' . $c->username . ')' }}
                        </flux:select.option>
                    @endforeach
                </flux:select>

                <flux:select label="Alat" wire:model.live="alat" disabled>
                    <flux:select.option value="">-- pilih --</flux:select.option>
                    @foreach ($this->itemList as $c)
                        <flux:select.option value="{{ $c->id }}">
                            {{ $c->nama . ' - ' . $c->category->nama . ' (Tersedia ' . $c->tersedia() . ')' }}
                        </flux:select.option>
                    @endforeach
                </flux:select>

                <flux:input label="Keperluan" wire:model="keperluan" placeholder="projek, latihan..." />

                <flux:input label="Jumlah" wire:model="jumlah" placeholder="000" type="number" min="1"
                    readonly />

                <flux:input label="Tanggal Pengajuan" wire:model="tgl_pengajuan" type="date" readonly />

                <div>
                    <flux:select label="Status" wire:model.live="status">
                        <flux:select.option value="">-- pilih --</flux:select.option>
                        <flux:select.option value="dipinjam">Setuju dan pinjamkan</flux:select.option>
                        <flux:select.option value="ditolak">Tolak</flux:select.option>
                    </flux:select>
                </div>

                <flux:input label="Max kembali" wire:model="max_kembali" type="date" />

                <flux:input label="Catatan (kondisi dll)" wire:model="catatan"
                    placeholder="diberikan dalam kondisi bagus... (bisa dikosongkan)" />

            </div>

            <div class="mt-5 text-right">
                <flux:button variant="primary" color="blue" type="submit">Proses</flux:button>
            </div>
        </form>
    </flux:card>
</div>
