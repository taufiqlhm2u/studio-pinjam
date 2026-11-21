<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\Category;
use App\Models\Activity;
use Flux\Flux;

new class extends Component {
    public $data;

    public $nama_kategori = '';

    public function mount(Category $row) 
    {
        $this->data = $row;
        $this->nama_kategori = $row->nama;
    }

    public function save()
    {
        $validated = $this->validate([
            'nama_kategori' => 'required|string|max:50|unique:categories,nama,' . $this->data->id
        ]);

        try {
            $col = Category::findOrFail($this->data->id);
            
            $col->update([
                'nama' => $validated['nama_kategori']
            ]);

            Activity::create([
                'user_id' => Auth::id(),
                'jenis' => 'edit',
                'aktivitas' => 'mengubah data kategori ' . $this->data->nama . ' menjadi ' . $col->nama
            ]);

            return redirect()->route('admin.category.index')->with('success', 'Berhasil mengubah data kategori');
            } catch (\Exception $e) {
            Flux::toast(
                heading: 'Error',
                text: 'Terjadi kesalahan saat mengubah data kategori. silahkan coba lagi nanti',
                variant: 'danger'
            );
        }
    }
};
?>

<div class="mt-5">
    <flux:card>
        <form wire:submit="save">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <flux:input label="Nama Kategori" wire:model="nama_kategori" placeholder="masukan nama kategori" />
            </div>

            <div class="mt-5 text-right">
                <flux:button variant="primary" color="blue" type="submit">Simpan</flux:button>
            </div>
        </form>
    </flux:card>
</div>