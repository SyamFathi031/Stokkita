<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Barang - StokKita</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

    <div class="max-w-4xl mx-auto">
        <h1 class="text-2xl font-bold mb-6">Manajemen Barang Gudang</h1>

        <div class="bg-white p-6 rounded-lg shadow-md mb-8">
            <h2 class="font-semibold mb-4 text-blue-600">Tambah Barang Baru</h2>
            <form action="{{ route('products.store') }}" method="POST" class="grid grid-cols-2 gap-4">
                @csrf
                <input type="text" name="name" placeholder="Nama Barang" class="border p-2 rounded" required>
                <input type="text" name="sku" placeholder="Kode SKU / Barcode" class="border p-2 rounded" required>
                <input type="number" name="stock" placeholder="Stok Awal" class="border p-2 rounded" required>
                <input type="number" name="price" placeholder="Harga Satuan" class="border p-2 rounded" required>
                <button type="submit" class="col-span-2 bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Simpan Barang</button>
            </form>
        </div>

        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-3">Nama</th>
                        <th class="p-3">SKU</th>
                        <th class="p-3">Stok</th>
                        <th class="p-3">Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $p)
                    <tr class="border-b">
                        <td class="p-3">{{ $p->name }}</td>
                        <td class="p-3 font-mono text-sm">{{ $p->sku }}</td>
                        <td class="p-3">{{ $p->stock }}</td>
                        <td class="p-3">Rp {{ number_format($p->price) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <a href="/dashboard" class="inline-block mt-4 text-blue-600">← Kembali ke Dashboard</a>
    </div>

</body>
</html>