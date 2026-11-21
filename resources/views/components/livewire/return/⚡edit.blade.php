<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\ReturnLoan;
use App\Models\Item;
use App\Models\User;
use App\Models\Activity;
use App\Models\Fine;
use Flux\Flux;

new class extends Component {
    public $data;

    public $tgl_kembali = '';
    public $catatan = '';

    public function mount(ReturnLoan $row)
    {
        $this->data = $row;

        $this->tgl_kembali = $row->tgl_kembali?->translatedFormat('Y-m-d');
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
            'tgl_kembali' => 'required|date|after_or_equal:' . $this->data->loan->tgl_dipinjam,
            'catatan' => 'nullable|string|max:100',
        ]);

        try {
            $col = ReturnLoan::findOrFail($this->data->id);

            $denda = Fine::first();

            $hari_telat = max(0, $this->data->loan->max_kembali->startOfDay()->diffInDays($this->tgl_kembali, false));
            $kena = $hari_telat > 0;
            $total = $hari_telat * ($denda?->denda ?? 0);

            $col->update([
                'tgl_kembali' => $validated['tgl_kembali'],
                'catatan' => $validated['catatan'],
                'kena_denda' => $kena,
                'hari_telat' => $hari_telat,
                'total_denda' => $total,
            ]);

            Activity::create([
                'user_id' => Auth::id(),
                'jenis' => 'edit',
                'aktivitas' => 'Mengubah data pengembalian dari peminjaman #' . $col->no_pjm,
            ]);

            return redirect()->route(auth()->user()->role .'.return.index')->with('success', 'Berhasil mengubah data pengembalian');
        } catch (\Exception $e) {
            Flux::toast(heading: 'Error', text: 'Terjadi kesalahan saat mengubah data pengembalian. silahkan coba lagi nanti', variant: 'danger');
        }
    }
};
?>

<div class="mt-5">
    <flux:card>
        <form wire:submit="save">
            <h2>Informasi</h2>
            <p>No PJM: {{ $this->data->loan->no_pjm }}</p>
            <p>Peminjam: {{ $this->data->loan->peminjam->user }}</p>
            <p>Alat: {{ $this->data->loan->item->nama }}</p>
            <p>Tanggal Pinjam: {{ $this->data->loan->tgl_dipinjam?->translatedFormat('d M Y') }}</p>
            <p>Max kembali: {{ $this->data->loan->max_kembali?->translatedFormat('d M Y') }}</p>
            <p>Denda: {{ $this->data->kena_denda ? 'Ya' : 'Tidak' }},
                Rp{{ number_format($this->data->total_denda, 0, '.', '.') }}</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-5">

                @if (auth()->user()->role == 'admin')
                    <flux:input label="Tanggal kembali" wire:model="tgl_kembali" type="date" />
                @endif

                <flux:input label="Catatan (kondisi dll)" wire:model="catatan"
                    placeholder="diberikan dalam kondisi bagus... (bisa dikosongkan)" />

            </div>

            <div class="mt-5 text-right">
                <flux:button variant="primary" color="blue" type="submit">Simpan</flux:button>
            </div>
        </form>
    </flux:card>
</div>
