<x-sidebar title="Dashboard">
    <h1 class="text-2xl">Hello, {{ auth()->user()->nama }}</h1>

    <flux:separator class="my-4!" />

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <flux:card>
            <p>Alat</p>
            <flux:heading size="xl">{{ $alat }}</flux:heading>
        </flux:card>
        <flux:card>
            <p>Peminjaman</p>
            <flux:heading size="xl">{{ $loan }}</flux:heading>
        </flux:card>
        <flux:card>
            <p>Peminjaman hari ini</p>
            <flux:heading size="xl">{{ $loanToday }}</flux:heading>
        </flux:card>
    </div>

    <flux:card class="mt-5">
    <h2 class="text-xl mb-3">Peminjaman Terakhir</h2>
        <flux:table>
            <flux:table.columns>
       
                    <flux:table.column>No</flux:table.column>
                    <flux:table.column>No PJM</flux:table.column>
                    <flux:table.column>Peminjam</flux:table.column>
                    <flux:table.column>Alat</flux:table.column>
                    <flux:table.column>Tgl Pengajuan</flux:table.column>
                    <flux:table.column>Masa Peminjam</flux:table.column>
                    <flux:table.column>Tgl Kembali</flux:table.column>
                    <flux:table.column>Denda</flux:table.column>
                    <flux:table.column>Status</flux:table.column>
                    <flux:table.column>Petugas</flux:table.column>
                
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($lastData as $i => $row)
                    <flux:table.row>
                        <flux:table.cell>{{ 1 + $i }}</flux:table.cell>
                        <flux:table.cell>
                            <p class="text-black font-semibold"> {{ $row->no_pjm }} </p>
                            <span>{{ $row->keperluan }}</span>
                        </flux:table.cell>
                        <flux:table.cell>
                            <p class="text-zinc-900">{{ $row->peminjam->nama }}</p>
                            <span class="text-zinc-700">{{ $row->peminjam->username }}</span>
                        </flux:table.cell>
                        <flux:table.cell class="text-zinc-900">
                            {{ $row->item->nama . ' (' . $row->item->category->nama . ')' }} <br>
                            Jumlah:
                            {{ $row->jumlah }}</flux:table.cell>
                        <flux:table.cell class="text-zinc-800">
                            {{ $row->tgl_pengajuan?->translatedFormat('d M Y') ?? '-' }} 
                        </flux:table.cell>
                        <flux:table.cell class="text-zinc-800">
                            Dipinjam :{{ $row->tgl_dipinjam?->translatedFormat('d M Y') ?? '-' }} <br>
                            Max Kembali: {{ $row->max_kembali?->translatedFormat('d M Y') ?? '-' }}
                        </flux:table.cell>
                        <flux:table.cell class="text-zinc-800">
                            {{ $row->returnLoan?->tgl_kembali?->translatedFormat('d M Y') ?? '-' }}
                        </flux:table.cell>
                        <flux:table.cell>
                            @if ($row->returnLoan)
                                <flux:badge :color="$row->returnLoan?->kena_denda ? 'red' : 'zinc'" size="sm">
                                    {{ $row->returnLoan?->kena_denda ? 'Iya' : 'Tidak' }}</flux:badge> <br>
                                Rp{{ number_format($row->returnLoan?->total_denda, 0, '.', '.') }}
                                ({{ $row->returnLoan?->hari_telat }} hari)
                            @endif
                        </flux:table.cell>
                        <flux:table.cell>
                            <flux:badge :color="$row->statusColor()" size="sm">
                                {{ str_replace('_', ' ', ucwords($row->status)) }}</flux:badge>
                        </flux:table.cell>
                        <flux:table.cell>
                            <div>
                                <p class="text-zinc-900">Pinjam: {{ $row->petugas?->nama ?? '-' }}
                                    ({{ $row->petugas?->username ?? '-' }})</p>
                                <p class="text-zinc-900">Kembali: {{ $row->returnLoan?->user?->nama ?? '-' }}
                                    ({{ $row->returnLoan?->user?->username ?? '-' }})</p>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="20">
                            <p class="text-center mt-10">Tidak ada data yang ditemukan</p>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>
</x-sidebar>
