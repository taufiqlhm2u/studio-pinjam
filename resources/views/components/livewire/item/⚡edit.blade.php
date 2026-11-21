<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\Item;
use App\Models\Category;
use App\Models\Activity;
use Flux\Flux;

new class extends Component {
    public $data;

    public $nama_alat = '';
    public $kategori = '';
    public $jumlah = '';
    public $rusak = 0;
    public $lokasi = '';

    public function mount(Item $row)
    {
        $this->data = $row;
        $this->nama_alat = $row->nama;
        $this->kategori = $row->category_id;
        $this->jumlah = $row->jumlah;
        $this->rusak = $row->rusak;
        $this->lokasi = $row->lokasi;
    }

    #[Computed]
    public function categoryPilih()
    {
        return Category::orderBy('nama', 'asc')->get();
    }

    public function save()
    {
        $validated = $this->validate([
            'nama_alat' => 'required|string|max:50|unique:items,nama,' . $this->data->id,
            'kategori' => 'required|exists:categories,id',
            'jumlah' => 'required|integer|min:1',
            'rusak' => 'required|integer|min:0|max:' . $this->jumlah,
            'lokasi' => 'required|string|max:100',
        ]);

        try {
            $col = Item::findOrFail($this->data->id);
            
            $col->update([
                'nama' => $validated['nama_alat'],
                'category_id' => $validated['kategori'],
                'jumlah' => $validated['jumlah'],
                'rusak' => $validated['rusak'],
                'lokasi' => $validated['lokasi'],
            ]);

            $beda = $this->data->nama != $col->nama ? ' menjadi ' . $col->nama : '';

            Activity::create([
                'user_id' => Auth::id(),
                'jenis' => 'edit',
                'aktivitas' => 'Mengubah data alat ' . $this->data->nama . $beda,
            ]);

            return redirect()->route('admin.item.index')->with('success', 'Berhasil mengubah data alat');
        } catch (\Exception $e) {
            Flux::toast(heading: 'Error', text: 'Terjadi kesalahan saat mengubah data alat. silahkan coba lagi nanti', variant: 'danger');
        }
    }
};
?>

<div class="mt-5">
    <flux:card>
        <form wire:submit="save">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <flux:input label="Nama Alat" wire:model="nama_alat" placeholder="masukan nama" />

                <flux:select label="Kategori" wire:model.live="kategori">
                    <flux:select.option value="">-- pilih --</flux:select.option>
                    @foreach ($this->categoryPilih as $c)
                        <flux:select.option value="{{ $c->id }}">{{ $c->nama }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:input label="Jumlah" wire:model="jumlah" placeholder="000" type="number" min="1" />

                <flux:input label="Jumlah Alat Rusak" wire:model="rusak" placeholder="000" type="number"
                    min="0" />

                <flux:input label="Lokasi penyimpanan" wire:model="lokasi" placeholder="masukan lokasi alat disimpan" />
            </div>

            <div class="mt-5 text-right">
                <flux:button variant="primary" color="blue" type="submit">Simpan</flux:button>
            </div>
        </form>
    </flux:card>
</div>
