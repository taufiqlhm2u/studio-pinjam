<x-layout title="cetak laporan">
    <style>
        @media print {
            @page {
                size: landscape;
                margin: 2mm;
            }
        }
    </style>
    <div class="min-h-screen w-full">
        <div class="text-center mt-5">
            <h1 size="text-xl!">Laporan Peminjaman</h1>
            <p class="mt-3 text-sm">Dicetak: {{ now()->format('d F Y, H:i') }} WIB</p>
            <p class="text-sm">Data urut dari terbaru sampai terlama</p>
        </div>

        <div class="mt-6 text-sm">
            <table>
                <thead>
                    <tr class="bg-stone-100 border">
                        <th class="p-3">No</th>
                        <th class="p-3">No PJM</th>
                        <th class="p-3">Peminjam</th>
                        <th class="p-3">Alat</th>
                        <th class="p-3">Tgl Pengajuan</th>
                        <th class="p-3">Masa Peminjam</th>
                        <th class="p-3">Tgl Kembali</th>
                        <th class="p-3">Denda</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $i => $row)
                        <tr>
                            <td class="p-3 text-xs">{{ 1 + $i }}</td>
                            <td>
                                <p class="text-black font-semibold"> {{ $row->no_pjm }} </p>
                                <span class="text-xs">{{ $row->keperluan }}</span>
                            </td>
                            <td class="p-3 text-xs">
                                <p class="text-zinc-900">{{ $row->peminjam->nama }}</p>
                                <span class="text-zinc-700 text-xs">{{ $row->peminjam->username }}</span>
                            </td>
                            <td class="text-zinc-900">
                                {{ $row->item->nama . ' (' . $row->item->category->nama . ')' }} <br>
                                Jumlah:
                                {{ $row->jumlah }}</td>
                            <td class="text-zinc-800 text-center">
                                {{ $row->tgl_pengajuan?->translatedFormat('d M Y') ?? '-' }}
                            </td>
                            <td class="text-zinc-800">
                                Dipinjam :{{ $row->tgl_dipinjam?->translatedFormat('d M Y') ?? '-' }} <br>
                                Max Kembali: {{ $row->max_kembali?->translatedFormat('d M Y') ?? '-' }}
                            </td>
                            <td class="text-zinc-800">
                                {{ $row->returnLoan?->tgl_kembali?->translatedFormat('d M Y') ?? '-' }}
                            </td>
                            <td class="p-3 text-xs">
                                @if ($row->returnLoan)
                                    <flux:badge :color="$row->returnLoan?->kena_denda ? 'red' : 'zinc'" size="sm">
                                        {{ $row->returnLoan?->kena_denda ? 'Iya' : 'Tidak' }}</flux:badge> <br>
                                    Rp{{ number_format($row->returnLoan?->total_denda, 0, '.', '.') }}
                                    ({{ $row->returnLoan?->hari_telat }} hari)
                                @endif
                            </td>
                            <td class="p-3 text-xs">
                                <flux:badge :color="$row->statusColor()" size="sm">
                                    {{ str_replace('_', ' ', ucwords($row->status)) }}</flux:badge>
                            </td>
                            <td class="p-3 text-xs">
                                <div>
                                    <p class="text-zinc-900">Pinjam: {{ $row->petugas?->nama ?? '-' }}
                                        ({{ $row->petugas?->username ?? '-' }})</p>
                                    <p class="text-zinc-900">Kembali: {{ $row->returnLoan?->user?->nama ?? '-' }}
                                        ({{ $row->returnLoan?->user?->username ?? '-' }})</p>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="20">
                                <p class="text-center mt-10">Tidak ada data yang ditemukan</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            window.print();
        })
    </script>
</x-layout>
