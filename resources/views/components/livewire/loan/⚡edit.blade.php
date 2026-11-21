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
    public $status = 'dipinjam';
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
        $this->max_kembali = $row->max_kembali?->translatedFormat('Y-m-d');
        $this->tgl_pengajuan = $row->tgl_pengajuan?->translatedFormat('Y-m-d');
        $this->status = $row->status;
        $this->catatan = $row->catatan;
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
            // 'jumlah' => 'required|integer|min:1',
            'status' => 'required',
            'max_kembali' => 'required|date|after_or_equal:' . $this->data->tgl_dipinjam,
            'catatan' => 'nullable|string|max:100',
        ]);

        try {
            // $item = Item::findOrFail($this->alat);

            // if ($item->tersedia() < $this->jumlah) {
            //     Flux::toast(heading: 'Peringatan', text: 'Jumlah alat melebihi yang tersedia', variant: 'warning');
            //     return;
            // }

            $col = Loan::findOrFail($this->data->id);

            $col->update([
                'keperluan' => $validated['keperluan'],
                'max_kembali' => $validated['max_kembali'],
                'status' => $validated['status'],
                'catatan' => $validated['catatan'],
            ]);

            Activity::create([
                'user_id' => Auth::id(),
                'jenis' => 'edit',
                'aktivitas' => 'Mengubah data peminjaman #' . $col->no_pjm,
            ]);

            return redirect()->route('admin.loan.index')->with('success', 'Berhasil mengubah data peminjaman');
        } catch (\Exception $e) {
            Flux::toast(heading: 'Error', text: 'Terjadi kesalahan saat mengubah data peminjaman. silahkan coba lagi nanti', variant: 'danger');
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
                        <flux:select.option value="dipinjam">Dipinjam</flux:select.option>
                        <flux:select.option value="dibatalkan">Batalkan</flux:select.option>
                    </flux:select>
                    <i>Dipinjam pada: {{ $this->data->tgl_dipinjam?->translatedFormat('d M Y') }}</i>
                </div>

                <flux:input label="Max kembali" wire:model="max_kembali" type="date" />

                <flux:input label="Catatan (kondisi dll)" wire:model="catatan"
                    placeholder="diberikan dalam kondisi bagus... (bisa dikosongkan)" />

                <p class="mt-5 italic">Petugas yang memproses: {{ $this->data->petugas->nama }}
                </p>

            </div>

            <div class="mt-5 text-right">
                <flux:button variant="primary" color="blue" type="submit">Simpan</flux:button>
            </div>
        </form>
    </flux:card>
</div>
