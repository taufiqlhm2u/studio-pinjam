<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\Fine;
use App\Models\Activity;
use Flux\Flux;

new class extends Component {

    public $denda = '';

    public function save()
    {
        $validated = $this->validate([
            'denda' => 'required|numeric|min:0'
        ]);

        try {
            $col = Fine::create([
                'denda' => $validated['denda']
            ]);

            Activity::create([
                'user_id' => Auth::id(),
                'jenis' => 'tambah',
                'aktivitas' => 'Menambahkan settingan denda Rp' . number_format($col->denda, 0, '.', '.')
            ]);

            return redirect()->route('admin.fine.index')->with('success', 'Berhasil menambahkan denda');
            } catch (\Exception $e) {
            Flux::toast(
                heading: 'Error',
                text: 'Terjadi kesalahan saat menambahkan denda. silahkan coba lagi nanti',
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
                <flux:button variant="primary" color="blue" type="submit">Tambah</flux:button>
            </div>
        </form>
    </flux:card>
</div>
