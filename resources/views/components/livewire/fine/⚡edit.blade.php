<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\Fine;
use App\Models\Activity;
use Flux\Flux;

new class extends Component {
    public $data;

    public $denda = '';

    public function mount(Fine $row)
    {
        $this->data = $row;
        $this->denda = $row->denda;
    }

    public function save()
    {
        $validated = $this->validate([
            'denda' => 'required|numeric|min:0'
        ]);

        try {
            $col = Fine::findOrFail($this->data->id);
            
            $col->update([
                'denda' => $validated['denda']
            ]);

            Activity::create([
                'user_id' => Auth::id(),
                'jenis' => 'edit',
                'aktivitas' => 'Mengubah settingan denda Rp' . number_format($this->data->denda, 0, '.', '.') . ' menjadi Rp' . number_format($col->denda, 0, '.', '.') 
            ]);

            return redirect()->route('admin.fine.index')->with('success', 'Berhasil mengubah denda');
            } catch (\Exception $e) {
            Flux::toast(
                heading: 'Error',
                text: 'Terjadi kesalahan saat mengubah denda. silahkan coba lagi nanti',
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
                <flux:input label="Denda" type="number" wire:model="denda" placeholder="10000" min="0" />
            </div>

            <div class="mt-5 text-right">
                <flux:button variant="primary" color="blue" type="submit">Simpan</flux:button>
            </div>
        </form>
    </flux:card>
</div>