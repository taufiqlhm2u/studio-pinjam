<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\Loan;
use App\Models\Item;
use App\Models\User;
use App\Models\Activity;
use Flux\Flux;

new class extends Component {
    public $alat = '';
    public $keperluan = '';
    public $jumlah = '';

    #[Computed]
    public function itemList()
    {
        return Item::with('category')->orderBy('nama', 'asc')->get();
    }

    public function save()
    {
        $validated = $this->validate([
            'alat' => 'required|exists:items,id',
            'keperluan' => 'required|string|max:100',
            'jumlah' => 'required|integer|min:1',
        ]);

        try {
            $item = Item::findOrFail($this->alat);

            if ($item->tersedia() < $this->jumlah) {
                Flux::toast(heading: 'Peringatan', text: 'Jumlah alat melebihi yang tersedia', variant: 'warning');
                return;
            }

            $col = Loan::create([
                'no_pjm' => now()->format('Ymd') . '-' . random_int(10000, 99999),
                'item_id' => $validated['alat'],
                'peminjam_id' => Auth::id(),
                'keperluan' => $validated['keperluan'],
                'jumlah' => $validated['jumlah'],
                'tgl_pengajuan' => now(),
                'status' => 'menunggu',
            ]);

            Activity::create([
                'user_id' => Auth::id(),
                'jenis' => 'ajukan',
                'aktivitas' => 'Mengajukan data peminjaman #' . $col->no_pjm,
            ]);

            return redirect()->route('peminjam.loan.index')->with('success', 'Berhasil mengajukan data peminjaman');
        } catch (\Exception $e) {
            Flux::toast(heading: 'Error', text: 'Terjadi kesalahan saat mengajukan data peminjaman. silahkan coba lagi nanti ', variant: 'danger');
        }
    }
};
?>

<div class="mt-5">
    <flux:card>
        <form wire:submit="save">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <flux:select label="Alat" wire:model.live="alat">
                    <flux:select.option value="">-- pilih --</flux:select.option>
                    @foreach ($this->itemList as $c)
                        <flux:select.option value="{{ $c->id }}">
                            {{ $c->nama . ' - ' . $c->category->nama . ' (Tersedia ' . $c->tersedia() . ')' }}
                        </flux:select.option>
                    @endforeach
                </flux:select>

                <flux:input label="Keperluan" wire:model="keperluan" placeholder="projek, latihan..." />

                <flux:input label="Jumlah" wire:model="jumlah" placeholder="000" type="number" min="1" />

            </div>

            <div class="mt-5 text-right">
                <flux:button variant="primary" color="blue" type="submit">Tambah</flux:button>
            </div>
        </form>
    </flux:card>
</div>
