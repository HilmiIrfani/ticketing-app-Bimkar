<x-layouts.admin title="Manajemen Tiket">
    <div class="container mx-auto p-10">
        <div class="flex">
            <h1 class="text-3xl font-semibold mb-4">Manajemen Tiket</h1>
        </div>
        <p class="text-sm text-gray-500 mb-4">
            Untuk menambah, mengedit, atau menghapus tiket, klik <b>Kelola</b> untuk membuka halaman detail event.
        </p>
        <div class="overflow-x-auto rounded-box bg-white p-5 shadow-xs">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Event</th>
                        <th>Tipe</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tickets as $index => $ticket)
                    <tr>
                        <th>{{ $index + 1 }}</th>
                        <td>{{ $ticket->event?->judul ?? '-' }}</td>
                        <td class="capitalize">{{ $ticket->tipe }}</td>
                        <td>Rp {{ number_format($ticket->harga, 0, ',', '.') }}</td>
                        <td>{{ $ticket->stok }}</td>
                        <td>
                            <a href="{{ route('admin.events.show', $ticket->event_id) }}" class="btn btn-sm btn-primary">Kelola</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada tiket tersedia.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.admin>
