<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\User;
use App\Models\Activity;
use Flux\Flux;

new class extends Component {

    public $nama = '';
    public $username = '';
    public $password = '';
    public $konfirmasi_kata_sandi = '';
    public $no_telepon = '';
    public $role = '';
    public $status_aktif = '';

    public function save()
    {
        $validated = $this->validate([
            'username' => 'required|string|max:50|unique:users,username',
            'nama' => 'required|string|max:50',
            'password' => 'required|string|min:6',
            'konfirmasi_kata_sandi' => 'required|same:password',
            'no_telepon' => 'required|regex:/^08[0-9]+$/|min:10|max:15',
            'role' => 'required|in:admin,petugas,peminjam',
            'status_aktif' => 'required',
        ]);

        try {
            $col = User::create([
                'username' => $validated['username'],
                'nama' => $validated['nama'],
                'password' => Hash::make($validated['password']),
                'no_telepon' => $validated['no_telepon'],
                'role' => $validated['role'],
                'is_aktif' => $validated['status_aktif'],
            ]);

            Activity::create([
                'user_id' => Auth::id(),
                'jenis' => 'tambah',
                'aktivitas' => 'Menambahkan data user dengan username ' . $col->username
            ]);

            return redirect()->route('admin.user.index')->with('success', 'Berhasil menambahkan data user');
            } catch (\Exception $e) {
            Flux::toast(
                heading: 'Error',
                text: 'Terjadi kesalahan saat menambahkan data user. silahkan coba lagi nanti',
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
                <flux:input label="Nama Lengkap" wire:model="nama" placeholder="masukan nama lengkap" />

                <flux:input label="Username" wire:model="username" placeholder="buat username" />

                <flux:input label="Password" type="password" viewable wire:model="password" placeholder="buat password" />

                <flux:input label="Konfirmasi Password" type="password" viewable wire:model="konfirmasi_kata_sandi" placeholder="konfirmasi password" />
                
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
                <flux:button variant="primary" color="blue" type="submit">Tambah</flux:button>
            </div>
        </form>
    </flux:card>
</div>
