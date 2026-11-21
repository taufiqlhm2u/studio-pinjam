@props([
    'title' => null,
])
<x-layout :title="$title">
    <div class="min-h-screen w-full bg-zinc-100">
        <flux:sidebar sticky collapsible="mobile" class="bg-white border-r border-fuchsia-200">
            <flux:sidebar.header>
                <flux:brand href="/">
                    <img src="{{ asset('image/logo_pinjamstudio.png') }}" alt="" width="150">
                </flux:brand>
            </flux:sidebar.header>

            <flux:sidebar.nav>
                <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')">
                    Dashboard</flux:sidebar.item>

                @if (auth()->user()->role == 'admin')
                    <flux:sidebar.item icon="users" :href="route('admin.user.index')"
                        :current="request()->routeIs('admin.user*')">User</flux:sidebar.item>

                    <flux:sidebar.item icon="numbered-list" :href="route('admin.category.index')"
                        :current="request()->routeIs('admin.category*')">Kategori</flux:sidebar.item>

                    <flux:sidebar.item icon="video-camera" :href="route('admin.item.index')"
                        :current="request()->routeIs('admin.item*')">Alat</flux:sidebar.item>

                    <flux:sidebar.item icon="arrow-uturn-right" :href="route('admin.loan.index')"
                        :current="request()->routeIs('admin.loan*')">Peminjaman</flux:sidebar.item>

                    <flux:sidebar.item icon="arrow-uturn-left" :href="route('admin.return.index')"
                        :current="request()->routeIs('admin.return*')">Pengembalian</flux:sidebar.item>

                    <flux:sidebar.item icon="banknotes" :href="route('admin.fine.index')"
                        :current="request()->routeIs('admin.fine*')">Denda</flux:sidebar.item>

                    <flux:sidebar.item icon="clock" :href="route('admin.activity')"
                        :current="request()->routeIs('admin.activity*')">Aktivitas</flux:sidebar.item>
                @elseif(auth()->user()->role == 'petugas')
                    <flux:sidebar.item icon="video-camera" :href="route('petugas.item.index')"
                        :current="request()->routeIs('petugas.item*')">Alat</flux:sidebar.item>

                    <flux:sidebar.item icon="arrow-uturn-right" :href="route('petugas.loan.index')"
                        :current="request()->routeIs('petugas.loan*')">Peminjaman</flux:sidebar.item>

                    <flux:sidebar.item icon="arrow-uturn-left" :href="route('petugas.return.index')"
                        :current="request()->routeIs('petugas.return*')">Pengembalian</flux:sidebar.item>

                    <flux:sidebar.item icon="printer" :href="route('petugas.laporan')"
                        :current="request()->routeIs('petugas.laporan')" target="_blank">Cetak Laporan</flux:sidebar.item>
                @else
                    <flux:sidebar.item icon="video-camera" :href="route('peminjam.item.index')"
                        :current="request()->routeIs('peminjam.item*')">Alat</flux:sidebar.item>

                    <flux:sidebar.item icon="arrow-uturn-right" :href="route('peminjam.loan.index')"
                        :current="request()->routeIs('peminjam.loan*')">Peminjaman</flux:sidebar.item>

                    <flux:sidebar.item icon="arrow-uturn-left" :href="route('peminjam.return.index')"
                        :current="request()->routeIs('peminjam.return*')">Pengembalian</flux:sidebar.item>
                @endif
            </flux:sidebar.nav>

            <flux:spacer />

            <flux:dropdown position="top" align="start">
                <flux:profile name="{{ auth()->user()->nama }}" />

                <flux:menu>
                    <flux:modal.trigger name="logout">
                        <flux:menu.item class="text-red-500!">
                            <flux:icon.arrow-right-start-on-rectangle />
                            Logout
                        </flux:menu.item>
                    </flux:modal.trigger>
                </flux:menu>
            </flux:dropdown>
        </flux:sidebar>

        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-3" />
        </flux:header>

        <flux:modal name="logout" class="w-100">
            <div class="space-y-5">
                <flux:heading size="xl">Konfirmasi Logout</flux:heading>
                <flux:text>Apakah kamu yakin ingin keluar dari sistem?</flux:text>

                <form action="{{ route('logout') }}" method="post">
                    @csrf
                    <div class="mt-5 flex justify-between items-center">
                        <flux:modal.close>
                            <flux:button variant="ghost" size="sm">Batal</flux:button>
                        </flux:modal.close>
                        <flux:button variant="danger" type="submit" size="sm">Ya, Logout</flux:button>
                    </div>
                </form>
            </div>
        </flux:modal>

        <flux:main>
            {{ $slot }}
        </flux:main>
    </div>
</x-layout>
