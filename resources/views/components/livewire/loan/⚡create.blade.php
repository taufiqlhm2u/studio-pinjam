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
    public $peminjam = '';
    public $keperluan = '';
    public $jumlah = '';
    public $status = 'dipinjam';
    public $max_kembali = '';
    public $catatan = '';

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
            'alat' => 'required|exists:items,id',
            'peminjam' => 'required|exists:users,id',
            'keperluan' => 'required|string|max:100',
            'jumlah' => 'required|integer|min:1',
            'status' => 'required',
            'max_kembali' => 'required|date|after_or_equal:today',
            'catatan' => 'nullable|string|max:100',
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
                'peminjam_id' => $validated['peminjam'],
                'petugas_id' => Auth::id(),
                'keperluan' => $validated['keperluan'],
                'jumlah' => $validated['jumlah'],
                'max_kembali' => $validated['max_kembali'],
                'tgl_dipinjam' => now(),
                'status' => $validated['status'],
                'catatan' => $validated['catatan'],
            ]);

            Activity::create([
                'user_id' => Auth::id(),
                'jenis' => 'tambah',
                'aktivitas' => 'Menambahkan data peminjaman #' . $col->no_pjm,
            ]);

            return redirect()->route('admin.loan.index')->with('success', 'Berhasil menambahkan data peminjaman');
        } catch (\Exception $e) {
            Flux::toast(heading: 'Error', text: 'Terjadi kesalahan saat menambahkan data peminjaman. silahkan coba lagi nanti', variant: 'danger');
        }
    }
};
?>

<div class="mt-5">
    <flux:card>
        <form wire:submit="save">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <flux:select label="Peminjam" wire:model.live="peminjam">
                    <flux:select.option value="">-- pilih --</flux:select.option>
                    @foreach ($this->peminjamList as $c)
                        <flux:select.option value="{{ $c->id }}">{{ $c->nama . ' (' . $c->username . ')' }}
                        </flux:select.option>
                    @endforeach
                </flux:select>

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

                <flux:input label="Tanggal Pengajuan" type="date" readonly />

                <flux:select label="Status" wire:model.live="status" disabled>
                    <flux:select.option value="">-- pilih --</flux:select.option>
                    <flux:select.option value="dipinjam">Dipinjam</flux:select.option>
                    <flux:select.option value="dibatalkan">Dibatalkan</flux:select.option>
                </flux:select>

                <flux:input label="Max kembali" wire:model="max_kembali" type="date" />

                <flux:input label="Catatan (kondisi dll)" wire:model="catatan" placeholder="diberikan dalam kondisi bagus... (bisa dikosongkan)" />


            </div>

            <p class="mt-5 italic">Untuk tambah maka akan lansung berstatus dipinjam dan tidak ada tanggal pengajuan</p>

            <div class="mt-5 text-right">
                <flux:button variant="primary" color="blue" type="submit">Tambah</flux:button>
            </div>
        </form>
    </flux:card>
</div>
