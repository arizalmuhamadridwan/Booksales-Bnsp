<div class="space-y-3 p-4">
    <div>
        <span class="font-semibold">Nama Buku:</span>
        <p class="text-gray-700">{{ $record->buku->nama_buku }}</p>
    </div>

    <div>
        <span class="font-semibold">Kode Buku:</span>
        <p class="text-gray-700">{{ $record->buku->kode_buku }}</p>
    </div>

    <div>
        <span class="font-semibold">Harga Buku:</span>
        <p class="text-gray-700">Rp{{ number_format($record->buku->harga_buku, 0, ',', '.') }}</p>
    </div>

    <div>
        <span class="font-semibold">Tanggal Transaksi:</span>
        <p class="text-gray-700">{{ $record->created_at->format('d M Y H:i') }}</p>
    </div>
</div>
