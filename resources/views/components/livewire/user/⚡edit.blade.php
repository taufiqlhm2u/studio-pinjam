<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\User;
use App\Models\Activity;
use Flux\Flux;

new class extends Component {

    public $data;

    public $nama = '';
    public $username = '';
    public $password = '';
    public $konfirmasi_kata_sandi = '';
    public $no_telepon = '';
    public $role = '';
    public $status_aktif = '';

    public function mount(User $row) 
    {
        $this->data = $row;
        $this->username = $row->username;
        $this->nama = $row->nama;
        $this->no_telepon = $row->no_telepon;
        $this->role = $row->role;
        $this->status_aktif = $row->is_aktif;
    }

    public function save()
    {
        $validated = $this->validate([
            'username' => 'required|string|max:50|unique:users,username,' . $this->data->id,
            'nama' => 'required|string|max:50',
            'password' => 'nullable|string|min:6',
            'konfirmasi_kata_sandi' => 'required_with:password|same:password',
            'no_telepon' => 'required|regex:/^08[0-9]+$/|min:10|max:15',
            'role' => 'required|in:admin,petugas,peminjam',
            'status_aktif' => 'required',
        ]);

        try {
            $col = User::findOrFail($this->data->id);

            $upd = [
                'username' => $validated['username'],
                'nama' => $validated['nama'],
                'no_telepon' => $validated['no_telepon'],
                'role' => $validated['role'],
                'is_aktif' => $validated['status_aktif'],
            ];

            if (filled($this->password)) {
                $upd['password'] = Hash::make($validated['password']);
            }

            $col->update($upd);

            $beda = $this->data->username != $col->username ? ' menjadi ' . $col->username : '';

            Activity::create([
                'user_id' => Auth::id(),
                'jenis' => 'edit',
                'aktivitas' => 'Mengubah data user dengan username ' . $this->data->username . $beda,
            ]);

            return redirect()->route('admin.user.index')->with('success', 'Berhasil mengubah data user');
        } catch (\Exception $e) {
            Flux::toast(heading: 'Error', text: 'Terjadi kesalahan saat mengubah data user. silahkan coba lagi nanti', variant: 'danger');
        }
    }
};
?>

<div class="mt-5">
    <flux:card>
        <form wire:submit="save">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <flux:input label="Nama Lengkap" wire:model="nama" placeholder="masukan nama lengkap" />

                <flux:input label="Username" wire:model="username" placeholder="buat username" />

                <flux:input label="Password (optional)" type="password" viewable wire:model="password"
                    placeholder="ubah password" />

                <flux:input label="Konfirmasi Password" type="password" viewable wire:model="konfirmasi_kata_sandi"
                    placeholder="konfirmasi password" />

                <flux:input label="No Telp (08***)" wire:model="no_telepon" placeholder="08****" />

                <flux:select label="Role" wire:model.live="role">
                    <flux:select.option value="">-- pilih --</flux:select.option>
                    <flux:select.option value="admin">Admin</flux:select.option>
                    <flux:select.option value="petugas">petugas</flux:select.option>
                    <flux:select.option value="peminjam">Peminjam</flux:select.option>
                </flux:select>

                <flux:select label="Status Aktif" wire:model.live="status_aktif">
                    <flux:select.option value="">-- pilih --</flux:select.option>
                    <flux:select.option value="1">Aktif</flux:select.option>
                    <flux:select.option value="0">Tidak Aktif</flux:select.option>
                </flux:select>

            </div>

            <div class="mt-5 text-right">
                <flux:button variant="primary" color="blue" type="submit">Simpan</flux:button>
            </div>
        </form>
    </flux:card>
</div>
