<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - StokKita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Agar sidebar rapi saat di-scroll */
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #2d314d; border-radius: 10px; }

        /* Dark Mode Overrides */
        html.dark body, html.dark .bg-gray-50, html.dark .bg-white {
            background-color: #121212 !important;
            color: #e0e0e0 !important;
            border-color: #333 !important;
        }
        html.dark .bg-white {
            background-color: #1e1e1e !important;
        }
        html.dark .text-gray-800, html.dark .text-gray-900, html.dark .text-gray-700 {
            color: #f3f4f6 !important;
        }
        html.dark .text-gray-600, html.dark .text-gray-500 {
            color: #9ca3af !important;
        }
        html.dark .text-gray-400 {
            color: #8b92a1 !important;
        }
        html.dark .border-gray-100, html.dark .border-gray-200, html.dark .border-b, html.dark .border {
            border-color: #374151 !important;
        }
        html.dark input, html.dark select, html.dark textarea {
            background-color: #374151 !important;
            color: #f3f4f6 !important;
            border-color: #4b5563 !important;
        }
        html.dark .shadow-sm, html.dark .shadow, html.dark .shadow-md, html.dark .shadow-lg {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.5), 0 2px 4px -1px rgba(0, 0, 0, 0.3) !important;
        }
        
        /* Colored Backgrounds Overrides */
        html.dark .bg-indigo-50, html.dark .bg-indigo-50\/50, html.dark .bg-indigo-100 { background-color: rgba(79, 70, 229, 0.15) !important; }
        html.dark .text-indigo-600, html.dark .text-indigo-700 { color: #818cf8 !important; }
        
        html.dark .bg-blue-50, html.dark .bg-blue-50\/50, html.dark .bg-blue-100 { background-color: rgba(59, 130, 246, 0.15) !important; }
        html.dark .text-blue-600, html.dark .text-blue-700 { color: #60a5fa !important; }
        html.dark .border-blue-100 { border-color: rgba(59, 130, 246, 0.3) !important; }

        html.dark .bg-red-50, html.dark .bg-red-50\/50, html.dark .bg-red-100 { background-color: rgba(239, 68, 68, 0.15) !important; }
        html.dark .text-red-500, html.dark .text-red-600 { color: #f87171 !important; }

        html.dark .bg-green-50, html.dark .bg-green-50\/50, html.dark .bg-green-100 { background-color: rgba(16, 185, 129, 0.15) !important; }
        html.dark .text-green-500, html.dark .text-green-600 { color: #34d399 !important; }

        html.dark .bg-yellow-50, html.dark .bg-yellow-100 { background-color: rgba(245, 158, 11, 0.15) !important; }
        html.dark .text-yellow-600 { color: #fbbf24 !important; }

        html.dark .bg-orange-50, html.dark .bg-orange-100 { background-color: rgba(249, 115, 22, 0.15) !important; border-color: rgba(249, 115, 22, 0.3) !important; }
        html.dark .text-orange-500, html.dark .text-orange-600 { color: #fb923c !important; }

        html.dark .bg-purple-50, html.dark .bg-purple-100 { background-color: rgba(168, 85, 247, 0.15) !important; }
        html.dark .text-purple-600 { color: #c084fc !important; }
        
        html.dark .bg-gray-100 { background-color: #2d3748 !important; }
        html.dark .bg-gray-200 { background-color: #4a5568 !important; }
        html.dark .bg-gray-50\/50 { background-color: #1a1e23 !important; }
        html.dark .text-white { color: #ffffff !important; }
        
        /* Sidebar adjustments for dark mode */
        html.dark .bg-\[\#1a1c2e\] {
            background-color: #0d0e17 !important;
            border-right: 1px solid #1f2937 !important;
        }
        
        /* Table overrides */
        html.dark table thead tr {
            background-color: #1f2937 !important;
        }
        html.dark table tbody tr:hover {
            background-color: #374151 !important;
        }
    </style>

    @php
        $userAppearance = 'system';
        if (auth()->check() && isset(auth()->user()->settings['appearance'])) {
            $userAppearance = auth()->user()->settings['appearance'];
        }
    @endphp

    <script>
        const theme = "{{ $userAppearance }}";
        if (theme === 'dark' || (theme === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>         
<body class="bg-gray-50">
    <div class="flex h-screen overflow-hidden">
        <div class="w-64 bg-[#1a1c2e] text-gray-400 flex flex-col shadow-xl h-screen">
            <div class="p-6 text-2xl font-bold text-white border-b border-gray-800 flex items-center shrink-0">
                <i class="fa fa-cubes text-blue-500 mr-3"></i> Stok<span class="text-blue-500">Kita</span>
            </div>
            
            <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto custom-scrollbar">
                
                <a href="{{ route('dashboard', ['page' => 'main']) }}" 
                    class="flex items-center p-3 rounded-xl transition-all {{ $page == 'main' ? 'bg-blue-600 text-white shadow-lg' : 'hover:bg-gray-800 hover:text-white' }}">
                    <i class="fa fa-home w-5 text-center"></i> <span class="ml-3 font-medium text-sm">Dashboard</span>
                </a>

                <p class="px-3 mt-6 mb-2 text-[10px] font-bold uppercase tracking-widest text-gray-500 border-l-2 border-gray-700 ml-1">Master Data</p>
                <div class="space-y-1 text-sm">
                    <a href="/dashboard?page=cabang" class="flex items-center p-2 rounded-lg hover:bg-gray-800 {{ $page == 'cabang' ? 'text-blue-400' : '' }}"><i class="fa fa-building w-5"></i><span class="ml-3">Cabang</span></a>
                    <a href="/dashboard?page=products" class="flex items-center p-2 rounded-lg hover:bg-gray-800 {{ $page == 'products' ? 'text-blue-400' : '' }}"><i class="fa fa-box w-5"></i><span class="ml-3">Produk</span></a>
                    <a href="/dashboard?page=kategori" class="flex items-center p-2 rounded-lg hover:bg-gray-800 {{ $page == 'kategori' ? 'text-blue-400' : '' }}"><i class="fa fa-tags w-5"></i><span class="ml-3">Kategori</span></a>
                    <a href="/dashboard?page=supplier" class="flex items-center p-2 rounded-lg hover:bg-gray-800 {{ $page == 'supplier' ? 'text-blue-400' : '' }}"><i class="fa fa-truck-loading w-5"></i><span class="ml-3">Supplier</span></a>
                    <a href="/dashboard?page=gudang" class="flex items-center p-2 rounded-lg hover:bg-gray-800 {{ $page == 'gudang' ? 'text-blue-400' : '' }}"><i class="fa fa-warehouse w-5"></i><span class="ml-3">Gudang</span></a>
                    <a href="/dashboard?page=rak" class="flex items-center p-2 rounded-lg hover:bg-gray-800 {{ $page == 'rak' ? 'text-blue-400' : '' }}"><i class="fa fa-layer-group w-5"></i><span class="ml-3">Rak</span></a>
                    <a href="/dashboard?page=jasa" class="flex items-center p-2 rounded-lg hover:bg-gray-800 {{ $page == 'jasa' ? 'text-blue-400' : '' }}"><i class="fa fa-concierge-bell w-5"></i><span class="ml-3">Jasa</span></a>
                    <a href="/dashboard?page=Teknisi" class="flex items-center p-2 rounded-lg hover:bg-gray-800 {{ $page == 'Teknisi' ? 'text-blue-400' : '' }}"><i class="fa fa-tools w-5"></i><span class="ml-3">Teknisi</span></a>
                </div>

                <p class="px-3 mt-6 mb-2 text-[10px] font-bold uppercase tracking-widest text-gray-500 border-l-2 border-gray-700 ml-1">Stok</p>
                <div class="space-y-1 text-sm">
                    <a href="/dashboard?page=daftar_stok" class="flex items-center p-2 rounded-lg hover:bg-gray-800"><i class="fa fa-list-ul w-5"></i><span class="ml-3">Daftar Stok</span></a>
                    <a href="/dashboard?page=penyesuaian" class="flex items-center p-2 rounded-lg hover:bg-gray-800"><i class="fa fa-sliders-h w-5"></i><span class="ml-3">Penyesuaian Stok</span></a>
                    <a href="/dashboard?page=transfer" class="flex items-center p-2 rounded-lg hover:bg-gray-800"><i class="fa fa-exchange-alt w-5 text-green-500"></i><span class="ml-3">Transfer Gudang</span></a>
                </div>

                <p class="px-3 mt-6 mb-2 text-[10px] font-bold uppercase tracking-widest text-gray-500 border-l-2 border-gray-700 ml-1">Pembelian</p>
                <div class="space-y-1 text-sm">
                    <a href="/dashboard?page=po" class="flex items-center p-2 rounded-lg hover:bg-gray-800"><i class="fa fa-file-invoice w-5"></i><span class="ml-3 text-xs">Purchase Order</span></a>
                    <a href="/dashboard?page=penerimaan" class="flex items-center p-2 rounded-lg hover:bg-gray-800"><i class="fa fa-dolly w-5"></i><span class="ml-3 text-xs">Penerimaan Barang</span></a>
                    <a href="/dashboard?page=hutang" class="flex items-center p-2 rounded-lg hover:bg-gray-800 text-red-400"><i class="fa fa-wallet w-5"></i><span class="ml-3 text-xs">Hutang Supplier</span></a>
                </div>

                <p class="px-3 mt-6 mb-2 text-[10px] font-bold uppercase tracking-widest text-gray-500 border-l-2 border-gray-700 ml-1">Kasir</p>
                <div class="space-y-1 text-sm">
                    <a href="/dashboard?page=pos" class="flex items-center p-2 rounded-lg bg-green-600/10 text-green-400 hover:bg-green-600 hover:text-white"><i class="fa fa-cash-register w-5"></i><span class="ml-3">Kasir / POS</span></a>
                    <a href="/dashboard?page=riwayat" class="flex items-center p-2 rounded-lg hover:bg-gray-800"><i class="fa fa-history w-5"></i><span class="ml-3">Riwayat Transaksi</span></a>
                    <a href="/dashboard?page=bagi_hasil" class="flex items-center p-2 rounded-lg hover:bg-gray-800"><i class="fa fa-handshake w-5"></i><span class="ml-3 text-xs">Slip Bagi Hasil</span></a>
                </div>

                <p class="px-3 mt-6 mb-2 text-[10px] font-bold uppercase tracking-widest text-gray-500 border-l-2 border-gray-700 ml-1">Laporan</p>
                <div class="space-y-1 text-sm">
                    <a href="/dashboard?page=lap_stok" class="flex items-center p-2 rounded-lg hover:bg-gray-800"><i class="fa fa-chart-bar w-5"></i><span class="ml-3">Laporan Stok</span></a>
                    <a href="/dashboard?page=lap_beli" class="flex items-center p-2 rounded-lg hover:bg-gray-800"><i class="fa fa-chart-line w-5"></i><span class="ml-3">Laporan Pembelian</span></a>
                </div>

                <p class="px-3 mt-6 mb-2 text-[10px] font-bold uppercase tracking-widest text-gray-500 border-l-2 border-gray-700 ml-1">Pengaturan</p>
                <div class="space-y-1 text-sm">
                    <a href="/dashboard?page=pengguna" class="flex items-center p-2 rounded-lg hover:bg-gray-800"><i class="fa fa-user-cog w-5"></i><span class="ml-3">Pengguna</span></a>
                    <a href="/dashboard?page=roles" class="flex items-center p-2 rounded-lg hover:bg-gray-800"><i class="fa fa-user-shield w-5"></i><span class="ml-3 text-xs">Role & Hak Akses</span></a>
                    <a href="/dashboard?page=settings" class="flex items-center p-2 rounded-lg hover:bg-gray-800"><i class="fa fa-cog w-5"></i><span class="ml-3">Settings</span></a>
                </div>

                <div class="pt-6 border-t border-gray-800">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center p-3 rounded-lg hover:bg-red-900/20 text-red-400 transition-all border-none outline-none">
                            <i class="fa fa-sign-out-alt w-5"></i> <span class="ml-3 font-bold uppercase text-xs tracking-widest">Keluar</span>
                        </button>
                    </form>
                </div>
            </nav>
        </div>

        <div class="flex-1 flex flex-col overflow-y-auto bg-gray-50">
            <header class="bg-white p-4 flex justify-between items-center border-b sticky top-0 z-10 shadow-sm">
                <div>
                    <h2 class="text-xl font-bold text-gray-800 capitalize">
                        {{ str_replace('_', ' ', $page) }}
                    </h2>
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Aplikasi StokKita v1.2</p>
                </div>
                <div class="flex items-center space-x-4 border-l pl-4">
                    <div class="text-right hidden md:block leading-tight">
                        <p class="text-sm font-black text-gray-800">{{ auth()->check() ? auth()->user()->name : 'Admin Utama' }}</p>
                        <span class="text-[9px] text-green-500 font-bold uppercase tracking-widest">{{ auth()->check() && auth()->user()->role ? auth()->user()->role->name : 'Sesi Aktif' }}</span>
                    </div>
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->check() ? auth()->user()->name : 'Admin') }}&background=1a1c2e&color=fff" class="w-10 h-10 rounded-xl shadow-md border-2 border-white">
                </div>
            </header>

            <main class="p-6">
                
                {{-- TAMPILAN 1: DASHBOARD RINGKASAN --}}
@if($page == 'main')
    {{-- BARIS STATISTIK UTAMA --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center">
            <div class="p-3 bg-blue-100 text-blue-600 rounded-lg mr-3"><i class="fa fa-box"></i></div>
            <div><p class="text-[10px] text-gray-400 font-bold uppercase leading-none">Produk</p><h3 class="text-xl font-bold text-gray-800">{{ $totalBarang }}</h3></div>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center">
            <div class="p-3 bg-green-100 text-green-600 rounded-lg mr-3"><i class="fa fa-boxes"></i></div>
            <div><p class="text-[10px] text-gray-400 font-bold uppercase leading-none">Total Stok</p><h3 class="text-xl font-bold text-gray-800">{{ $totalStok }}</h3></div>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center">
            <div class="p-3 bg-purple-100 text-purple-600 rounded-lg mr-3"><i class="fa fa-truck"></i></div>
            <div><p class="text-[10px] text-gray-400 font-bold uppercase leading-none">Supplier</p><h3 class="text-xl font-bold text-gray-800">{{ $totalSupplier }}</h3></div>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center">
            <div class="p-3 bg-indigo-100 text-indigo-600 rounded-lg mr-3"><i class="fa fa-warehouse"></i></div>
            <div><p class="text-[10px] text-gray-400 font-bold uppercase leading-none">Gudang</p><h3 class="text-xl font-bold text-gray-800">{{ $totalGudang }}</h3></div>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center">
            <div class="p-3 bg-yellow-100 text-yellow-600 rounded-lg mr-3"><i class="fa fa-file-invoice"></i></div>
            <div><p class="text-[10px] text-gray-400 font-bold uppercase leading-none">PO Pending</p><h3 class="text-xl font-bold text-gray-800">{{ $poPending }}</h3></div>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center">
            <div class="p-3 bg-red-100 text-red-600 rounded-lg mr-3"><i class="fa fa-wallet"></i></div>
            <div><p class="text-[10px] text-gray-400 font-bold uppercase leading-none">Hutang</p><h3 class="text-xl font-bold text-red-600">Rp {{ number_format($totalHutang, 0, ',', '.') }}</h3></div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        {{-- Peringatan Stok Minim --}}
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-bold text-gray-800 flex items-center"><i class="fa fa-exclamation-triangle text-orange-500 mr-2"></i> Peringatan Stok Minim</h3>
                <button class="text-blue-500 text-xs font-bold hover:underline">Lihat Semua</button>
            </div>
            <div class="space-y-4">
                @forelse($products->where('stock', '<=', 5) as $p)
                    <div class="flex items-center justify-between p-4 bg-orange-50 rounded-xl border border-orange-100">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center shadow-sm mr-4 font-bold text-orange-600 text-xs italic">box</div>
                            <div>
                                <p class="text-sm font-bold text-gray-800 uppercase">{{ $p->name }}</p>
                                <p class="text-[10px] text-gray-400 font-mono italic">SKU: {{ $p->sku }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-bold text-red-600">Sisa Stok: {{ $p->stock }} unit</p>
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center border-2 border-dashed border-gray-100 rounded-2xl">
                        <p class="text-gray-400 text-sm italic font-medium uppercase tracking-widest">Semua stok barang aman</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- STOK PER GUDANG (SUDAH DINAMIS) --}}
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-800 mb-6">Stok per Gudang</h3>
            <div class="space-y-4">
                @forelse($warehouses as $w)
                    <div class="p-4 bg-blue-50/50 rounded-2xl border border-blue-100 flex justify-between items-center relative overflow-hidden">
                        <div class="relative z-10">
                            <p class="text-sm font-bold text-gray-800 leading-none">{{ $w->name }}</p>
                            <p class="text-[10px] text-gray-500 mt-1 uppercase">Total Kuantitas</p>
                        </div>
                        <div class="text-right relative z-10">
                            <span class="text-[10px] font-bold bg-white text-blue-600 px-2 py-1 rounded-lg border border-blue-100 shadow-sm">
                                {{ $w->total_item }} item
                            </span>
                            <p class="text-3xl font-black text-blue-700 mt-1">{{ $w->total_qty }}</p>
                        </div>
                        <i class="fa fa-warehouse absolute -right-4 -bottom-4 text-blue-100/30 text-6xl transform rotate-12"></i>
                    </div>
                @empty
                    <p class="text-center text-gray-400 text-xs italic py-4">Belum ada data gudang</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- CHART AREA --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

    {{-- Purchase Order Terbaru --}}
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold text-gray-800">Purchase Order Terbaru</h3>
            <a href="/dashboard?page=po" class="text-xs text-gray-400 hover:text-blue-500 font-bold">Lihat Semua</a>
        </div>
        @forelse($purchaseOrders->take(4) as $po)
            @php
        $statusColor = match ($po->status) {
            'draft' => 'bg-gray-100 text-gray-600',
            'disetujui' => 'bg-blue-50 text-blue-600',
            'sebagian' => 'bg-yellow-50 text-yellow-600',
            'selesai' => 'bg-green-50 text-green-600',
            'dibatalkan' => 'bg-red-50 text-red-500',
            default => 'bg-gray-100 text-gray-600',
        };
            @endphp
            <div class="flex items-center justify-between p-3 rounded-xl border border-gray-50 hover:bg-gray-50 mb-2 transition-all">
                <div>
                    <p class="font-bold text-sm text-gray-800 font-mono">{{ $po->po_number }}</p>
                    <p class="text-[10px] text-gray-400 mt-0.5">
                        {{ $po->supplier->name ?? '-' }} • {{ \Carbon\Carbon::parse($po->order_date)->format('d M Y') }}
                    </p>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold text-gray-700">Rp {{ number_format($po->items->sum(fn($i) => $i->qty * $i->price), 0, ',', '.') }}  </p>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-lg uppercase {{ $statusColor }}">
                        {{ ucfirst($po->status) }}
                    </span>
                </div>
            </div>
        @empty
            <div class="py-10 text-center border-2 border-dashed border-gray-100 rounded-2xl opacity-40">
                <i class="fa fa-file-invoice text-4xl mb-2 text-gray-300"></i>
                <p class="text-xs text-gray-400 font-bold uppercase">Belum ada PO dibuat</p>
            </div>
        @endforelse
    </div>

    {{-- Hutang Jatuh Tempo --}}
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
    <div class="flex justify-between items-center mb-4">
        <h3 class="font-bold text-gray-800">Hutang Jatuh Tempo</h3>
        <a href="/dashboard?page=hutang" class="text-xs text-gray-400 hover:text-blue-500 font-bold">Lihat Semua</a>
    </div>
    @php
    $hutangAktif = $purchaseOrders->filter(fn($po) => ($po->total - $po->paid_amount) > 0);
    $today = now()->startOfDay();
    @endphp
    @forelse($hutangAktif->take(3) as $po)
        @php
        $sisa = $po->total - $po->paid_amount;
        $isJatuhTempo = $po->due_date && \Carbon\Carbon::parse($po->due_date)->lt($today);
        $isSegera = $po->due_date && \Carbon\Carbon::parse($po->due_date)->gte($today) && \Carbon\Carbon::parse($po->due_date)->lte(now()->addDays(7));
        @endphp
        <div class="flex items-center justify-between p-3 rounded-xl border mb-2 transition-all
            {{ $isJatuhTempo ? 'border-red-100 bg-red-50/40' : ($isSegera ? 'border-orange-100 bg-orange-50/30' : 'border-gray-50 hover:bg-gray-50') }}">
            <div>
                <p class="font-bold text-sm text-gray-800 font-mono">{{ $po->po_number }}</p>
                <p class="text-[10px] text-gray-400 mt-0.5">{{ $po->supplier->name ?? '-' }}</p>
                @if($po->due_date)
                    <p class="text-[10px] mt-0.5 font-bold {{ $isJatuhTempo ? 'text-red-500' : ($isSegera ? 'text-orange-500' : 'text-gray-400') }}">
                        Jatuh tempo: {{ \Carbon\Carbon::parse($po->due_date)->format('d M Y') }}
                    </p>
                @else
                    <p class="text-[10px] text-gray-300 mt-0.5 italic">Belum ada jatuh tempo</p>
                @endif
            </div>
            <div class="text-right">
                <p class="text-sm font-bold text-red-600">Rp {{ number_format($sisa, 0, ',', '.') }}</p>
                @if($isJatuhTempo)
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-lg bg-red-100 text-red-500 uppercase">Jatuh Tempo</span>
                @elseif($isSegera)
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-lg bg-orange-100 text-orange-500 uppercase">Segera</span>
                @else
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-lg bg-gray-100 text-gray-500 uppercase">Aktif</span>
                @endif
            </div>
        </div>
    @empty
        <div class="py-10 text-center border-2 border-dashed border-gray-100 rounded-2xl opacity-40">
            <i class="fa fa-wallet text-4xl mb-2 text-gray-300"></i>
            <p class="text-xs text-gray-400 font-bold uppercase">Tidak ada hutang aktif</p>
        </div>
    @endforelse
    @if($hutangAktif->count() > 0)
        <div class="mt-3 pt-3 border-t border-gray-50 flex justify-between text-xs text-gray-500">
            <span>Total hutang aktif:</span>
            <span class="font-bold text-red-600">Rp {{ number_format($hutangAktif->sum(fn($po) => $po->total - $po->paid_amount), 0, ',', '.') }}</span>
        </div>
    @endif
</div>

</div>

{{-- BARIS: CHART --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <h4 class="text-xs font-bold text-gray-700 uppercase tracking-widest mb-6 text-center">Trend Pembelian</h4>
        <div class="h-[300px]">
            <canvas id="trendChart"></canvas>
        </div>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <h4 class="text-xs font-bold text-gray-700 uppercase tracking-widest mb-6 text-center">Stok per Kategori</h4>
        <div class="h-[300px]">
            <canvas id="categoryChart"></canvas>
        </div>
    </div>
</div>
@endif

{{-- TAMPILAN 2: MANAJEMEN PRODUK --}}
@if($page == 'products')

<div class="flex justify-between items-center mb-6">
    <div>
        <h3 class="font-bold text-gray-800 flex items-center">
            <i class="fa fa-box text-blue-500 mr-2"></i> Manajemen Produk
        </h3>
        <p class="text-xs text-gray-500">Kelola data produk inventori</p>
    </div>

    <button onclick="document.getElementById('modalProduct').classList.remove('hidden')"
        class="bg-indigo-600 text-white px-5 py-2 rounded-xl font-bold text-sm">
        + Tambah Produk
    </button>
</div>

<div class="bg-white rounded-3xl shadow-sm overflow-hidden border border-gray-100">
    <table class="w-full text-left">
        <thead>
            <tr class="text-xs text-gray-400 uppercase border-b">
                <th class="p-5">Produk</th>
                <th class="p-5">Kategori</th>
                <th class="p-5">Lokasi</th>
                <th class="p-5">Harga Beli</th>
                <th class="p-5">Harga Jual</th>
                <th class="p-5 text-center">Stok</th>
                <th class="p-5 text-center">Aksi</th>
            </tr>
        </thead>

        <tbody>
        @forelse($products as $p)
        <tr class="border-b hover:bg-gray-50">
            <td class="p-5">
                <b>{{ $p->name }}</b><br>
                <small class="text-gray-400">{{ $p->sku }}</small>
            </td>
            <td class="p-5">{{ $p->category }}</td>
            <td class="p-5">{{ $p->location }}</td>
            <td class="p-5">{{ number_format($p->purchase_price, 0, ',', '.') }}</td>
            <td class="p-5">{{ number_format($p->selling_price, 0, ',', '.') }}</td>
            <td class="p-5 text-center font-bold">{{ $p->stock }}</td>

            <td class="p-5 text-center">
                <button onclick='editProduct(@json($p))'
                    class="text-indigo-600 mr-3">
                    <i class="fa fa-edit"></i>
                </button>

                <form action="{{ route('products.destroy', $p->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-500">
                        <i class="fa fa-trash"></i>
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="p-16 text-center text-gray-400">
                Belum ada produk
            </td>
        </tr>
        @endforelse
        </tbody>
    </table>
</div>

{{-- ============================= --}}
{{-- MODAL TAMBAH PRODUK --}}
{{-- ============================= --}}
<div id="modalProduct" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center">
    <div class="bg-white w-full max-w-xl p-8 rounded-2xl">

        <h3 class="font-bold text-lg mb-5">Tambah Produk</h3>

        <form action="{{ route('products.store') }}" method="POST">
            @csrf

            <input type="text" name="name" placeholder="Nama Produk" class="w-full mb-3 p-3 border rounded-xl" required>
            <input type="text" name="sku" placeholder="SKU" class="w-full mb-3 p-3 border rounded-xl" required>
            <input type="text" name="category" placeholder="Kategori" class="w-full mb-3 p-3 border rounded-xl">
            <input type="text" name="location" placeholder="Lokasi" class="w-full mb-3 p-3 border rounded-xl">
            <input type="number" name="purchase_price" placeholder="Harga Beli" class="w-full mb-3 p-3 border rounded-xl">
            <input type="number" name="selling_price" placeholder="Harga Jual" class="w-full mb-3 p-3 border rounded-xl">
            <input type="number" name="stock" placeholder="Stok" class="w-full mb-4 p-3 border rounded-xl" required>

            <div class="flex gap-3">
                <button type="button"
                    onclick="document.getElementById('modalProduct').classList.add('hidden')"
                    class="w-1/2 p-3 bg-gray-200 rounded-xl">
                    Batal
                </button>

                <button class="w-1/2 p-3 bg-indigo-600 text-white rounded-xl">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ============================= --}}
{{-- MODAL EDIT PRODUK --}}
{{-- ============================= --}}
<div id="modalEditProduct" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center">
    <div class="bg-white w-full max-w-xl p-8 rounded-2xl">

        <h3 class="font-bold text-lg mb-5">Edit Produk</h3>

        <form id="formEditProduct" method="POST">
            @csrf
            @method('PUT')

            <input type="text" name="name" id="edit_prod_name" class="w-full mb-3 p-3 border rounded-xl" required>
            <input type="text" name="sku" id="edit_prod_sku" class="w-full mb-3 p-3 border rounded-xl" required>
            <select name="category" id="edit_prod_category" class="w-full mb-3 p-3 border rounded-xl">
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->name }}">{{ $cat->name }}</option>
            @endforeach
            </select>
            <input type="text" name="location" id="edit_prod_location" class="w-full mb-3 p-3 border rounded-xl">
            <input type="number" name="purchase_price" id="edit_prod_purchase" class="w-full mb-3 p-3 border rounded-xl">
            <input type="number" name="selling_price" id="edit_prod_selling" class="w-full mb-3 p-3 border rounded-xl">
            <input type="number" name="stock" id="edit_prod_stock" class="w-full mb-4 p-3 border rounded-xl" required>

            <div class="flex gap-3">
                <button type="button"
                    onclick="document.getElementById('modalEditProduct').classList.add('hidden')"
                    class="w-1/2 p-3 bg-gray-200 rounded-xl">
                    Batal
                </button>

                <button class="w-1/2 p-3 bg-indigo-600 text-white rounded-xl">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>

@endif


{{-- TAMPILAN 3: MANAJEMEN CABANG --}}
@if($page == 'cabang')
    <div class="flex justify-between items-center mb-6">
        <h3 class="font-bold text-gray-800 uppercase text-xs tracking-widest flex items-center"><i class="fa fa-building mr-2 text-indigo-500"></i> Manajemen Cabang</h3> 
        
        <button onclick="document.getElementById('modalBranch').classList.remove('hidden')" class="bg-indigo-600 text-white px-4 py-2 rounded-xl font-bold text-sm flex items-center shadow-lg shadow-indigo-200">
            <i class="fa fa-plus mr-2"></i> Tambah Cabang
        </button>
    </div>

    <div class="bg-white p-4 rounded-2xl border border-gray-100 mb-8 flex items-center">
        <i class="fa fa-search text-gray-300 mr-3"></i>
        <input type="text" placeholder="Cari cabang..." class="w-full outline-none text-sm text-gray-600">
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($branches as $b)
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm relative overflow-hidden">
                @if($b->is_pusat)
                    <span class="absolute top-4 right-4 bg-blue-50 text-blue-600 text-[10px] font-bold px-3 py-1 rounded-lg uppercase tracking-widest">Pusat</span>
                @endif
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-indigo-50 text-indigo-500 rounded-xl flex items-center justify-center mr-4">
                        <i class="fa fa-store text-xl"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-800 leading-none">{{ $b->name }}</h4>
                        <p class="text-xs text-gray-400 mt-1 uppercase tracking-tighter">{{ $b->code }}</p>
                    </div>
                </div>
                
                <div class="space-y-3 text-sm border-t pt-4 border-gray-50">
                    <div class="flex justify-between"><span class="text-gray-400">Kota</span><span class="font-bold text-gray-700">{{ $b->city }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-400">Manager</span><span class="font-bold text-gray-700">{{ $b->manager ?? '-' }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-400">Total User</span><span class="font-bold text-gray-700">0</span></div>
                    <div class="flex justify-between"><span class="text-gray-400">Total Gudang</span><span class="font-bold text-gray-700">0</span></div>
                </div>

                <div class="mt-6 flex justify-between items-center border-t pt-4 border-gray-50">
                    <span class="bg-green-50 text-green-500 px-3 py-1 rounded-lg text-[10px] font-bold uppercase">{{ $b->status }}</span>
                    <div class="space-x-2 flex items-center">
                        <button onclick="editBranch({{ json_encode($b) }})" class="text-gray-400 hover:text-indigo-600 transition-colors">
                            <i class="fa fa-edit"></i>
                        </button>
                        
                        <form action="{{ route('branch.destroy', $b->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus cabang ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-gray-400 hover:text-red-500 transition-colors">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center opacity-30 italic">Belum ada cabang terdaftar.</div>
        @endforelse
    </div>

    <div id="modalEditBranch" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center">
        <div class="bg-white w-[400px] p-8 rounded-3xl shadow-2xl">
            <h3 class="font-bold text-lg mb-4">Edit Data Cabang</h3>
            <form id="formEditBranch" action="" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Nama Cabang</label>
                    <input type="text" name="name" id="edit_name" class="w-full bg-gray-50 p-3 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500" required>
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Kode Cabang</label>
                    <input type="text" name="code" id="edit_code" class="w-full bg-gray-50 p-3 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500" required>
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Kota</label>
                    <input type="text" name="city" id="edit_city" class="w-full bg-gray-50 p-3 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500" required>
                </div>
                <div class="flex space-x-2 pt-4">
                    <button type="button" onclick="document.getElementById('modalEditBranch').classList.add('hidden')" class="flex-1 p-3 rounded-xl font-bold bg-gray-100 text-gray-400">Batal</button>
                    <button type="submit" class="flex-1 p-3 rounded-xl font-bold bg-indigo-600 text-white shadow-lg shadow-indigo-100">Update</button>
                </div>
            </form>
        </div>
    </div>
    </div>

    <div id="modalBranch" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center">
        <div class="bg-white w-[400px] p-8 rounded-3xl shadow-2xl">
            <h3 class="font-bold text-lg mb-4">Input Cabang Baru</h3>
            <form action="{{ route('branch.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="text" name="name" placeholder="Nama Cabang" class="w-full bg-gray-50 p-3 rounded-xl outline-none" required>
                <input type="text" name="code" placeholder="Kode Cabang (CBG-01)" class="w-full bg-gray-50 p-3 rounded-xl outline-none" required>
                <input type="text" name="city" placeholder="Kota" class="w-full bg-gray-50 p-3 rounded-xl outline-none" required>
                <div class="flex space-x-2 pt-4">
                    <button type="button" onclick="document.getElementById('modalBranch').classList.add('hidden')" class="flex-1 p-3 rounded-xl font-bold bg-gray-100 text-gray-400">Batal</button>
                    <button type="submit" class="flex-1 p-3 rounded-xl font-bold bg-indigo-600 text-white shadow-lg shadow-indigo-100">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endif

{{-- TAMPILAN 4: MANAJEMEN KATEGORI --}}
@if($page == 'kategori')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h3 class="font-bold text-gray-800 flex items-center"><i class="fa fa-tags text-yellow-500 mr-2"></i> Manajemen Kategori</h3>
            <p class="text-xs text-gray-500">Kelola kategori produk</p>
        </div>
        <button onclick="document.getElementById('modalCategory').classList.remove('hidden')" class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl font-bold text-sm flex items-center shadow-lg">
            <i class="fa fa-plus mr-2"></i> Tambah Kategori
        </button>
    </div>

    <div class="bg-white p-2 rounded-2xl border border-gray-100 mb-8 flex items-center px-4 shadow-sm">
        <i class="fa fa-search text-gray-300 mr-3"></i>
        <input type="text" placeholder="Cari kategori..." class="w-full outline-none text-sm text-gray-600 py-2">
    </div>

    <div class="bg-white rounded-3xl shadow-sm overflow-hidden border border-gray-100">
        <table class="w-full text-left">
            <thead>
                <tr class="text-[11px] text-gray-400 uppercase tracking-widest border-b border-gray-50">
                    <th class="p-6 font-medium">Nama Kategori</th>
                    <th class="p-6 font-medium text-center">Induk</th>
                    <th class="p-6 font-medium text-center">Jumlah Produk</th>
                    <th class="p-6 font-medium text-center">Status</th>
                    <th class="p-6 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($categories as $c)
                    <tr class="hover:bg-gray-50/50 transition-all group">
                        <td class="p-6">
                            <p class="font-bold text-gray-800 text-sm mb-1 uppercase">{{ $c->name }}</p>
                            <p class="text-[10px] text-gray-400 italic">{{ $c->description ?? '-' }}</p>
                        </td>
                        <td class="p-6 text-center text-sm text-gray-500">
                            {{ $c->parent->name ?? '-' }}
                        </td>
                        <td class="p-6 text-center">
                            <span class="bg-gray-50 text-gray-700 px-3 py-1 rounded-lg text-xs font-bold border border-gray-100">
                                {{ $c->products_count }}
                            </span>
                        </td>
                        <td class="p-6 text-center">
                            <span class="bg-green-50 text-green-500 px-3 py-1 rounded-lg text-[10px] font-bold uppercase">{{ $c->status }}</span>
                        </td>
                        <td class="p-6 text-right">
                            <div class="flex justify-end space-x-2">
                                <button onclick="editCategory({{ json_encode($c) }})" class="p-2 text-gray-400 hover:text-indigo-600 transition-colors"><i class="fa fa-edit text-xs"></i></button>
                                <form action="{{ route('category.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-red-500 transition-colors"><i class="fa fa-trash text-xs"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-20 text-center text-gray-300 italic">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div id="modalEditCategory" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center backdrop-blur-sm">
    <div class="bg-white w-full max-w-md p-8 rounded-3xl shadow-2xl">
        <h3 class="font-bold text-xl text-gray-800 mb-6">Edit Kategori</h3>

        <form id="formEditCategory" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <input type="text" name="name" id="edit_cat_name"
                class="w-full bg-gray-50 border p-3 rounded-2xl"
                required>

            <input type="text" name="description" id="edit_cat_description"
                class="w-full bg-gray-50 border p-3 rounded-2xl">

            <select name="parent_id" id="edit_cat_parent"
                class="w-full bg-gray-50 border p-3 rounded-2xl">
                <option value="">Tidak ada Induk</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>

            <div class="flex space-x-3 pt-6">
                <button type="button"
                    onclick="document.getElementById('modalEditCategory').classList.add('hidden')"
                    class="flex-1 p-3.5 rounded-2xl font-bold bg-gray-50 text-gray-500">
                    Batal
                </button>

                <button type="submit"
                    class="flex-1 p-3.5 rounded-2xl font-bold bg-indigo-600 text-white">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>


    <div id="modalCategory" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center backdrop-blur-sm">
        <div class="bg-white w-full max-w-md p-8 rounded-3xl shadow-2xl">
            <h3 class="font-bold text-xl text-gray-800 mb-6">Tambah Kategori</h3>
            <form action="{{ route('category.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="text" name="name" placeholder="Nama Kategori (Contoh: Elektronik)" class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500" required>
                <input type="text" name="description" placeholder="Keterangan singkat" class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none">
                <select name="parent_id" class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none">
                    <option value="">Tidak ada Induk (Kategori Utama)</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
                <div class="flex space-x-3 pt-6">
                    <button type="button" onclick="document.getElementById('modalCategory').classList.add('hidden')" class="flex-1 p-3.5 rounded-2xl font-bold bg-gray-50 text-gray-500">Batal</button>
                    <button type="submit" class="flex-1 p-3.5 rounded-2xl font-bold bg-indigo-600 text-white shadow-lg shadow-indigo-200">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endif

{{-- TAMPILAN 5: MANAJEMEN SUPPLIER --}}
@if($page == 'supplier')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Supplier</h2>
            <p class="text-xs text-gray-500 font-medium">Kelola data vendor dan narahubung (PIC)</p>
        </div>
        <button onclick="document.getElementById('modalSupplier').classList.remove('hidden')" class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl font-bold text-sm flex items-center shadow-lg hover:bg-indigo-700 transition-all">
            <i class="fa fa-plus mr-2 text-xs"></i> Tambah Supplier
        </button>
    </div>

    <div class="bg-white p-2 rounded-2xl border border-gray-100 mb-8 flex items-center px-4 shadow-sm">
        <i class="fa fa-search text-gray-300 mr-3"></i>
        <input type="text" placeholder="Cari kode, nama supplier, atau kota..." class="w-full outline-none text-sm text-gray-600 py-2">
    </div>

    <div class="bg-white rounded-3xl shadow-sm overflow-hidden border border-gray-100">
        <table class="w-full text-left">
            <thead>
                <tr class="text-[11px] text-gray-400 uppercase tracking-widest border-b border-gray-50 bg-gray-50/50">
                    <th class="p-6 font-bold">Kode</th>
                    <th class="p-6 font-bold">Nama Supplier</th>
                    <th class="p-6 font-bold text-center">Kontak</th>
                    <th class="p-6 font-bold text-center">Kota</th>
                    <th class="p-6 font-bold text-center">Terms</th>
                    <th class="p-6 font-bold text-center">Status</th>
                    <th class="p-6 font-bold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($suppliers as $s)
                    <tr class="hover:bg-gray-50/50 transition-all group">
                        <td class="p-6 text-xs font-mono text-gray-500">{{ $s->code }}</td>
                        <td class="p-6">
                            <p class="font-bold text-gray-800 text-sm mb-1 uppercase">{{ $s->name }}</p>
                            <p class="text-[10px] text-gray-400 font-medium italic">PIC: {{ $s->pic_name ?? '-' }}</p>
                        </td>
                        <td class="p-6 text-center">
                            <p class="text-[11px] text-gray-600 font-bold mb-1">{{ $s->phone ?? '-' }}</p>
                            <p class="text-[10px] text-gray-400">{{ $s->email ?? '-' }}</p>
                        </td>
                        <td class="p-6 text-center text-sm text-gray-500 font-medium">{{ $s->city ?? '-' }}</td>
                        <td class="p-6 text-center">
                            <span class="bg-indigo-50 text-indigo-600 px-3 py-1 rounded-lg text-[10px] font-bold">
                                {{ $s->terms }} Hari
                            </span>
                        </td>
                        <td class="p-6 text-center">
                            <span class="bg-green-50 text-green-500 px-3 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider">
                                {{ $s->status }}
                            </span>
                        </td>
                        <td class="p-6 text-right">
                            <div class="flex justify-end space-x-2">
                                <button onclick="editSupplier({{ json_encode($s) }})" class="p-2 text-gray-400 hover:text-indigo-600 transition-all hover:scale-110">
                                    <i class="fa fa-edit text-xs"></i>
                                </button>
                                <form action="{{ route('supplier.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Hapus supplier ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-red-500 transition-all hover:scale-110">
                                        <i class="fa fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-24 text-center">
                            <div class="opacity-20 grayscale mb-4">
                                <i class="fa fa-truck-loading text-6xl text-gray-300"></i>
                            </div>
                            <p class="text-gray-400 italic text-sm">Belum ada data supplier di database.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div id="modalSupplier" class="fixed inset-0 bg-black/50 hidden z-[70] flex items-center justify-center backdrop-blur-sm">
        <div class="bg-white w-full max-w-lg p-8 rounded-3xl shadow-2xl overflow-y-auto max-h-[90vh]">
            <h3 class="font-bold text-xl text-gray-800 mb-6 flex items-center">
                <i class="fa fa-plus-circle text-indigo-600 mr-2"></i> Tambah Supplier Baru
            </h3>
            <form action="{{ route('supplier.store') }}" method="POST">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2 space-y-1">
                        <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Nama Perusahaan</label>
                        <input type="text" name="name" placeholder="Contoh: PT. Maju Jaya" class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500" required>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Kode Supplier</label>
                        <input type="text" name="code" placeholder="SUP-001" class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500" required>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Nama PIC (Narahubung)</label>
                        <input type="text" name="pic_name" placeholder="Nama Lengkap" class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Nomor Telepon / WA</label>
                        <input type="text" name="phone" placeholder="0821xxxx" class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Alamat Email</label>
                        <input type="email" name="email" placeholder="vendor@email.com" class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Kota</label>
                        <input type="text" name="city" placeholder="Jakarta" class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Terms (Hari)</label>
                        <input type="number" name="terms" placeholder="Contoh: 30" class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
                <div class="flex space-x-3 pt-8">
                    <button type="button" onclick="document.getElementById('modalSupplier').classList.add('hidden')" class="flex-1 p-3.5 rounded-2xl font-bold bg-gray-50 text-gray-500">Batal</button>
                    <button type="submit" class="flex-1 p-3.5 rounded-2xl font-bold bg-indigo-600 text-white shadow-lg shadow-indigo-200 transition-all hover:bg-indigo-700">Simpan Supplier</button>
                </div>
            </form>
        </div>
    </div>
@endif
<div id="modalEditSupplier" class="fixed inset-0 bg-black/50 hidden z-[70] flex items-center justify-center backdrop-blur-sm">
    <div class="bg-white w-full max-w-lg p-8 rounded-3xl shadow-2xl overflow-y-auto max-h-[90vh]">
        <h3 class="font-bold text-xl text-gray-800 mb-6">
            Edit Supplier
        </h3>

        <form id="formEditSupplier" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="text-[10px] font-bold uppercase text-gray-400">Nama Perusahaan</label>
                    <input type="text" id="edit_sup_name" name="name" class="w-full bg-gray-50 p-3 rounded-2xl" required>
                </div>

                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400">Kode</label>
                    <input type="text" id="edit_sup_code" name="code" class="w-full bg-gray-50 p-3 rounded-2xl" required>
                </div>

                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400">PIC</label>
                    <input type="text" id="edit_sup_pic" name="pic_name" class="w-full bg-gray-50 p-3 rounded-2xl">
                </div>

                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400">Telepon</label>
                    <input type="text" id="edit_sup_phone" name="phone" class="w-full bg-gray-50 p-3 rounded-2xl">
                </div>

                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400">Email</label>
                    <input type="email" id="edit_sup_email" name="email" class="w-full bg-gray-50 p-3 rounded-2xl">
                </div>

                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400">Kota</label>
                    <input type="text" id="edit_sup_city" name="city" class="w-full bg-gray-50 p-3 rounded-2xl">
                </div>

                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400">Terms</label>
                    <input type="number" id="edit_sup_terms" name="terms" class="w-full bg-gray-50 p-3 rounded-2xl">
                </div>
            </div>

            <div class="flex space-x-3 pt-8">
                <button type="button"
                    onclick="document.getElementById('modalEditSupplier').classList.add('hidden')"
                    class="flex-1 p-3 rounded-2xl bg-gray-100">
                    Batal
                </button>

                <button type="submit"
                    class="flex-1 p-3 rounded-2xl bg-indigo-600 text-white">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>

{{-- TAMPILAN 6: MANAJEMEN GUDANG --}}
                @if($page == 'gudang')
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">Gudang Penyimpanan</h2>
                            <p class="text-xs text-gray-500 font-medium">Kelola lokasi gudang penyimpanan</p>
                        </div>

                        <button onclick="document.getElementById('modalWarehouse').classList.remove('hidden')"
                            class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl font-bold text-sm flex items-center shadow-lg hover:bg-indigo-700 transition-all">
                            <i class="fa fa-plus mr-2"></i> Tambah Gudang
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse($warehouses as $w)
                            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm relative">
                                @if($w->is_default)
                                    <span class="absolute top-4 right-4 bg-green-50 text-green-600 text-[10px] font-bold px-3 py-1 rounded-lg uppercase">
                                        Default
                                    </span>
                                @endif

                                <div class="flex items-center mb-5">
                                    <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center mr-4">
                                        <i class="fa fa-warehouse text-xl"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-800">{{ $w->name }}</h4>
                                        <p class="text-xs text-gray-400 font-mono tracking-tighter">{{ $w->code }}</p>
                                    </div>
                                </div>

                                <div class="space-y-2 text-sm border-t border-gray-50 pt-4">
                                    <div class="flex justify-between">
                                        <span class="text-gray-400">Cabang</span>
                                        <span class="font-bold text-gray-700">{{ $w->branch->name ?? '-' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-400">Manager</span>
                                        <span class="font-bold text-gray-700">{{ $w->manager ?? '-' }}</span>
                                    </div>
                                    <div class="flex justify-between pt-2 border-t border-dotted border-gray-100 mt-2">
                                        <span class="text-gray-400 text-[10px] uppercase font-bold">Total Item / Qty</span>
                                        <span class="font-bold text-indigo-600 text-xs">
                                            {{ $w->total_item ?? 0 }} / {{ number_format($w->total_qty ?? 0, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>

                                <div class="mt-5 flex justify-between items-center border-t border-gray-50 pt-4">
                                    <span class="bg-green-50 text-green-600 px-3 py-1 rounded-lg text-[10px] font-bold uppercase">
                                        {{ $w->status ?? 'Aktif' }}
                                    </span>

                                    <div class="flex space-x-2">
                                        <button onclick='editWarehouse(@json($w))' class="text-gray-400 hover:text-indigo-600 transition-colors">
                                            <i class="fa fa-edit"></i>
                                        </button>
                                        <form action="{{ route('warehouse.destroy', $w->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus gudang ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-gray-400 hover:text-red-500 transition-colors">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full text-center py-20 text-gray-400 italic">
                                Belum ada gudang dibuat
                            </div>
                        @endforelse
                    </div>
                @endif

{{-- TAMPILAN 7: MANAJEMEN RAK --}}
@if($page == 'rak')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-800"> Manajemen Rak</h2>
        <p class="text-xs text-gray-500 font-medium">Kelola rak penyimpanan di gudang</p>
    </div>
    <button onclick="document.getElementById('modalRack').classList.remove('hidden')"
        class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl font-bold text-sm flex items-center shadow-lg hover:bg-indigo-700 transition-all">
        <i class="fa fa-plus mr-2 text-xs"></i> Tambah Rak
    </button>
</div>

{{-- Search & Filter --}}
<div class="bg-white p-3 rounded-2xl border border-gray-100 mb-6 flex items-center gap-3 shadow-sm">
    <div class="flex items-center flex-1 bg-gray-50 rounded-xl px-4 py-2 border border-gray-100">
        <i class="fa fa-search text-gray-300 mr-3 text-sm"></i>
        <input type="text" id="searchRak" placeholder="Cari rak..." 
            class="w-full outline-none text-sm text-gray-600 bg-transparent" 
            onkeyup="filterRak()">
    </div>
    <div class="flex items-center bg-gray-50 rounded-xl px-4 py-2 border border-gray-100">
        <select id="filterGudang" onchange="filterRak()" class="outline-none text-sm text-gray-600 bg-transparent pr-2">
            <option value="">Semua Gudang</option>
            @foreach($warehouses as $wh)
                <option value="{{ $wh->name }}">{{ $wh->name }}</option>
            @endforeach
        </select>
    </div>
</div>

{{-- Tabel Rak --}}
<div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100">
    <table class="w-full text-left" id="tableRak">
        <thead>
            <tr class="text-[11px] text-gray-400 uppercase tracking-widest border-b bg-gray-50/50">
                <th class="p-5 font-bold">Kode</th>
                <th class="p-5 font-bold">Nama</th>
                <th class="p-5 font-bold">Gudang</th>
                <th class="p-5 font-bold">Lokasi</th>
                <th class="p-5 font-bold text-center">Kapasitas</th>
                <th class="p-5 font-bold text-center">Stok</th>
                <th class="p-5 font-bold text-center">Status</th>
                <th class="p-5 font-bold text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50" id="rakTableBody">
            @forelse($racks as $r)
                <tr class="hover:bg-gray-50/50 transition-all rack-row" 
                    data-name="{{ strtolower($r->name) }}" 
                    data-code="{{ strtolower($r->code) }}"
                    data-gudang="{{ $r->warehouse->name ?? '' }}">
                    <td class="p-5">
                        <span class="font-mono text-xs font-bold text-indigo-600 bg-indigo-50 px-2 py-1 rounded-lg">
                            {{ $r->code }}
                        </span>
                    </td>
                    <td class="p-5 text-sm font-bold text-gray-800 uppercase">{{ $r->name }}</td>
                    <td class="p-5">
                        <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-lg text-[10px] font-bold">
                            {{ $r->warehouse->name ?? '-' }}
                        </span>
                    </td>
                    <td class="p-5 text-sm text-gray-500">{{ $r->location ?? '-' }}</td>
                    <td class="p-5 text-center text-sm text-gray-600 font-medium">
                        {{ $r->capacity ?? '-' }}
                    </td>
                    <td class="p-5 text-center">
                        <span class="font-bold text-gray-800 text-sm">{{ $r->stock_count ?? 0 }}</span>
                    </td>
                    <td class="p-5 text-center">
                        <span class="bg-green-50 text-green-600 px-3 py-1 rounded-lg text-[10px] font-bold uppercase">
                            {{ $r->status ?? 'Aktif' }}
                        </span>
                    </td>
                    <td class="p-5 text-center">
                        <div class="flex justify-center gap-2">
                            <button onclick="editRack({{ json_encode($r) }})" 
                                class="p-2 text-gray-400 hover:text-indigo-600 transition-all">
                                <i class="fa fa-edit text-xs"></i>
                            </button>
                            <form action="{{ route('rack.destroy', $r->id) }}" method="POST" 
                                class="inline" onsubmit="return confirm('Hapus rak ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 text-gray-400 hover:text-red-500 transition-all">
                                    <i class="fa fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr id="emptyRow">
                    <td colspan="8" class="py-20 text-center">
                        <div class="flex flex-col items-center opacity-40">
                            <i class="fa fa-inbox text-5xl text-gray-300 mb-3"></i>
                            <p class="text-gray-400 text-sm font-medium">Belum ada rak</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Modal Tambah Rak --}}
<div id="modalRack" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center backdrop-blur-sm">
    <div class="bg-white w-full max-w-md p-8 rounded-3xl shadow-2xl">
        <h3 class="font-bold text-xl text-gray-800 mb-6 flex items-center">
            <i class="fa fa-layer-group text-indigo-500 mr-2"></i> Tambah Rak Baru
        </h3>
        <form action="{{ route('rack.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Kode Rak</label>
                <input type="text" name="code" placeholder="Contoh: RAK-A1" 
                    class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1" required>
            </div>
            <div>
                <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Nama Rak</label>
                <input type="text" name="name" placeholder="Contoh: Rak Elektronik A" 
                    class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1" required>
            </div>
            <div>
                <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Gudang</label>
                <select name="warehouse_id" 
                    class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                    <option value="">-- Pilih Gudang --</option>
                    @foreach($warehouses as $wh)
                        <option value="{{ $wh->id }}">{{ $wh->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Lokasi (Opsional)</label>
                <input type="text" name="location" placeholder="Contoh: Lantai 1, Zona A" 
                    class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
            </div>
            <div>
                <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Kapasitas (Opsional)</label>
                <input type="number" name="capacity" placeholder="Contoh: 100" 
                    class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
            </div>
            <div class="flex space-x-3 pt-4">
                <button type="button" 
                    onclick="document.getElementById('modalRack').classList.add('hidden')" 
                    class="flex-1 p-3.5 rounded-2xl font-bold bg-gray-50 text-gray-500 hover:bg-gray-100">
                    Batal
                </button>
                <button type="submit" 
                    class="flex-1 p-3.5 rounded-2xl font-bold bg-indigo-600 text-white shadow-lg shadow-indigo-200 hover:bg-indigo-700">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Rak --}}
<div id="modalEditRack" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center backdrop-blur-sm">
    <div class="bg-white w-full max-w-md p-8 rounded-3xl shadow-2xl">
        <h3 class="font-bold text-xl text-gray-800 mb-6">Edit Rak</h3>
        <form id="formEditRack" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Kode Rak</label>
                <input type="text" name="code" id="edit_rack_code" 
                    class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1" required>
            </div>
            <div>
                <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Nama Rak</label>
                <input type="text" name="name" id="edit_rack_name" 
                    class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1" required>
            </div>
            <div>
                <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Gudang</label>
                <select name="warehouse_id" id="edit_rack_warehouse"
                    class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                    @foreach($warehouses as $wh)
                        <option value="{{ $wh->id }}">{{ $wh->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Lokasi</label>
                <input type="text" name="location" id="edit_rack_location" 
                    class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
            </div>
            <div>
                <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Kapasitas</label>
                <input type="number" name="capacity" id="edit_rack_capacity" 
                    class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
            </div>
            <div class="flex space-x-3 pt-4">
                <button type="button" 
                    onclick="document.getElementById('modalEditRack').classList.add('hidden')" 
                    class="flex-1 p-3.5 rounded-2xl font-bold bg-gray-50 text-gray-500">Batal</button>
                <button type="submit" 
                    class="flex-1 p-3.5 rounded-2xl font-bold bg-indigo-600 text-white">Update</button>
            </div>
        </form>
    </div>
</div>

@endif

{{-- TAMPILAN: MANAJEMEN JASA --}}
@if($page == 'jasa')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Jasa</h2>
        <p class="text-xs text-gray-500 font-medium">Kelola data layanan jasa</p>
    </div>
    <button onclick="document.getElementById('modalJasa').classList.remove('hidden')"
        class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl font-bold text-sm flex items-center shadow-lg hover:bg-indigo-700 transition-all">
        <i class="fa fa-plus mr-2 text-xs"></i> Tambah Jasa
    </button>
</div>

{{-- Search & Filter --}}
<div class="bg-white p-3 rounded-2xl border border-gray-100 mb-6 flex items-center gap-3 shadow-sm">
    <div class="flex items-center flex-1 bg-gray-50 rounded-xl px-4 py-2 border border-gray-100">
        <i class="fa fa-search text-gray-300 mr-3 text-sm"></i>
        <input type="text" id="searchJasa" placeholder="Cari jasa atau SKU..."
            class="w-full outline-none text-sm text-gray-600 bg-transparent"
            onkeyup="filterJasa()">
    </div>
    <div class="flex items-center bg-gray-50 rounded-xl px-4 py-2 border border-gray-100">
        <select id="filterKategoriJasa" onchange="filterJasa()" 
            class="outline-none text-sm text-gray-600 bg-transparent pr-2">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->name }}">{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>
</div>

{{-- Tabel Jasa --}}
<div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100">
    <table class="w-full text-left">
        <thead>
            <tr class="text-[11px] text-gray-400 uppercase tracking-widest border-b bg-gray-50/50">
                <th class="p-5 font-bold">Jasa</th>
                <th class="p-5 font-bold">Kategori</th>
                <th class="p-5 font-bold">Jenis</th>
                <th class="p-5 font-bold">Estimasi</th>
                <th class="p-5 font-bold text-center">Biaya Produksi</th>
                <th class="p-5 font-bold text-center">Harga Jual</th>
                <th class="p-5 font-bold text-center">Status</th>
                <th class="p-5 font-bold text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($services ?? collect() as $sv)
                <tr class="hover:bg-gray-50/50 transition-all jasa-row"
                    data-name="{{ strtolower($sv->name) }}"
                    data-sku="{{ strtolower($sv->sku ?? '') }}"
                    data-kategori="{{ $sv->category ?? '' }}">
                    <td class="p-5">
                        <p class="font-bold text-gray-800 text-sm uppercase">{{ $sv->name }}</p>
                        <p class="text-[10px] text-gray-400 font-mono mt-0.5">{{ $sv->sku ?? '-' }}</p>
                    </td>
                    <td class="p-5">
                        <span class="bg-indigo-50 text-indigo-600 px-3 py-1 rounded-lg text-[10px] font-bold">
                            {{ $sv->category ?? '-' }}
                        </span>
                    </td>
                    <td class="p-5 text-sm text-gray-600">{{ $sv->type ?? '-' }}</td>
                    <td class="p-5 text-sm text-gray-600">{{ $sv->estimation ?? '-' }}</td>
                    <td class="p-5 text-center text-sm font-medium text-gray-700">
                        Rp {{ number_format($sv->production_cost ?? 0, 0, ',', '.') }}
                    </td>
                    <td class="p-5 text-center">
                        <span class="font-bold text-gray-800 text-sm">
                            Rp {{ number_format($sv->selling_price ?? 0, 0, ',', '.') }}
                        </span>
                    </td>
                    <td class="p-5 text-center">
                        <span class="px-3 py-1 rounded-lg text-[10px] font-bold uppercase
                            {{ ($sv->status ?? 'aktif') == 'aktif' ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-500' }}">
                            {{ $sv->status ?? 'Aktif' }}
                        </span>
                    </td>
                    <td class="p-5 text-center">
                        <div class="flex justify-center gap-2">
                            <button onclick="editJasa({{ json_encode($sv) }})"
                                class="p-2 text-gray-400 hover:text-indigo-600 transition-all">
                                <i class="fa fa-edit text-xs"></i>
                            </button>
                            <form action="{{ route('service.destroy', $sv->id) }}" method="POST"
                                class="inline" onsubmit="return confirm('Hapus jasa ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 text-gray-400 hover:text-red-500 transition-all">
                                    <i class="fa fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="py-20 text-center">
                        <div class="flex flex-col items-center opacity-30">
                            <i class="fa fa-wrench text-5xl text-gray-300 mb-3"></i>
                            <p class="text-gray-400 text-sm font-medium">Belum ada jasa</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Modal Tambah Jasa --}}
<div id="modalJasa" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center backdrop-blur-sm">
    <div class="bg-white w-full max-w-lg p-8 rounded-3xl shadow-2xl overflow-y-auto max-h-[90vh]">
        <h3 class="font-bold text-xl text-gray-800 mb-6 flex items-center">
            <i class="fa fa-concierge-bell text-indigo-500 mr-2"></i> Tambah Jasa Baru
        </h3>
        <form action="{{ route('service.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Nama Jasa</label>
                    <input type="text" name="name" placeholder="Contoh: Servis Mesin Cuci"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1" required>
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">SKU / Kode</label>
                    <input type="text" name="sku" placeholder="SRV-001"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Kategori</label>
                    <select name="category"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Jenis</label>
                    <select name="type"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                        <option value="">-- Pilih Jenis --</option>
                        <option value="Servis">Servis</option>
                        <option value="Instalasi">Instalasi</option>
                        <option value="Perawatan">Perawatan</option>
                        <option value="Konsultasi">Konsultasi</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Estimasi Waktu</label>
                    <input type="text" name="estimation" placeholder="Contoh: 2 Jam"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Biaya Produksi</label>
                    <input type="number" name="production_cost" placeholder="0"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Harga Jual</label>
                    <input type="number" name="selling_price" placeholder="0"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                </div>
            </div>
            <div class="flex space-x-3 pt-4">
                <button type="button"
                    onclick="document.getElementById('modalJasa').classList.add('hidden')"
                    class="flex-1 p-3.5 rounded-2xl font-bold bg-gray-50 text-gray-500 hover:bg-gray-100">
                    Batal
                </button>
                <button type="submit"
                    class="flex-1 p-3.5 rounded-2xl font-bold bg-indigo-600 text-white shadow-lg hover:bg-indigo-700">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Jasa --}}
<div id="modalEditJasa" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center backdrop-blur-sm">
    <div class="bg-white w-full max-w-lg p-8 rounded-3xl shadow-2xl overflow-y-auto max-h-[90vh]">
        <h3 class="font-bold text-xl text-gray-800 mb-6">Edit Jasa</h3>
        <form id="formEditJasa" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Nama Jasa</label>
                    <input type="text" name="name" id="edit_jasa_name"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1" required>
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">SKU / Kode</label>
                    <input type="text" name="sku" id="edit_jasa_sku"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Kategori</label>
                    <select name="category" id="edit_jasa_category"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Jenis</label>
                    <select name="type" id="edit_jasa_type"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                        <option value="Servis">Servis</option>
                        <option value="Instalasi">Instalasi</option>
                        <option value="Perawatan">Perawatan</option>
                        <option value="Konsultasi">Konsultasi</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Estimasi Waktu</label>
                    <input type="text" name="estimation" id="edit_jasa_estimation"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Biaya Produksi</label>
                    <input type="number" name="production_cost" id="edit_jasa_cost"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Harga Jual</label>
                    <input type="number" name="selling_price" id="edit_jasa_price"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Status</label>
                    <select name="status" id="edit_jasa_status"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="flex space-x-3 pt-4">
                <button type="button"
                    onclick="document.getElementById('modalEditJasa').classList.add('hidden')"
                    class="flex-1 p-3.5 rounded-2xl font-bold bg-gray-50 text-gray-500">Batal</button>
                <button type="submit"
                    class="flex-1 p-3.5 rounded-2xl font-bold bg-indigo-600 text-white">Update</button>
            </div>
        </form>
    </div>
</div>

@endif

{{-- TAMPILAN: MANAJEMEN Teknisi --}}
@if($page == 'Teknisi')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Teknisi</h2>
        <p class="text-xs text-gray-500 font-medium">Kelola data Teknisi</p>
    </div>
    <button onclick="document.getElementById('modalTeknisi').classList.remove('hidden')"
        class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl font-bold text-sm flex items-center shadow-lg hover:bg-indigo-700 transition-all">
        <i class="fa fa-plus mr-2 text-xs"></i> Tambah Teknisi
    </button>
</div>

{{-- Search & Filter --}}
<div class="bg-white p-3 rounded-2xl border border-gray-100 mb-6 flex items-center gap-3 shadow-sm">
    <div class="flex items-center flex-1 bg-gray-50 rounded-xl px-4 py-2 border border-gray-100">
        <i class="fa fa-search text-gray-300 mr-3 text-sm"></i>
        <input type="text" id="searchTeknisi" placeholder="Cari nama atau telepon..."
            class="w-full outline-none text-sm text-gray-600 bg-transparent"
            onkeyup="filterTeknisi()">
    </div>
    <div class="flex items-center bg-gray-50 rounded-xl px-4 py-2 border border-gray-100">
        <select id="filterJenisTeknisi" onchange="filterTeknisi()"
            class="outline-none text-sm text-gray-600 bg-transparent pr-2">
            <option value="">Semua Jenis</option>
            <option value="Internal">Internal</option>
            <option value="Freelance">Freelance</option>
        </select>
    </div>
    <div class="flex items-center bg-gray-50 rounded-xl px-4 py-2 border border-gray-100">
        <select id="filterCabangTeknisi" onchange="filterTeknisi()"
            class="outline-none text-sm text-gray-600 bg-transparent pr-2">
            <option value="">Semua Cabang</option>
            @foreach($branches as $b)
                <option value="{{ $b->name }}">{{ $b->name }}</option>
            @endforeach
        </select>
    </div>
</div>

{{-- Tabel Teknisi --}}
<div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100">
    <table class="w-full text-left">
        <thead>
            <tr class="text-[11px] text-gray-400 uppercase tracking-widest border-b bg-gray-50/50">
                <th class="p-5 font-bold">Nama</th>
                <th class="p-5 font-bold">Telepon</th>
                <th class="p-5 font-bold">Cabang</th>
                <th class="p-5 font-bold">Jenis</th>
                <th class="p-5 font-bold">Alamat</th>
                <th class="p-5 font-bold text-center">Pekerjaan Aktif</th>
                <th class="p-5 font-bold text-center">Status</th>
                <th class="p-5 font-bold text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($mechanics ?? collect() as $m)
                <tr class="hover:bg-gray-50/50 transition-all Teknisi-row"
                    data-name="{{ strtolower($m->name) }}"
                    data-phone="{{ $m->phone ?? '' }}"
                    data-jenis="{{ $m->type }}"
                    data-cabang="{{ $m->branch->name ?? '' }}">
                    <td class="p-5">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-sm uppercase shrink-0">
                                {{ substr($m->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="font-bold text-gray-800 text-sm">{{ $m->name }}</p>
                                @if($m->specialization)
                                    <p class="text-[10px] text-gray-400">{{ $m->specialization }}</p>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="p-5 text-sm text-gray-600">{{ $m->phone ?? '-' }}</td>
                    <td class="p-5">
                        <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-lg text-[10px] font-bold">
                            {{ $m->branch->name ?? '-' }}
                        </span>
                    </td>
                    <td class="p-5">
                        <span class="px-3 py-1 rounded-lg text-[10px] font-bold
                            {{ $m->type == 'Internal' ? 'bg-blue-50 text-blue-600' : 'bg-orange-50 text-orange-500' }}">
                            {{ $m->type }}
                        </span>
                    </td>
                    <td class="p-5 text-sm text-gray-500 max-w-[180px] truncate">{{ $m->address ?? '-' }}</td>
                    <td class="p-5 text-center">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl font-bold text-sm
                            {{ $m->active_jobs > 0 ? 'bg-yellow-50 text-yellow-600' : 'bg-gray-50 text-gray-400' }}">
                            {{ $m->active_jobs }}
                        </span>
                    </td>
                    <td class="p-5 text-center">
                        <span class="px-3 py-1 rounded-lg text-[10px] font-bold uppercase
                            {{ $m->status == 'aktif' ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-500' }}">
                            {{ $m->status }}
                        </span>
                    </td>
                    <td class="p-5 text-center">
                        <div class="flex justify-center gap-2">
                            <button onclick="editTeknisi({{ json_encode($m) }})"
                                class="p-2 text-gray-400 hover:text-indigo-600 transition-all">
                                <i class="fa fa-edit text-xs"></i>
                            </button>
                            <form action="{{ route('mechanic.destroy', $m->id) }}" method="POST"
                                class="inline" onsubmit="return confirm('Hapus Teknisi ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 text-gray-400 hover:text-red-500 transition-all">
                                    <i class="fa fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="py-20 text-center">
                        <div class="flex flex-col items-center opacity-30">
                            <i class="fa fa-user-cog text-5xl text-gray-300 mb-3"></i>
                            <p class="text-gray-400 text-sm font-medium">Belum ada Teknisi</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Modal Tambah Teknisi --}}
<div id="modalTeknisi" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center backdrop-blur-sm">
    <div class="bg-white w-full max-w-lg p-8 rounded-3xl shadow-2xl overflow-y-auto max-h-[90vh]">
        <h3 class="font-bold text-xl text-gray-800 mb-6 flex items-center">
            <i class="fa fa-tools text-indigo-500 mr-2"></i> Tambah Teknisi Baru
        </h3>
        <form action="{{ route('mechanic.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Nama Lengkap</label>
                    <input type="text" name="name" placeholder="Contoh: Budi Santoso"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1" required>
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Nomor Telepon</label>
                    <input type="text" name="phone" placeholder="0812xxxx"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Jenis</label>
                    <select name="type"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                        <option value="Internal">Internal</option>
                        <option value="Freelance">Freelance</option>
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Cabang</label>
                    <select name="branch_id"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                        <option value="">-- Pilih Cabang --</option>
                        @foreach($branches as $b)
                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Spesialisasi</label>
                    <input type="text" name="specialization" placeholder="Contoh: AC, Mesin"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                </div>
                <div class="col-span-2">
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Alamat</label>
                    <input type="text" name="address" placeholder="Alamat lengkap"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                </div>
            </div>
            <div class="flex space-x-3 pt-4">
                <button type="button"
                    onclick="document.getElementById('modalTeknisi').classList.add('hidden')"
                    class="flex-1 p-3.5 rounded-2xl font-bold bg-gray-50 text-gray-500 hover:bg-gray-100">
                    Batal
                </button>
                <button type="submit"
                    class="flex-1 p-3.5 rounded-2xl font-bold bg-indigo-600 text-white shadow-lg hover:bg-indigo-700">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Teknisi --}}
<div id="modalEditTeknisi" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center backdrop-blur-sm">
    <div class="bg-white w-full max-w-lg p-8 rounded-3xl shadow-2xl overflow-y-auto max-h-[90vh]">
        <h3 class="font-bold text-xl text-gray-800 mb-6">Edit Teknisi</h3>
        <form id="formEditTeknisi" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Nama Lengkap</label>
                    <input type="text" name="name" id="edit_mek_name"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1" required>
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Nomor Telepon</label>
                    <input type="text" name="phone" id="edit_mek_phone"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Jenis</label>
                    <select name="type" id="edit_mek_type"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                        <option value="Internal">Internal</option>
                        <option value="Freelance">Freelance</option>
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Cabang</label>
                    <select name="branch_id" id="edit_mek_branch"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                        <option value="">-- Pilih Cabang --</option>
                        @foreach($branches as $b)
                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Spesialisasi</label>
                    <input type="text" name="specialization" id="edit_mek_spec"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Pekerjaan Aktif</label>
                    <input type="number" name="active_jobs" id="edit_mek_jobs"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1" min="0">
                </div>
                <div class="col-span-2">
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Alamat</label>
                    <input type="text" name="address" id="edit_mek_address"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Status</label>
                    <select name="status" id="edit_mek_status"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="flex space-x-3 pt-4">
                <button type="button"
                    onclick="document.getElementById('modalEditTeknisi').classList.add('hidden')"
                    class="flex-1 p-3.5 rounded-2xl font-bold bg-gray-50 text-gray-500">Batal</button>
                <button type="submit"
                    class="flex-1 p-3.5 rounded-2xl font-bold bg-indigo-600 text-white">Update</button>
            </div>
        </form>
    </div>
</div>

@endif

{{-- TAMPILAN: DAFTAR STOK --}}
@if($page == 'daftar_stok')

{{-- STATISTIK RINGKASAN --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4">
        <div class="w-11 h-11 bg-blue-50 text-blue-500 rounded-xl flex items-center justify-center text-lg">
            <i class="fa fa-boxes"></i>
        </div>
        <div>
            <p class="text-[11px] text-gray-400 font-bold uppercase tracking-widest">Total Stok</p>
            <p class="text-2xl font-black text-blue-600">{{ $products->sum('stock') }}</p>
        </div>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-orange-100 shadow-sm flex items-center gap-4">
        <div class="w-11 h-11 bg-orange-50 text-orange-500 rounded-xl flex items-center justify-center text-lg">
            <i class="fa fa-exclamation-triangle"></i>
        </div>
        <div>
            <p class="text-[11px] text-gray-400 font-bold uppercase tracking-widest">Stok Rendah</p>
            <p class="text-2xl font-black text-orange-500">{{ $products->filter(fn($p) => $p->stock > 0 && $p->stock <= $p->min_stock)->count() }}</p>
        </div>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-red-100 shadow-sm flex items-center gap-4">
        <div class="w-11 h-11 bg-red-50 text-red-500 rounded-xl flex items-center justify-center text-lg">
            <i class="fa fa-times-circle"></i>
        </div>
        <div>
            <p class="text-[11px] text-gray-400 font-bold uppercase tracking-widest">Stok Habis</p>
            <p class="text-2xl font-black text-red-500">{{ $products->where('stock', 0)->count() }}</p>
        </div>
    </div>
</div>

{{-- SEARCH & FILTER --}}
<div class="bg-white p-3 rounded-2xl border border-gray-100 mb-6 flex flex-wrap items-center gap-3 shadow-sm">
    <div class="flex items-center flex-1 min-w-[200px] bg-gray-50 rounded-xl px-4 py-2 border border-gray-100">
        <i class="fa fa-search text-gray-300 mr-3 text-sm"></i>
        <input type="text" id="searchStok" placeholder="Cari produk..."
            class="w-full outline-none text-sm text-gray-600 bg-transparent"
            onkeyup="filterStok()">
    </div>
    <div class="flex items-center bg-gray-50 rounded-xl px-4 py-2 border border-gray-100">
        <select id="filterGudangStok" onchange="filterStok()"
            class="outline-none text-sm text-gray-600 bg-transparent pr-2">
            <option value="">Semua Gudang</option>
            @foreach($warehouses as $wh)
                <option value="{{ $wh->name }}">{{ $wh->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="flex items-center bg-gray-50 rounded-xl px-4 py-2 border border-gray-100">
        <select id="filterStatusStok" onchange="filterStok()"
            class="outline-none text-sm text-gray-600 bg-transparent pr-2">
            <option value="">Semua Stok</option>
            <option value="rendah">Stok Rendah</option>
            <option value="habis">Stok Habis</option>
            <option value="aman">Stok Aman</option>
        </select>
    </div>
</div>

{{-- TABEL STOK --}}
<div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100">
    <table class="w-full text-left">
        <thead>
            <tr class="text-[11px] text-gray-400 uppercase tracking-widest border-b bg-gray-50/50">
                <th class="p-5 font-bold">SKU</th>
                <th class="p-5 font-bold">Produk</th>
                <th class="p-5 font-bold">Gudang</th>
                <th class="p-5 font-bold text-center">Stok</th>
                <th class="p-5 font-bold text-center">Min. Stok</th>
                <th class="p-5 font-bold text-center">Status</th>
                <th class="p-5 font-bold text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50" id="stokTableBody">
            @forelse($products as $p)
                @php
        if ($p->stock == 0) {
            $status = 'habis';
            $statusLabel = 'Habis';
            $statusClass = 'bg-red-50 text-red-500';
            $rowClass = 'bg-red-50/30';
        } elseif ($p->min_stock > 0 && $p->stock <= $p->min_stock) {
            $status = 'rendah';
            $statusLabel = 'Rendah';
            $statusClass = 'bg-orange-50 text-orange-500';
            $rowClass = 'bg-orange-50/20';
        } else {
            $status = 'aman';
            $statusLabel = 'Aman';
            $statusClass = 'bg-green-50 text-green-600';
            $rowClass = '';
        }
                @endphp
                <tr class="hover:bg-gray-50/50 transition-all stok-row {{ $rowClass }}"
                    data-name="{{ strtolower($p->name) }}"
                    data-sku="{{ strtolower($p->sku) }}"
                    data-gudang="{{ strtolower($p->location ?? '') }}"
                    data-status="{{ $status }}">
                    <td class="p-5">
                        <span class="font-mono text-xs font-bold text-gray-500">{{ $p->sku }}</span>
                    </td>
                    <td class="p-5">
                        <p class="font-bold text-gray-800 text-sm">{{ $p->name }}</p>
                        <p class="text-[10px] text-gray-400 mt-0.5">{{ $p->category ?? '-' }}</p>
                    </td>
                    <td class="p-5">
                        <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-lg text-[10px] font-bold">
                            {{ $p->location ?? 'Belum ditentukan' }}
                        </span>
                    </td>
                    <td class="p-5 text-center">
                        <span class="font-bold text-sm {{ $p->stock == 0 ? 'text-red-500' : ($p->min_stock > 0 && $p->stock <= $p->min_stock ? 'text-orange-500' : 'text-gray-800') }}">
                            {{ $p->stock }} <span class="text-[10px] font-normal text-gray-400">{{ $p->unit ?? 'unit' }}</span>
                        </span>
                    </td>
                    <td class="p-5 text-center text-sm text-gray-500 font-medium">
                        {{ $p->min_stock ?? 0 }}
                    </td>
                    <td class="p-5 text-center">
                        <span class="px-3 py-1 rounded-lg text-[10px] font-bold uppercase {{ $statusClass }}">
                            {{ $statusLabel }}
                        </span>
                    </td>
                    <td class="p-5 text-center">
                        <button onclick="lihatRiwayat({{ $p->id }}, '{{ $p->name }}', '{{ $p->location ?? '-' }}')"
                            class="p-2 text-gray-400 hover:text-indigo-600 transition-all"
                            title="Lihat Riwayat">
                            <i class="fa fa-history text-sm"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="py-20 text-center">
                        <div class="flex flex-col items-center opacity-30">
                            <i class="fa fa-boxes text-5xl text-gray-300 mb-3"></i>
                            <p class="text-gray-400 text-sm font-medium">Belum ada data stok</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- MODAL RIWAYAT PERGERAKAN STOK --}}
<div id="modalRiwayatStok" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center backdrop-blur-sm">
    <div class="bg-white w-full max-w-2xl rounded-3xl shadow-2xl overflow-hidden">
        {{-- Header Modal --}}
        <div class="p-6 border-b border-gray-100 flex justify-between items-start">
            <div>
                <h3 class="font-bold text-lg text-gray-800">Riwayat Pergerakan Stok</h3>
                <p id="riwayatSubtitle" class="text-xs text-gray-400 mt-1"></p>
            </div>
            <button onclick="document.getElementById('modalRiwayatStok').classList.add('hidden')"
                class="text-gray-300 hover:text-gray-500 transition-all">
                <i class="fa fa-times text-xl"></i>
            </button>
        </div>

        {{-- Body Modal --}}
        <div class="overflow-y-auto max-h-[60vh]">
            <table class="w-full text-left">
                <thead class="sticky top-0 bg-gray-50">
                    <tr class="text-[11px] text-gray-400 uppercase tracking-widest border-b">
                        <th class="px-6 py-4 font-bold">Waktu</th>
                        <th class="px-6 py-4 font-bold text-center">Tipe</th>
                        <th class="px-6 py-4 font-bold text-center">Qty</th>
                        <th class="px-6 py-4 font-bold text-center">Saldo</th>
                        <th class="px-6 py-4 font-bold">Keterangan</th>
                    </tr>
                </thead>
                <tbody id="riwayatTableBody" class="divide-y divide-gray-50">
                    <tr>
                        <td colspan="5" class="py-10 text-center text-gray-300 text-sm italic">
                            <i class="fa fa-spinner fa-spin mr-2"></i> Memuat data...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100 text-right">
            <button onclick="document.getElementById('modalRiwayatStok').classList.add('hidden')"
                class="px-5 py-2 rounded-xl bg-gray-100 text-gray-500 font-bold text-sm hover:bg-gray-200">
                Tutup
            </button>
        </div>
    </div>
</div>

@endif

{{-- TAMPILAN: PENYESUAIAN STOK --}}
@if($page == 'penyesuaian')

<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Penyesuaian Stok</h2>
        <p class="text-xs text-gray-500 font-medium">Kelola penyesuaian stok dengan workflow persetujuan</p>
    </div>
    <button onclick="document.getElementById('modalBuatPenyesuaian').classList.remove('hidden')"
        class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl font-bold text-sm flex items-center shadow-lg hover:bg-indigo-700 transition-all">
        <i class="fa fa-plus mr-2 text-xs"></i> Buat Penyesuaian
    </button>
</div>

{{-- SEARCH & FILTER --}}
<div class="bg-white p-3 rounded-2xl border border-gray-100 mb-6 flex items-center gap-3 shadow-sm">
    <div class="flex items-center flex-1 bg-gray-50 rounded-xl px-4 py-2 border border-gray-100">
        <i class="fa fa-search text-gray-300 mr-3 text-sm"></i>
        <input type="text" id="searchPenyesuaian" placeholder="Cari nomor penyesuaian..."
            class="w-full outline-none text-sm text-gray-600 bg-transparent"
            onkeyup="filterPenyesuaian()">
    </div>
    <div class="flex items-center bg-gray-50 rounded-xl px-4 py-2 border border-gray-100">
        <select id="filterStatusPenyesuaian" onchange="filterPenyesuaian()"
            class="outline-none text-sm text-gray-600 bg-transparent pr-2">
            <option value="">Semua Status</option>
            <option value="draft">Draft</option>
            <option value="menunggu">Menunggu</option>
            <option value="disetujui">Disetujui</option>
            <option value="ditolak">Ditolak</option>
        </select>
    </div>
</div>

{{-- TABEL PENYESUAIAN --}}
<div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100">
    <table class="w-full text-left">
        <thead>
            <tr class="text-[11px] text-gray-400 uppercase tracking-widest border-b bg-gray-50/50">
                <th class="p-5 font-bold">No. Penyesuaian</th>
                <th class="p-5 font-bold">Tanggal</th>
                <th class="p-5 font-bold">Gudang</th>
                <th class="p-5 font-bold">Alasan</th>
                <th class="p-5 font-bold text-center">Item</th>
                <th class="p-5 font-bold">Dibuat Oleh</th>
                <th class="p-5 font-bold text-center">Status</th>
                <th class="p-5 font-bold text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($adjustments ?? collect() as $adj)
                @php
        $statusConfig = [
            'draft' => ['bg-gray-100 text-gray-500', 'Draft'],
            'menunggu' => ['bg-yellow-50 text-yellow-600', 'Menunggu'],
            'disetujui' => ['bg-green-50 text-green-600', 'Disetujui'],
            'ditolak' => ['bg-red-50 text-red-500', 'Ditolak'],
        ];
        [$sc, $sl] = $statusConfig[$adj->status] ?? ['bg-gray-100 text-gray-500', $adj->status];
                @endphp
                <tr class="hover:bg-gray-50/50 transition-all penyesuaian-row"
                    data-number="{{ strtolower($adj->number) }}"
                    data-status="{{ $adj->status }}">
                    <td class="p-5">
                        <span class="font-mono font-bold text-indigo-600 text-sm">{{ $adj->number }}</span>
                    </td>
                    <td class="p-5 text-sm text-gray-600">
                        {{ \Carbon\Carbon::parse($adj->date)->format('d M Y') }}
                    </td>
                    <td class="p-5">
                        <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-lg text-[10px] font-bold">
                            {{ $adj->warehouse->name ?? '-' }}
                        </span>
                    </td>
                    <td class="p-5 text-sm text-gray-600 capitalize">{{ $adj->reason }}</td>
                    <td class="p-5 text-center">
                        <span class="bg-indigo-50 text-indigo-600 px-3 py-1 rounded-lg text-xs font-bold">
                            {{ $adj->items->count() }} item
                        </span>
                    </td>
                    <td class="p-5 text-sm text-gray-600">{{ $adj->creator->name ?? '-' }}</td>
                    <td class="p-5 text-center">
                        <span class="px-3 py-1 rounded-lg text-[10px] font-bold uppercase {{ $sc }}">
                            {{ $sl }}
                        </span>
                    </td>
                    <td class="p-5">
                        <div class="flex justify-center gap-1">
                            {{-- Lihat Detail --}}
                            <button onclick="lihatDetailPenyesuaian({{ $adj->id }})"
                                class="p-2 text-gray-400 hover:text-indigo-600 transition-all" title="Detail">
                                <i class="fa fa-eye text-xs"></i>
                            </button>

                            {{-- Submit (hanya draft) --}}
                            @if($adj->status === 'draft')
                                <form action="{{ route('adjustment.submit', $adj->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Ajukan penyesuaian ini untuk persetujuan?')">
                                    @csrf @method('PUT')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-yellow-500 transition-all" title="Submit">
                                        <i class="fa fa-paper-plane text-xs"></i>
                                    </button>
                                </form>
                                <form action="{{ route('adjustment.destroy', $adj->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Hapus penyesuaian ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-red-500 transition-all" title="Hapus">
                                        <i class="fa fa-trash text-xs"></i>
                                    </button>
                                </form>
                            @endif

                            {{-- Approve/Reject (hanya menunggu) --}}
                            @if($adj->status === 'menunggu')
                                <form action="{{ route('adjustment.approve', $adj->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Setujui penyesuaian ini? Stok akan langsung diperbarui.')">
                                    @csrf @method('PUT')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-green-600 transition-all" title="Setujui">
                                        <i class="fa fa-check text-xs"></i>
                                    </button>
                                </form>
                                <form action="{{ route('adjustment.reject', $adj->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Tolak penyesuaian ini?')">
                                    @csrf @method('PUT')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-red-500 transition-all" title="Tolak">
                                        <i class="fa fa-times text-xs"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="py-20 text-center">
                        <div class="flex flex-col items-center opacity-30">
                            <i class="fa fa-clipboard-list text-5xl text-gray-300 mb-3"></i>
                            <p class="text-gray-400 text-sm font-medium">Belum ada penyesuaian stok</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- ============================================= --}}
{{-- MODAL BUAT PENYESUAIAN --}}
{{-- ============================================= --}}
<div id="modalBuatPenyesuaian" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center backdrop-blur-sm">
    <div class="bg-white w-full max-w-3xl rounded-3xl shadow-2xl overflow-hidden max-h-[90vh] flex flex-col">

        <div class="p-6 border-b border-gray-100 flex justify-between items-center shrink-0">
            <h3 class="font-bold text-xl text-gray-800">Buat Penyesuaian Stok</h3>
            <button onclick="document.getElementById('modalBuatPenyesuaian').classList.add('hidden')"
                class="text-gray-300 hover:text-gray-500"><i class="fa fa-times text-xl"></i></button>
        </div>

        <div class="overflow-y-auto flex-1 p-6">
            <form action="{{ route('adjustment.store') }}" method="POST" id="formBuatPenyesuaian">
                @csrf

                {{-- Header --}}
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Tanggal</label>
                        <input type="date" name="date" value="{{ date('Y-m-d') }}"
                            class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1" required>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Gudang</label>
                        <select name="warehouse_id"
                            class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1" required>
                            <option value="">-- Pilih Gudang --</option>
                            @foreach($warehouses as $wh)
                                <option value="{{ $wh->id }}">{{ $wh->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Alasan</label>
                        <select name="reason"
                            class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1" required>
                            <option value="koreksi">Koreksi</option>
                            <option value="audit">Audit / Stock Opname</option>
                            <option value="rusak">Barang Rusak</option>
                            <option value="hilang">Barang Hilang</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Catatan (Opsional)</label>
                        <input type="text" name="note" placeholder="Keterangan tambahan..."
                            class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                    </div>
                </div>

                {{-- Tabel Item --}}
                <div class="mb-4">
                    <div class="flex justify-between items-center mb-3">
                        <label class="text-[10px] font-bold uppercase text-gray-400">Item Produk</label>
                        <button type="button" onclick="tambahItemPenyesuaian()"
                            class="text-xs bg-indigo-50 text-indigo-600 px-3 py-1.5 rounded-lg font-bold hover:bg-indigo-100">
                            <i class="fa fa-plus mr-1"></i> Tambah Item
                        </button>
                    </div>

                    <div class="bg-gray-50 rounded-2xl overflow-hidden border border-gray-100">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-[10px] text-gray-400 uppercase border-b border-gray-100">
                                    <th class="p-3 font-bold">Produk</th>
                                    <th class="p-3 font-bold text-center">Stok Saat Ini</th>
                                    <th class="p-3 font-bold text-center">Stok Baru</th>
                                    <th class="p-3 font-bold text-center">Selisih</th>
                                    <th class="p-3 font-bold">Catatan</th>
                                    <th class="p-3"></th>
                                </tr>
                            </thead>
                            <tbody id="itemPenyesuaianBody">
                                <tr id="emptyItemRow">
                                    <td colspan="6" class="p-6 text-center text-gray-300 text-sm italic">
                                        Klik "+ Tambah Item" untuk menambahkan produk
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="flex space-x-3 pt-2">
                    <button type="button"
                        onclick="document.getElementById('modalBuatPenyesuaian').classList.add('hidden')"
                        class="flex-1 p-3.5 rounded-2xl font-bold bg-gray-50 text-gray-500 hover:bg-gray-100">
                        Batal
                    </button>
                    <button type="submit"
                        class="flex-1 p-3.5 rounded-2xl font-bold bg-indigo-600 text-white shadow-lg hover:bg-indigo-700">
                        Simpan sebagai Draft
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ============================================= --}}
{{-- MODAL DETAIL PENYESUAIAN --}}
{{-- ============================================= --}}
<div id="modalDetailPenyesuaian" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center backdrop-blur-sm">
    <div class="bg-white w-full max-w-2xl rounded-3xl shadow-2xl overflow-hidden max-h-[90vh] flex flex-col">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center shrink-0">
            <div>
                <h3 class="font-bold text-xl text-gray-800">Detail Penyesuaian</h3>
                <p id="detailAdjNumber" class="text-xs text-gray-400 mt-1 font-mono"></p>
            </div>
            <button onclick="document.getElementById('modalDetailPenyesuaian').classList.add('hidden')"
                class="text-gray-300 hover:text-gray-500"><i class="fa fa-times text-xl"></i></button>
        </div>

        <div class="overflow-y-auto flex-1">
            <div id="detailAdjContent" class="p-6 space-y-4">
                <div class="py-10 text-center text-gray-300">
                    <i class="fa fa-spinner fa-spin mr-2"></i> Memuat...
                </div>
            </div>
        </div>
    </div>
</div>

@endif

{{-- ============================================= --}}
{{-- HALAMAN: TRANSFER GUDANG --}}
{{-- ============================================= --}}
@if($page == 'transfer')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Transfer Gudang</h2>
            <p class="text-sm text-gray-400">Kelola transfer stok antar gudang</p>
        </div>
        <button onclick="document.getElementById('modalTambahTransfer').classList.remove('hidden')"
            class="flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition-all">
            <i class="fa fa-plus"></i> Transfer Baru
        </button>
    </div>

    {{-- FILTER --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-4 flex gap-3">
        <div class="relative flex-1">
            <i class="fa fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i>
            <input id="searchTransfer" type="text" placeholder="Cari nomor transfer..."
                oninput="filterTransfer()"
                class="w-full pl-9 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm outline-none focus:border-indigo-300">
        </div>
        <select id="filterStatusTransfer" onchange="filterTransfer()"
            class="bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-indigo-300">
            <option value="">Semua Status</option>
            <option value="draft">Draft</option>
            <option value="menunggu">Menunggu</option>
            <option value="disetujui">Disetujui</option>
            <option value="ditolak">Ditolak</option>
        </select>
    </div>

    {{-- TABEL --}}
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <table class="w-full text-left">
            <thead>
                <tr class="text-[11px] text-gray-400 uppercase border-b border-gray-100 bg-gray-50/50">
                    <th class="px-6 py-4 font-bold">No. Transfer</th>
                    <th class="px-6 py-4 font-bold">Tanggal</th>
                    <th class="px-6 py-4 font-bold">Dari</th>
                    <th class="px-6 py-4 font-bold">Ke</th>
                    <th class="px-6 py-4 font-bold text-center">Item</th>
                    <th class="px-6 py-4 font-bold">Status</th>
                    <th class="px-6 py-4 font-bold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($transfers as $tr)
                <tr class="transfer-row hover:bg-gray-50/50 transition-all"
                    data-number="{{ strtolower($tr->number) }}"
                    data-status="{{ $tr->status }}">
                    <td class="px-6 py-4">
                        <span class="font-bold text-sm text-indigo-600">{{ $tr->number }}</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{ $tr->date->format('d M Y') }}
                    </td>
                    <td class="px-6 py-4 text-sm font-semibold text-gray-700">
                        {{ $tr->fromWarehouse->name ?? '-' }}
                    </td>
                    <td class="px-6 py-4 text-sm font-semibold text-gray-700">
                        {{ $tr->toWarehouse->name ?? '-' }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="bg-indigo-50 text-indigo-600 text-xs font-bold px-2 py-1 rounded-lg">
                            {{ $tr->items->count() }} item
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @php
        $statusColor = [
            'draft' => 'bg-gray-100 text-gray-500',
            'menunggu' => 'bg-yellow-50 text-yellow-600',
            'disetujui' => 'bg-green-50 text-green-600',
            'ditolak' => 'bg-red-50 text-red-500',
        ][$tr->status] ?? '';
                        @endphp
                        <span class="px-3 py-1 rounded-lg text-[10px] font-bold uppercase {{ $statusColor }}">
                            {{ $tr->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-2">
                            {{-- DETAIL --}}
                            <button onclick="lihatDetailTransfer({{ $tr->id }})"
                                class="text-xs bg-indigo-50 text-indigo-600 hover:bg-indigo-100 px-3 py-1.5 rounded-lg font-semibold transition-all">
                                <i class="fa fa-eye"></i>
                            </button>

                            {{-- SUBMIT (hanya draft) --}}
                            @if($tr->status === 'draft')
                            <form method="POST" action="/transfer-submit/{{ $tr->id }}">
                                @csrf @method('PUT')
                                <button type="submit"
                                    class="text-xs bg-yellow-50 text-yellow-600 hover:bg-yellow-100 px-3 py-1.5 rounded-lg font-semibold transition-all">
                                    <i class="fa fa-paper-plane"></i>
                                </button>
                            </form>
                            @endif

                            {{-- APPROVE & REJECT (hanya menunggu) --}}
                            @if($tr->status === 'menunggu')
                            <form method="POST" action="/transfer-approve/{{ $tr->id }}">
                                @csrf @method('PUT')
                                <button type="submit"
                                    class="text-xs bg-green-50 text-green-600 hover:bg-green-100 px-3 py-1.5 rounded-lg font-semibold transition-all">
                                    <i class="fa fa-check"></i>
                                </button>
                            </form>
                            <form method="POST" action="/transfer-reject/{{ $tr->id }}">
                                @csrf @method('PUT')
                                <button type="submit"
                                    class="text-xs bg-red-50 text-red-500 hover:bg-red-100 px-3 py-1.5 rounded-lg font-semibold transition-all">
                                    <i class="fa fa-times"></i>
                                </button>
                            </form>
                            @endif

                            {{-- HAPUS (hanya draft) --}}
                            @if($tr->status === 'draft')
                            <form method="POST" action="/transfer-destroy/{{ $tr->id }}"
                                onsubmit="return confirm('Hapus transfer ini?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="text-xs bg-gray-100 text-gray-400 hover:bg-red-50 hover:text-red-500 px-3 py-1.5 rounded-lg font-semibold transition-all">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="py-16 text-center">
                        <div class="flex flex-col items-center gap-3 text-gray-300">
                            <i class="fa fa-exchange-alt text-4xl"></i>
                            <p class="text-sm italic">Belum ada transfer gudang</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


{{-- ============================================= --}}
{{-- MODAL: TAMBAH TRANSFER BARU --}}
{{-- ============================================= --}}
<div id="modalTambahTransfer" class="hidden fixed inset-0 z-50 bg-black/40 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-3xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between p-6 border-b border-gray-100">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Transfer Baru</h3>
                <p class="text-xs text-gray-400">Pindahkan stok antar gudang</p>
            </div>
            <button onclick="document.getElementById('modalTambahTransfer').classList.add('hidden')"
                class="text-gray-300 hover:text-gray-500 text-xl transition-all">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <form method="POST" action="/transfer-store" id="formTambahTransfer">
            @csrf
            <div class="p-6 space-y-5">

                {{-- TANGGAL --}}
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase mb-1.5 block">Tanggal</label>
                    <input type="date" name="date" required value="{{ date('Y-m-d') }}"
                        class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-indigo-300">
                </div>

                {{-- GUDANG ASAL & TUJUAN --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs font-bold text-gray-500 uppercase mb-1.5 block">Dari Gudang</label>
                        <select name="from_warehouse_id" id="fromWarehouse" required
                            onchange="validateGudang()"
                            class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-indigo-300">
                            <option value="">-- Pilih Gudang Asal --</option>
                            @foreach($warehouses as $wh)
                            <option value="{{ $wh->id }}">{{ $wh->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-bold text-gray-500 uppercase mb-1.5 block">Ke Gudang</label>
                        <select name="to_warehouse_id" id="toWarehouse" required
                            onchange="validateGudang()"
                            class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-indigo-300">
                            <option value="">-- Pilih Gudang Tujuan --</option>
                            @foreach($warehouses as $wh)
                            <option value="{{ $wh->id }}">{{ $wh->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <p id="gudangError" class="text-xs text-red-500 hidden">Gudang asal dan tujuan tidak boleh sama!</p>

                {{-- CATATAN --}}
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase mb-1.5 block">Catatan (opsional)</label>
                    <textarea name="note" rows="2" placeholder="Catatan transfer..."
                        class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-indigo-300 resize-none"></textarea>
                </div>

                {{-- ITEM PRODUK --}}
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <label class="text-xs font-bold text-gray-500 uppercase">Item Produk</label>
                        <button type="button" onclick="tambahItemTransfer()"
                            class="text-xs bg-indigo-50 text-indigo-600 hover:bg-indigo-100 px-3 py-1.5 rounded-lg font-semibold transition-all">
                            <i class="fa fa-plus mr-1"></i> Tambah Item
                        </button>
                    </div>
                    <div class="bg-gray-50 rounded-2xl overflow-hidden border border-gray-100">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-[10px] text-gray-400 uppercase border-b border-gray-100">
                                    <th class="p-3 font-bold">Produk</th>
                                    <th class="p-3 font-bold text-center">Stok Tersedia</th>
                                    <th class="p-3 font-bold text-center">Qty Transfer</th>
                                    <th class="p-3 font-bold">Catatan</th>
                                    <th class="p-3"></th>
                                </tr>
                            </thead>
                            <tbody id="itemTransferBody">
                                <tr id="emptyItemTransferRow">
                                    <td colspan="5" class="p-6 text-center text-gray-300 text-sm italic">
                                        Klik "+ Tambah Item" untuk menambahkan produk
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 p-6 border-t border-gray-100">
                <button type="button"
                    onclick="document.getElementById('modalTambahTransfer').classList.add('hidden')"
                    class="px-5 py-2.5 text-sm font-semibold text-gray-500 bg-gray-100 hover:bg-gray-200 rounded-xl transition-all">
                    Batal
                </button>
                <button type="submit"
                    class="px-5 py-2.5 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl transition-all">
                    Simpan sebagai Draft
                </button>
            </div>
        </form>
    </div>
</div>


{{-- ============================================= --}}
{{-- MODAL: DETAIL TRANSFER --}}
{{-- ============================================= --}}
<div id="modalDetailTransfer" class="hidden fixed inset-0 z-50 bg-black/40 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between p-6 border-b border-gray-100">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Detail Transfer</h3>
                <p id="detailTransferNumber" class="text-xs text-indigo-500 font-bold"></p>
            </div>
            <button onclick="document.getElementById('modalDetailTransfer').classList.add('hidden')"
                class="text-gray-300 hover:text-gray-500 text-xl transition-all">
                <i class="fa fa-times"></i>
            </button>
        </div>
        <div id="detailTransferContent" class="p-6">
            <div class="py-10 text-center text-gray-300">
                <i class="fa fa-spinner fa-spin mr-2"></i> Memuat...
            </div>
        </div>
    </div>
</div>

@endif

{{-- TAMPILAN: PURCHASE ORDER --}}
@if($page == 'po')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Purchase Order</h2>
        <p class="text-xs text-gray-500 font-medium">Kelola pembelian ke supplier</p>
    </div>
    <button onclick="document.getElementById('modalPO').classList.remove('hidden')"
        class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl font-bold text-sm flex items-center shadow-lg hover:bg-indigo-700 transition-all">
        <i class="fa fa-plus mr-2 text-xs"></i> Buat PO
    </button>
</div>

{{-- Search & Filter --}}
<div class="bg-white p-3 rounded-2xl border border-gray-100 mb-6 flex items-center gap-3 shadow-sm">
    <div class="flex items-center flex-1 bg-gray-50 rounded-xl px-4 py-2 border border-gray-100">
        <i class="fa fa-search text-gray-300 mr-3 text-sm"></i>
        <input type="text" id="searchPO" placeholder="Cari nomor PO..."
            class="w-full outline-none text-sm text-gray-600 bg-transparent" onkeyup="filterPO()">
    </div>
    <select id="filterSupplierPO" onchange="filterPO()"
        class="bg-gray-50 border border-gray-100 rounded-xl px-4 py-2.5 outline-none text-sm text-gray-600">
        <option value="">Semua Supplier</option>
        @foreach($suppliers as $s)
            <option value="{{ $s->name }}">{{ $s->name }}</option>
        @endforeach
    </select>
    <select id="filterStatusPO" onchange="filterPO()"
        class="bg-gray-50 border border-gray-100 rounded-xl px-4 py-2.5 outline-none text-sm text-gray-600">
        <option value="">Semua Status</option>
        <option value="draft">Draft</option>
        <option value="disetujui">Disetujui</option>
        <option value="sebagian">Sebagian</option>
        <option value="selesai">Selesai</option>
        <option value="dibatalkan">Dibatalkan</option>
    </select>
</div>

{{-- Tabel PO --}}
<div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100">
    <table class="w-full text-left">
        <thead>
            <tr class="text-[11px] text-gray-400 uppercase tracking-widest border-b bg-gray-50/50">
                <th class="p-5 font-bold">No. PO</th>
                <th class="p-5 font-bold">Tanggal</th>
                <th class="p-5 font-bold">Supplier</th>
                <th class="p-5 font-bold text-center">Item</th>
                <th class="p-5 font-bold text-center">Total</th>
                <th class="p-5 font-bold text-center">Status</th>
                <th class="p-5 font-bold text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($purchaseOrders as $po)
                @php
        $statusColor = match ($po->status) {
            'draft' => 'bg-gray-100 text-gray-600',
            'disetujui' => 'bg-blue-50 text-blue-600',
            'sebagian' => 'bg-yellow-50 text-yellow-600',
            'selesai' => 'bg-green-50 text-green-600',
            'dibatalkan' => 'bg-red-50 text-red-500',
            default => 'bg-gray-100 text-gray-600',
        };
                @endphp
                <tr class="hover:bg-gray-50/50 transition-all po-row"
                    data-po="{{ strtolower($po->po_number) }}"
                    data-supplier="{{ strtolower($po->supplier->name ?? '') }}"
                    data-status="{{ $po->status }}">
                    <td class="p-5">
                        <span class="font-mono text-sm font-bold text-indigo-600">{{ $po->po_number }}</span>
                    </td>
                    <td class="p-5 text-sm text-gray-600">
                        {{ \Carbon\Carbon::parse($po->order_date)->format('d M Y') }}
                    </td>
                    <td class="p-5">
                        <p class="font-bold text-gray-800 text-sm">{{ $po->supplier->name ?? '-' }}</p>
                        <p class="text-[10px] text-gray-400 font-mono">{{ $po->supplier->code ?? '' }}</p>
                    </td>
                    <td class="p-5 text-center">
                        <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-lg text-xs font-bold">
                            {{ $po->items->count() }} item
                        </span>
                    </td>
                    <td class="p-5 text-center font-bold text-gray-800 text-sm">
                        Rp {{ number_format($po->items->sum(fn($i) => $i->qty * $i->price), 0, ',', '.') }}
                    </td>
                    <td class="p-5 text-center">
                        <span class="px-3 py-1 rounded-lg text-[10px] font-bold uppercase {{ $statusColor }}">
                            {{ ucfirst($po->status) }}
                        </span>
                    </td>
                    <td class="p-5 text-center">
                        <div class="flex justify-center gap-1">

                            {{-- LIHAT DETAIL (semua status) --}}
                            <button onclick="lihatPO({{ json_encode($po->setRelation('items', $po->items->load('product'))) }})"
                                class="p-2 text-gray-400 hover:text-indigo-600 transition-all" title="Lihat Detail">
                                <i class="fa fa-eye text-xs"></i>
                            </button>

                            {{-- DRAFT: Edit, Setujui, Batalkan --}}
                            @if($po->status === 'draft')
                                <button onclick="editPO({{ json_encode($po->load('items.product')) }})"
                                    class="p-2 text-gray-400 hover:text-blue-500 transition-all" title="Edit">
                                    <i class="fa fa-edit text-xs"></i>
                                </button>
                                <form action="{{ route('po.approve', $po->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Setujui PO ini?')">
                                    @csrf @method('PUT')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-green-500 transition-all" title="Setujui">
                                        <i class="fa fa-check text-xs"></i>
                                    </button>
                                </form>
                                <form action="{{ route('po.cancel', $po->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Batalkan PO ini?')">
                                    @csrf @method('PUT')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-red-500 transition-all" title="Batalkan">
                                        <i class="fa fa-times text-xs"></i>
                                    </button>
                                </form>
                            @endif

                            {{-- DISETUJUI: Sebagian, Selesai, Batalkan --}}
                            @if($po->status === 'disetujui')
                                <form action="{{ route('po.sebagian', $po->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Tandai sebagian diterima?')">
                                    @csrf @method('PUT')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-yellow-500 transition-all" title="Sebagian Diterima">
                                        <i class="fa fa-inbox text-xs"></i>
                                    </button>
                                </form>
                                <form action="{{ route('po.selesai', $po->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Tandai PO selesai diterima?')">
                                    @csrf @method('PUT')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-green-600 transition-all" title="Selesai">
                                        <i class="fa fa-check-double text-xs"></i>
                                    </button>
                                </form>
                                <form action="{{ route('po.cancel', $po->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Batalkan PO ini?')">
                                    @csrf @method('PUT')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-red-500 transition-all" title="Batalkan">
                                        <i class="fa fa-times text-xs"></i>
                                    </button>
                                </form>
                            @endif

                            {{-- SEBAGIAN: Selesai saja --}}
                            @if($po->status === 'sebagian')
                                <form action="{{ route('po.selesai', $po->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Tandai PO selesai diterima?')">
                                    @csrf @method('PUT')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-green-600 transition-all" title="Selesai">
                                        <i class="fa fa-check-double text-xs"></i>
                                    </button>
                                </form>
                            @endif

                        {{-- DIBATALKAN: Hapus --}}
                        @if($po->status === 'dibatalkan')
                            <form action="{{ route('po.destroy', $po->id) }}" method="POST" class="inline"
                                onsubmit="return confirm('Hapus PO yang dibatalkan ini secara permanen?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 text-gray-400 hover:text-red-500 transition-all" title="Hapus">
                                    <i class="fa fa-trash text-xs"></i>
                                </button>
                            </form>
                        @endif

                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="py-20 text-center">
                        <div class="flex flex-col items-center opacity-30">
                            <i class="fa fa-file-invoice text-5xl text-gray-300 mb-3"></i>
                            <p class="text-gray-400 text-sm font-medium">Belum ada Purchase Order</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- MODAL BUAT PO --}}
<div id="modalPO" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center backdrop-blur-sm">
    <div class="bg-white w-full max-w-2xl p-8 rounded-3xl shadow-2xl overflow-y-auto max-h-[90vh]">
        <h3 class="font-bold text-xl text-gray-800 mb-6 flex items-center">
            <i class="fa fa-file-invoice text-indigo-500 mr-2"></i> Buat Purchase Order
        </h3>
        <form action="{{ route('po.store') }}" method="POST" id="formPO">
            @csrf
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Supplier</label>
                    <select name="supplier_id" required
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                        <option value="">-- Pilih Supplier --</option>
                        @foreach($suppliers as $s)
                            <option value="{{ $s->id }}">{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Tanggal Order</label>
                    <input type="date" name="order_date" value="{{ date('Y-m-d') }}" required
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Estimasi Tiba</label>
                    <input type="date" name="estimated_arrive"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Catatan</label>
                    <input type="text" name="notes" placeholder="Opsional"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                </div>
            </div>
            <div class="mb-4">
                <div class="flex justify-between items-center mb-3">
                    <label class="text-[10px] font-bold uppercase text-gray-400">Item Produk</label>
                    <button type="button" onclick="tambahBarisPO()"
                        class="text-indigo-600 text-xs font-bold hover:underline">+ Tambah Produk</button>
                </div>
                <div class="bg-gray-50 rounded-2xl overflow-hidden border border-gray-100">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="text-[10px] uppercase text-gray-400 border-b">
                                <th class="p-3">Produk</th>
                                <th class="p-3 text-center w-24">Qty</th>
                                <th class="p-3 text-center w-36">Harga</th>
                                <th class="p-3 text-center w-36">Subtotal</th>
                                <th class="p-3 w-8"></th>
                            </tr>
                        </thead>
                        <tbody id="poItemsBody">
                            <tr id="poEmptyRow">
                                <td colspan="5" class="p-6 text-center text-gray-400 text-xs italic">
                                    Klik "+ Tambah Produk" untuk menambahkan item
                                </td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr class="border-t">
                                <td colspan="3" class="p-3 text-right font-bold text-sm text-gray-600">Total:</td>
                                <td class="p-3 text-center font-black text-indigo-600" id="poTotalDisplay">Rp 0</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="flex space-x-3 pt-4">
                <button type="button" onclick="document.getElementById('modalPO').classList.add('hidden')"
                    class="flex-1 p-3.5 rounded-2xl font-bold bg-gray-50 text-gray-500 hover:bg-gray-100">Batal</button>
                <button type="submit"
                    class="flex-1 p-3.5 rounded-2xl font-bold bg-indigo-600 text-white shadow-lg hover:bg-indigo-700">Simpan PO</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT PO --}}
<div id="modalEditPO" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center backdrop-blur-sm">
    <div class="bg-white w-full max-w-2xl p-8 rounded-3xl shadow-2xl overflow-y-auto max-h-[90vh]">
        <h3 class="font-bold text-xl text-gray-800 mb-6 flex items-center">
            <i class="fa fa-edit text-indigo-500 mr-2"></i> Edit Purchase Order
        </h3>
        <form id="formEditPO" method="POST">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Supplier</label>
                    <select name="supplier_id" id="edit_po_supplier" required
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                        @foreach($suppliers as $s)
                            <option value="{{ $s->id }}">{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Tanggal Order</label>
                    <input type="date" name="order_date" id="edit_po_order_date" required
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Estimasi Tiba</label>
                    <input type="date" name="estimated_arrive" id="edit_po_estimated"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Catatan</label>
                    <input type="text" name="notes" id="edit_po_notes" placeholder="Opsional"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                </div>
            </div>
            <div class="mb-4">
                <div class="flex justify-between items-center mb-3">
                    <label class="text-[10px] font-bold uppercase text-gray-400">Item Produk</label>
                    <button type="button" onclick="tambahBarisEditPO(null)"
                        class="text-indigo-600 text-xs font-bold hover:underline">+ Tambah Produk</button>
                </div>
                <div class="bg-gray-50 rounded-2xl overflow-hidden border border-gray-100">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="text-[10px] uppercase text-gray-400 border-b">
                                <th class="p-3">Produk</th>
                                <th class="p-3 text-center w-24">Qty</th>
                                <th class="p-3 text-center w-36">Harga</th>
                                <th class="p-3 text-center w-36">Subtotal</th>
                                <th class="p-3 w-8"></th>
                            </tr>
                        </thead>
                        <tbody id="editPoItemsBody"></tbody>
                        <tfoot>
                            <tr class="border-t">
                                <td colspan="3" class="p-3 text-right font-bold text-sm text-gray-600">Total:</td>
                                <td class="p-3 text-center font-black text-indigo-600" id="editPoTotalDisplay">Rp 0</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="flex space-x-3 pt-4">
                <button type="button" onclick="document.getElementById('modalEditPO').classList.add('hidden')"
                    class="flex-1 p-3.5 rounded-2xl font-bold bg-gray-50 text-gray-500 hover:bg-gray-100">Batal</button>
                <button type="submit"
                    class="flex-1 p-3.5 rounded-2xl font-bold bg-indigo-600 text-white shadow-lg hover:bg-indigo-700">Update PO</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL DETAIL PO --}}
<div id="modalDetailPO" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center backdrop-blur-sm">
    <div class="bg-white w-full max-w-2xl p-8 rounded-3xl shadow-2xl overflow-y-auto max-h-[90vh]">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h3 class="font-bold text-xl text-gray-800" id="detail_po_number">-</h3>
                <p class="text-xs text-gray-400 mt-1" id="detail_po_date">-</p>
            </div>
            <span id="detail_po_status" class="px-3 py-1 rounded-lg text-xs font-bold uppercase"></span>
        </div>
        <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
            <div>
                <span class="text-gray-400">Supplier:</span>
                <span class="font-bold text-gray-800 ml-2" id="detail_po_supplier">-</span>
            </div>
            <div>
                <span class="text-gray-400">Dibuat oleh:</span>
                <span class="font-bold text-gray-800 ml-2" id="detail_po_creator">-</span>
            </div>
            <div>
                <span class="text-gray-400">Estimasi tiba:</span>
                <span class="font-bold text-gray-800 ml-2" id="detail_po_arrive">-</span>
            </div>
        </div>
        <div id="detail_po_notes" class="bg-gray-50 rounded-2xl p-4 mb-6 text-sm text-gray-500 italic hidden"></div>
        <table class="w-full text-left text-sm mb-6">
            <thead>
                <tr class="text-[10px] uppercase text-gray-400 border-b">
                    <th class="pb-3">Produk</th>
                    <th class="pb-3 text-center">Qty</th>
                    <th class="pb-3 text-center">Diterima</th>
                    <th class="pb-3 text-center">Harga</th>
                    <th class="pb-3 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody id="detail_po_items" class="divide-y divide-gray-50"></tbody>
            <tfoot>
                <tr class="border-t">
                    <td colspan="4" class="pt-4 text-right font-bold text-gray-600">Total</td>
                    <td class="pt-4 text-right font-black text-indigo-600 text-lg" id="detail_po_total">-</td>
                </tr>
            </tfoot>
        </table>
        <button onclick="document.getElementById('modalDetailPO').classList.add('hidden')"
            class="w-full p-3.5 rounded-2xl font-bold bg-gray-50 text-gray-500 hover:bg-gray-100">Tutup</button>
    </div>
</div>

@endif

{{-- ============================================================ --}}
{{-- HALAMAN: PENERIMAAN BARANG                                   --}}
{{-- ============================================================ --}}
@if($page == 'penerimaan')

<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Penerimaan Barang</h2>
        <p class="text-xs text-gray-500 font-medium">Terima barang dari Purchase Order</p>
    </div>
    <button onclick="document.getElementById('modalTerimaBarang').classList.remove('hidden')"
        class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl font-bold text-sm flex items-center shadow-lg hover:bg-indigo-700 transition-all">
        <i class="fa fa-dolly mr-2 text-xs"></i> Terima Barang
    </button>
</div>

{{-- Search --}}
<div class="bg-white p-3 rounded-2xl border border-gray-100 mb-6 flex items-center gap-3 shadow-sm">
    <div class="flex items-center flex-1 bg-gray-50 rounded-xl px-4 py-2 border border-gray-100">
        <i class="fa fa-search text-gray-300 mr-3 text-sm"></i>
        <input type="text" id="searchGR" placeholder="Cari nomor penerimaan atau PO..."
            class="w-full outline-none text-sm text-gray-600 bg-transparent" onkeyup="filterGR()">
    </div>
</div>

{{-- Tabel --}}
<div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100">
    <table class="w-full text-left">
        <thead>
            <tr class="text-[11px] text-gray-400 uppercase tracking-widest border-b bg-gray-50/50">
                <th class="p-5 font-bold">No. Penerimaan</th>
                <th class="p-5 font-bold">Tanggal</th>
                <th class="p-5 font-bold">No. PO</th>
                <th class="p-5 font-bold">Supplier</th>
                <th class="p-5 font-bold">Gudang</th>
                <th class="p-5 font-bold text-center">Item</th>
                <th class="p-5 font-bold">Diterima Oleh</th>
                <th class="p-5 font-bold text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($goodReceipts ?? collect() as $gr)
                <tr class="hover:bg-gray-50/50 transition-all gr-row"
                    data-number="{{ strtolower($gr->gr_number) }}"
                    data-po="{{ strtolower($gr->purchaseOrder->po_number ?? '') }}">
                    <td class="p-5">
                        <span class="font-mono text-sm font-bold text-indigo-600">{{ $gr->gr_number }}</span>
                    </td>
                    <td class="p-5 text-sm text-gray-600">
                        {{ \Carbon\Carbon::parse($gr->received_date)->format('d M Y') }}
                    </td>
                    <td class="p-5">
                        <span class="bg-indigo-50 text-indigo-600 px-3 py-1 rounded-lg text-xs font-bold font-mono">
                            {{ $gr->purchaseOrder->po_number ?? '-' }}
                        </span>
                    </td>
                    <td class="p-5">
                        <p class="font-bold text-gray-800 text-sm">{{ $gr->purchaseOrder->supplier->name ?? '-' }}</p>
                        <p class="text-[10px] text-gray-400 font-mono">{{ $gr->purchaseOrder->supplier->code ?? '' }}</p>
                    </td>
                    <td class="p-5">
                        <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-lg text-xs font-bold">
                            {{ $gr->warehouse->name ?? '-' }}
                        </span>
                    </td>
                    <td class="p-5 text-center">
                        <span class="bg-green-50 text-green-600 px-3 py-1 rounded-lg text-xs font-bold">
                            {{ $gr->items->count() }} item
                        </span>
                    </td>
                    <td class="p-5 text-sm text-gray-600">{{ $gr->received_by }}</td>
                    <td class="p-5 text-center">
                        <button onclick="lihatGR({{ $gr->id }})"
                            class="p-2 text-gray-400 hover:text-indigo-600 transition-all" title="Lihat Detail">
                            <i class="fa fa-eye text-xs"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="py-20 text-center">
                        <div class="flex flex-col items-center opacity-30">
                            <i class="fa fa-dolly text-5xl text-gray-300 mb-3"></i>
                            <p class="text-gray-400 text-sm font-medium">Belum ada penerimaan barang</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- MODAL TERIMA BARANG --}}
<div id="modalTerimaBarang" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center backdrop-blur-sm">
    <div class="bg-white w-full max-w-3xl p-8 rounded-3xl shadow-2xl overflow-y-auto max-h-[90vh]">
        <h3 class="font-bold text-xl text-gray-800 mb-6 flex items-center">
            <i class="fa fa-dolly text-indigo-500 mr-2"></i> Terima Barang
        </h3>
        <form action="{{ route('gr.store') }}" method="POST" id="formGR">
            @csrf
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div class="col-span-2">
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Purchase Order</label>
                    <select name="purchase_order_id" id="gr_po_select" required
                        onchange="loadItemsPO(this)"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                        <option value="">-- Pilih PO yang disetujui --</option>
                        @foreach($purchaseOrders->whereIn('status', ['disetujui', 'sebagian']) as $po)
                            <option value="{{ $po->id }}"
                                data-items="{{ json_encode($po->items->map(fn($i) => [
            'product_id' => $i->product_id,
            'product_name' => $i->product->name ?? '-',
            'product_sku' => $i->product->sku ?? '-',
            'qty' => $i->qty,
            'qty_received' => $i->qty_received,
            'sisa' => $i->qty - $i->qty_received,
        ])) }}">
                                {{ $po->po_number }} — {{ $po->supplier->name ?? '-' }}
                                ({{ ucfirst($po->status) }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Tanggal Terima</label>
                    <input type="date" name="received_date" value="{{ date('Y-m-d') }}" required
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Gudang Tujuan</label>
                    <select name="warehouse_id" required
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                        <option value="">-- Pilih Gudang --</option>
                        @foreach($warehouses as $wh)
                            <option value="{{ $wh->id }}">{{ $wh->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-span-2">
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Catatan (Opsional)</label>
                    <input type="text" name="notes" placeholder="Catatan penerimaan..."
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                </div>
            </div>

            {{-- Tabel Item --}}
            <div class="mb-4">
                <label class="text-[10px] font-bold uppercase text-gray-400 mb-3 block">Item Produk</label>
                <div class="bg-gray-50 rounded-2xl overflow-hidden border border-gray-100">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="text-[10px] uppercase text-gray-400 border-b border-gray-100">
                                <th class="p-3">Produk</th>
                                <th class="p-3 text-center">Qty PO</th>
                                <th class="p-3 text-center">Sudah Diterima</th>
                                <th class="p-3 text-center">Sisa</th>
                                <th class="p-3 text-center">Qty Terima Kali Ini</th>
                                <th class="p-3">Catatan</th>
                            </tr>
                        </thead>
                        <tbody id="grItemsBody">
                            <tr>
                                <td colspan="6" class="p-6 text-center text-gray-400 text-xs italic">
                                    Pilih PO terlebih dahulu untuk menampilkan item
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex space-x-3 pt-4">
                <button type="button"
                    onclick="document.getElementById('modalTerimaBarang').classList.add('hidden')"
                    class="flex-1 p-3.5 rounded-2xl font-bold bg-gray-50 text-gray-500 hover:bg-gray-100">
                    Batal
                </button>
                <button type="submit"
                    class="flex-1 p-3.5 rounded-2xl font-bold bg-indigo-600 text-white shadow-lg hover:bg-indigo-700">
                    Simpan Penerimaan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL DETAIL GR --}}
<div id="modalDetailGR" class="fixed inset-0 bg-black/40 hidden z-50 flex items-center justify-center backdrop-blur-sm">
    <div class="bg-white w-full max-w-lg rounded-3xl shadow-2xl overflow-hidden">
        {{-- Header --}}
        <div class="p-6 pb-4 flex justify-between items-start">
            <div>
                <h3 class="font-bold text-xl text-gray-800" id="detail_gr_number">-</h3>
                <p class="text-sm text-gray-400 mt-0.5" id="detail_gr_date">-</p>
            </div>
            <button onclick="document.getElementById('modalDetailGR').classList.add('hidden')"
                class="text-gray-300 hover:text-gray-500 transition-all mt-1">
                <i class="fa fa-times text-lg"></i>
            </button>
        </div>

        {{-- Info --}}
        <div class="px-6 pb-4 grid grid-cols-2 gap-y-3 text-sm">
            <div class="flex items-center gap-2">
                <span class="text-gray-400">No. PO:</span>
                <span class="font-bold text-gray-800" id="detail_gr_po">-</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-gray-400">Supplier:</span>
                <span class="font-bold text-gray-800" id="detail_gr_supplier">-</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-gray-400">Gudang:</span>
                <span class="font-bold text-gray-800" id="detail_gr_gudang">-</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-gray-400">Diterima oleh:</span>
                <span class="font-bold text-gray-800" id="detail_gr_by">-</span>
            </div>
        </div>

        {{-- Catatan --}}
        <div id="detail_gr_notes"
            class="mx-6 mb-4 bg-gray-50 rounded-2xl px-4 py-3 text-sm text-gray-500 hidden"></div>

        {{-- Divider --}}
        <div class="border-t border-gray-100"></div>

        {{-- Tabel Item --}}
        <div class="overflow-y-auto max-h-[300px]">
            <table class="w-full text-left">
                <thead class="sticky top-0 bg-white border-b border-gray-100">
                    <tr class="text-[11px] text-gray-500 uppercase">
                        <th class="px-6 py-3 font-bold">Produk</th>
                        <th class="px-6 py-3 font-bold text-right">Qty Diterima</th>
                    </tr>
                </thead>
                <tbody id="detail_gr_items" class="divide-y divide-gray-50"></tbody>
            </table>
        </div>

        {{-- Footer --}}
        <div class="p-6 pt-4 flex justify-end border-t border-gray-100">
            <button onclick="document.getElementById('modalDetailGR').classList.add('hidden')"
                class="px-6 py-2.5 rounded-xl font-bold text-sm bg-gray-100 text-gray-500 hover:bg-gray-200 transition-all">
                Tutup
            </button>
        </div>
    </div>
</div>

@endif

{{-- TAMPILAN: HUTANG SUPPLIER --}}
@if($page == 'hutang')

@php
    $today = now()->startOfDay();
    $sevenDays = now()->addDays(7)->startOfDay();
    $hutangList = $purchaseOrders->where('payment_status', '!=', 'lunas');
    $totalHutang = $purchaseOrders->sum(fn($po) => $po->total - $po->paid_amount);

    $jatuhTempo = $purchaseOrders->filter(
        fn($po) =>
        $po->payment_status !== 'lunas' &&
        $po->due_date &&
        \Carbon\Carbon::parse($po->due_date)->lt($today)
    )->count();

    $segeraJatuhTempo = $purchaseOrders->filter(
        fn($po) =>
        $po->payment_status !== 'lunas' &&
        $po->due_date &&
        \Carbon\Carbon::parse($po->due_date)->gte($today) &&
        \Carbon\Carbon::parse($po->due_date)->lte($sevenDays)
    )->count();
@endphp

{{-- NOTIFIKASI JATUH TEMPO --}}
@if($jatuhTempo > 0)
<div class="bg-red-50 border border-red-200 rounded-2xl p-4 mb-5 flex items-center gap-3">
    <div class="w-9 h-9 bg-red-100 rounded-xl flex items-center justify-center shrink-0">
        <i class="fa fa-exclamation-triangle text-red-500 text-sm"></i>
    </div>
    <div>
        <p class="font-bold text-red-700 text-sm">{{ $jatuhTempo }} hutang sudah jatuh tempo!</p>
        <p class="text-red-500 text-xs mt-0.5">Segera lakukan pembayaran untuk menghindari denda.</p>
    </div>
</div>
@endif

<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Hutang Supplier</h2>
        <p class="text-xs text-gray-500 font-medium">Kelola pembayaran hutang ke supplier</p>
    </div>
</div>

{{-- STATISTIK --}}
<div class="grid grid-cols-3 gap-4 mb-6">
    <div class="bg-white p-5 rounded-2xl border border-red-100 shadow-sm flex items-center gap-4">
        <div class="w-11 h-11 bg-red-50 rounded-xl flex items-center justify-center shrink-0">
            <i class="fa fa-credit-card text-red-500"></i>
        </div>
        <div>
            <p class="text-[11px] text-gray-400 font-bold uppercase tracking-widest">Total Hutang</p>
            <p class="text-xl font-black text-red-600">Rp {{ number_format($totalHutang, 0, ',', '.') }}</p>
        </div>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-orange-100 shadow-sm flex items-center gap-4">
        <div class="w-11 h-11 bg-orange-50 rounded-xl flex items-center justify-center shrink-0">
            <i class="fa fa-exclamation-triangle text-orange-500"></i>
        </div>
        <div>
            <p class="text-[11px] text-gray-400 font-bold uppercase tracking-widest">Jatuh Tempo</p>
            <p class="text-2xl font-black text-orange-500">{{ $jatuhTempo }}</p>
        </div>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-blue-100 shadow-sm flex items-center gap-4">
        <div class="w-11 h-11 bg-blue-50 rounded-xl flex items-center justify-center shrink-0">
            <i class="fa fa-clock text-blue-500"></i>
        </div>
        <div>
            <p class="text-[11px] text-gray-400 font-bold uppercase tracking-widest">Segera Jatuh Tempo</p>
            <p class="text-2xl font-black text-blue-500">{{ $segeraJatuhTempo }}</p>
        </div>
    </div>
</div>

{{-- SEARCH & FILTER --}}
<div class="bg-white p-3 rounded-2xl border border-gray-100 mb-6 flex items-center gap-3 shadow-sm">
    <div class="flex items-center flex-1 bg-gray-50 rounded-xl px-4 py-2 border border-gray-100">
        <i class="fa fa-search text-gray-300 mr-3 text-sm"></i>
        <input type="text" id="searchHutang" placeholder="Cari supplier atau no. PO..."
            class="w-full outline-none text-sm text-gray-600 bg-transparent"
            onkeyup="filterHutang()">
    </div>
    <div class="flex items-center bg-gray-50 rounded-xl px-4 py-2 border border-gray-100">
        <select id="filterStatusHutang" onchange="filterHutang()"
            class="outline-none text-sm text-gray-600 bg-transparent pr-2">
            <option value="">Semua Status</option>
            <option value="belum_bayar">Belum Bayar</option>
            <option value="sebagian">Sebagian</option>
            <option value="lunas">Lunas</option>
            <option value="jatuh_tempo">Jatuh Tempo</option>
        </select>
    </div>
</div>

{{-- TABEL HUTANG --}}
<div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100">
    <table class="w-full text-left">
        <thead>
            <tr class="text-[11px] text-gray-400 uppercase tracking-widest border-b bg-gray-50/50">
                <th class="p-5 font-bold">Supplier</th>
                <th class="p-5 font-bold">No. PO</th>
                <th class="p-5 font-bold text-right">Jumlah</th>
                <th class="p-5 font-bold text-right">Dibayar</th>
                <th class="p-5 font-bold text-right">Sisa</th>
                <th class="p-5 font-bold">Jatuh Tempo</th>
                <th class="p-5 font-bold text-center">Status</th>
                <th class="p-5 font-bold text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($purchaseOrders as $po)
                @php
        $sisa = $po->total - $po->paid_amount;
        $isJatuhTempo = $po->payment_status !== 'lunas' && $po->due_date && \Carbon\Carbon::parse($po->due_date)->lt($today);
        $isSegera = $po->payment_status !== 'lunas' && $po->due_date && \Carbon\Carbon::parse($po->due_date)->gte($today) && \Carbon\Carbon::parse($po->due_date)->lte($sevenDays);

        $statusConfig = [
            'belum_bayar' => ['bg-gray-100 text-gray-500', 'Belum Bayar'],
            'sebagian' => ['bg-yellow-50 text-yellow-600', 'Sebagian'],
            'lunas' => ['bg-green-50 text-green-600', 'Lunas'],
        ];
        [$sc, $sl] = $isJatuhTempo
            ? ['bg-red-50 text-red-500', 'Jatuh Tempo']
            : ($statusConfig[$po->payment_status] ?? ['bg-gray-100 text-gray-500', $po->payment_status]);

        $rowBg = $isJatuhTempo ? 'bg-red-50/20' : ($isSegera ? 'bg-orange-50/20' : '');
        $dataStatus = $isJatuhTempo ? 'jatuh_tempo' : $po->payment_status;
                @endphp
                <tr class="hover:bg-gray-50/50 transition-all hutang-row {{ $rowBg }}"
                    data-supplier="{{ strtolower($po->supplier->name ?? '') }}"
                    data-po="{{ strtolower($po->po_number) }}"
                    data-status="{{ $dataStatus }}">

                    <td class="p-5">
                        <p class="font-bold text-gray-800 text-sm">{{ $po->supplier->name ?? '-' }}</p>
                        <p class="text-[10px] text-gray-400">{{ $po->supplier->code ?? '' }}</p>
                    </td>
                    <td class="p-5">
                        <span class="bg-indigo-50 text-indigo-600 px-3 py-1 rounded-lg text-xs font-bold font-mono">
                            {{ $po->po_number }}
                        </span>
                    </td>
                    <td class="p-5 text-right text-sm font-medium text-gray-700">
                        Rp {{ number_format($po->total, 0, ',', '.') }}
                    </td>
                    <td class="p-5 text-right text-sm font-medium text-green-600">
                        Rp {{ number_format($po->paid_amount, 0, ',', '.') }}
                    </td>
                    <td class="p-5 text-right">
                        <span class="font-bold text-sm {{ $sisa > 0 ? 'text-red-500' : 'text-gray-400' }}">
                            Rp {{ number_format($sisa, 0, ',', '.') }}
                        </span>
                    </td>
                    <td class="p-5">
                        @if($po->due_date)
                            <p class="text-sm font-bold {{ $isJatuhTempo ? 'text-red-500' : ($isSegera ? 'text-orange-500' : 'text-gray-700') }}">
                                {{ \Carbon\Carbon::parse($po->due_date)->format('d M Y') }}
                            </p>
                            @if($isJatuhTempo)
                                <p class="text-[10px] text-red-400">{{ \Carbon\Carbon::parse($po->due_date)->diffForHumans() }}</p>
                            @elseif($isSegera)
                                <p class="text-[10px] text-orange-400">{{ \Carbon\Carbon::parse($po->due_date)->diffForHumans() }}</p>
                            @endif
                        @else
                            <button onclick="setJatuhTempo({{ $po->id }})"
                                class="text-xs text-indigo-400 hover:text-indigo-600 underline">Set tanggal</button>
                        @endif
                    </td>
                    <td class="p-5 text-center">
                        <span class="px-3 py-1 rounded-lg text-[10px] font-bold uppercase {{ $sc }}">
                            {{ $sl }}
                        </span>
                    </td>
                    <td class="p-5">
                        <div class="flex justify-center gap-2">
                            <button onclick="lihatDetailHutang({{ $po->id }})"
                                class="p-2 text-gray-400 hover:text-indigo-600 transition-all" title="Detail">
                                <i class="fa fa-eye text-xs"></i>
                            </button>
                            @if($po->payment_status !== 'lunas')
                                <button onclick="bayarHutang({{ $po->id }}, '{{ $po->po_number }}', {{ $sisa }})"
                                    class="p-2 text-gray-400 hover:text-green-600 transition-all" title="Bayar">
                                    <i class="fa fa-money-bill-wave text-xs"></i>
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="py-20 text-center">
                        <div class="flex flex-col items-center opacity-30">
                            <i class="fa fa-file-invoice-dollar text-5xl text-gray-300 mb-3"></i>
                            <p class="text-gray-400 text-sm font-medium">Belum ada hutang supplier</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- MODAL BAYAR HUTANG --}}
<div id="modalBayarHutang" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center backdrop-blur-sm">
    <div class="bg-white w-full max-w-md p-8 rounded-3xl shadow-2xl">
        <h3 class="font-bold text-xl text-gray-800 mb-1">Catat Pembayaran</h3>
        <p id="bayarPoNumber" class="text-xs text-gray-400 font-mono mb-6"></p>

        <form id="formBayarHutang" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Sisa Hutang</label>
                    <div class="w-full bg-red-50 border border-red-100 p-3 rounded-2xl mt-1">
                        <p id="bayarSisaHutang" class="font-black text-red-500 text-lg"></p>
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Jumlah Bayar (Rp)</label>
                    <input type="number" name="amount" id="bayarAmount" min="1" placeholder="0"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1" required>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Tanggal Bayar</label>
                        <input type="date" name="payment_date" value="{{ date('Y-m-d') }}"
                            class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1" required>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Metode</label>
                        <select name="method"
                            class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                            <option value="transfer">Transfer</option>
                            <option value="cash">Cash</option>
                            <option value="cek">Cek/Giro</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">No. Referensi (Opsional)</label>
                    <input type="text" name="reference" placeholder="No. bukti transfer / kuitansi"
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Catatan (Opsional)</label>
                    <input type="text" name="note" placeholder="Keterangan tambahan..."
                        class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1">
                </div>
            </div>
            <div class="flex space-x-3 pt-5">
                <button type="button"
                    onclick="document.getElementById('modalBayarHutang').classList.add('hidden')"
                    class="flex-1 p-3.5 rounded-2xl font-bold bg-gray-50 text-gray-500 hover:bg-gray-100">
                    Batal
                </button>
                <button type="submit"
                    class="flex-1 p-3.5 rounded-2xl font-bold bg-green-600 text-white shadow-lg hover:bg-green-700">
                    Simpan Pembayaran
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL SET JATUH TEMPO --}}
<div id="modalSetDueDate" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center backdrop-blur-sm">
    <div class="bg-white w-full max-w-sm p-8 rounded-3xl shadow-2xl">
        <h3 class="font-bold text-xl text-gray-800 mb-6">Set Jatuh Tempo</h3>
        <form id="formSetDueDate" method="POST">
            @csrf @method('PUT')
            <div>
                <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Tanggal Jatuh Tempo</label>
                <input type="date" name="due_date"
                    class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1" required>
            </div>
            <div class="flex space-x-3 pt-5">
                <button type="button"
                    onclick="document.getElementById('modalSetDueDate').classList.add('hidden')"
                    class="flex-1 p-3.5 rounded-2xl font-bold bg-gray-50 text-gray-500">Batal</button>
                <button type="submit"
                    class="flex-1 p-3.5 rounded-2xl font-bold bg-indigo-600 text-white">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL DETAIL HUTANG --}}
<div id="modalDetailHutang" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center backdrop-blur-sm">
    <div class="bg-white w-full max-w-2xl rounded-3xl shadow-2xl overflow-hidden max-h-[90vh] flex flex-col">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center shrink-0">
            <div>
                <h3 class="font-bold text-xl text-gray-800">Detail Hutang</h3>
                <p id="detailHutangPO" class="text-xs text-gray-400 font-mono mt-1"></p>
            </div>
            <button onclick="document.getElementById('modalDetailHutang').classList.add('hidden')"
                class="text-gray-300 hover:text-gray-500"><i class="fa fa-times text-xl"></i></button>
        </div>
        <div id="detailHutangContent" class="overflow-y-auto flex-1 p-6">
            <div class="py-10 text-center text-gray-300"><i class="fa fa-spinner fa-spin mr-2"></i> Memuat...</div>
        </div>
    </div>
</div>

@endif

{{-- ============================================================ --}}
{{-- HALAMAN: KASIR / POS --}}
{{-- ============================================================ --}}
@if($page == 'pos')

    <div class="flex gap-6 h-[calc(100vh-120px)]">

        {{-- ─── PANEL KIRI: PRODUK ──────────────────────────────── --}}
        <div class="flex-1 flex flex-col bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            {{-- Header --}}
            <div class="p-5 border-b border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Kasir</h2>
                    </div>
                    <span class="text-sm text-gray-400">{{ now()->format('d M Y') }}</span>
                </div>

                {{-- Search --}}
                <div class="flex items-center bg-gray-50 rounded-xl px-4 py-2.5 border border-gray-100 mb-3">
                    <i class="fa fa-search text-gray-300 mr-3 text-sm"></i>
                    <input type="text" id="kasirSearch" placeholder="Cari produk atau barcode..."
                        class="w-full outline-none text-sm text-gray-600 bg-transparent" oninput="filterKasirItems()">
                </div>

                {{-- Tab Barang / Jasa --}}
                <div class="flex bg-gray-100 rounded-xl p-1 gap-1">
                    <button onclick="switchTab('barang')" id="tabBarang"
                        class="flex-1 py-2 px-4 rounded-lg text-sm font-bold transition-all bg-indigo-600 text-white">
                        <i class="fa fa-box mr-1 text-xs"></i> Barang
                    </button>
                    <button onclick="switchTab('jasa')" id="tabJasa"
                        class="flex-1 py-2 px-4 rounded-lg text-sm font-bold transition-all text-gray-500 hover:text-gray-700">
                        <i class="fa fa-wrench mr-1 text-xs"></i> Jasa
                    </button>
                </div>
            </div>

            {{-- Grid produk --}}
            <div class="flex-1 overflow-y-auto p-4">

                {{-- BARANG GRID --}}
                <div id="gridBarang" class="grid grid-cols-4 gap-3">
                    @forelse($products->where('stock', '>', 0) as $product)
                        <div class="kasir-item barang-item border-2 border-transparent bg-gray-50 rounded-2xl p-3 cursor-pointer hover:border-indigo-400 hover:bg-indigo-50/50 transition-all select-none"
                            data-id="{{ $product->id }}" data-name="{{ $product->name }}" data-sku="{{ $product->sku }}"
                            data-price="{{ $product->selling_price ?? 0 }}" data-stock="{{ $product->stock }}"
                            data-type="product" onclick="addToCart(this)">
                            <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center mx-auto mb-2">
                                <i class="fa fa-box text-indigo-400 text-sm"></i>
                            </div>
                            <p class="text-xs font-bold text-gray-800 text-center leading-tight mb-1 line-clamp-2">
                                {{ $product->name }}</p>
                            <p class="text-[10px] text-gray-400 text-center font-mono">{{ $product->sku }}</p>
                            <p class="text-xs font-black text-indigo-600 text-center mt-1">Rp
                                {{ number_format($product->selling_price ?? 0, 0, ',', '.') }}</p>
                            <p class="text-[10px] text-gray-400 text-center">Stok: {{ $product->stock }}</p>
                        </div>
                    @empty
                        <div class="col-span-4 py-16 text-center opacity-30">
                            <i class="fa fa-box text-5xl text-gray-300 mb-2"></i>
                            <p class="text-gray-400 text-sm">Tidak ada produk tersedia</p>
                        </div>
                    @endforelse
                </div>

                {{-- JASA GRID --}}
                <div id="gridJasa" class="grid grid-cols-4 gap-3 hidden">
                    @forelse($services->where('status', 'aktif') as $service)
                        <div class="kasir-item jasa-item border-2 border-transparent bg-gray-50 rounded-2xl p-3 cursor-pointer hover:border-green-400 hover:bg-green-50/50 transition-all select-none"
                            data-id="{{ $service->id }}" data-name="{{ $service->name }}" data-sku="{{ $service->sku ?? '' }}"
                            data-price="{{ $service->selling_price ?? 0 }}" data-stock="999" data-type="service"
                            onclick="addToCart(this)">
                            <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center mx-auto mb-2">
                                <i class="fa fa-wrench text-green-500 text-sm"></i>
                            </div>
                            <p class="text-xs font-bold text-gray-800 text-center leading-tight mb-1 line-clamp-2">
                                {{ $service->name }}</p>
                            <p class="text-[10px] text-gray-400 text-center font-mono">{{ $service->sku ?? '-' }}</p>
                            <p class="text-xs font-black text-green-600 text-center mt-1">Rp
                                {{ number_format($service->selling_price ?? 0, 0, ',', '.') }}</p>
                            <p class="text-[10px] text-gray-400 text-center">Jasa</p>
                        </div>
                    @empty
                        <div class="col-span-4 py-16 text-center opacity-30">
                            <i class="fa fa-wrench text-5xl text-gray-300 mb-2"></i>
                            <p class="text-gray-400 text-sm">Tidak ada jasa aktif</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- ─── PANEL KANAN: KERANJANG ───────────────────────────── --}}
        <div class="w-80 flex flex-col bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            {{-- Header keranjang --}}
            <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i class="fa fa-shopping-cart text-indigo-500"></i>
                    <span class="font-bold text-gray-800">Keranjang</span>
                    <span id="cartCount"
                        class="bg-indigo-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">0</span>
                </div>
                <button onclick="clearCart()" class="text-gray-300 hover:text-red-400 text-xs font-bold transition-all">
                    Kosongkan
                </button>
            </div>

            {{-- List item keranjang --}}
            <div class="flex-1 overflow-y-auto" id="cartItems">
                {{-- State kosong --}}
                <div id="cartEmpty" class="flex flex-col items-center justify-center h-full py-10 opacity-40">
                    <i class="fa fa-shopping-cart text-5xl text-gray-300 mb-3"></i>
                    <p class="text-gray-400 text-sm font-medium">Keranjang kosong</p>
                    <p class="text-gray-400 text-xs">Klik produk untuk menambahkan</p>
                </div>
                <div id="cartList" class="divide-y divide-gray-50 hidden"></div>
            </div>

            {{-- Summary & Checkout --}}
            <div class="p-4 border-t border-gray-100 bg-gray-50/50">
                {{-- Subtotal --}}
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-gray-500">Subtotal</span>
                    <span id="summarySubtotal" class="font-bold text-gray-800">Rp 0</span>
                </div>

                {{-- Diskon --}}
                <div class="flex items-center justify-between text-sm mb-3">
                    <span class="text-gray-500">Diskon</span>
                    <input type="number" id="discountInput" min="0" value="0"
                        class="w-28 text-right text-sm font-bold text-gray-800 bg-white border border-gray-200 rounded-xl px-3 py-1 outline-none"
                        oninput="updateSummary()">
                </div>

                {{-- Total --}}
                <div class="flex justify-between items-center mb-3 bg-indigo-600 rounded-xl px-4 py-3">
                    <span class="text-white text-sm font-bold">Total</span>
                    <span id="summaryTotal" class="text-white text-lg font-black">Rp 0</span>
                </div>

                {{-- Tombol bayar --}}
                <button onclick="openPayModal()"
                    class="w-full py-3 rounded-xl font-bold text-sm bg-indigo-600 text-white hover:bg-indigo-700 shadow-lg transition-all">
                    <i class="fa fa-cash-register mr-2"></i> Proses Pembayaran
                </button>
            </div>
        </div>
    </div>

    {{-- ─── MODAL BAYAR ─────────────────────────────────────────── --}}
    <div id="modalBayar" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center backdrop-blur-sm">
        <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden">
            <div class="p-6 pb-4">
                <h3 class="font-bold text-xl text-gray-800 mb-1">Proses Pembayaran</h3>
                <p class="text-sm text-gray-400 mb-5">Konfirmasi dan selesaikan transaksi</p>

                <form action="{{ route('kasir.store') }}" method="POST" id="formKasir">
                    @csrf
                    <div id="hiddenCartItems"></div>

                    {{-- Total ringkasan --}}
                    <div class="bg-indigo-50 rounded-2xl p-4 mb-4">
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-500">Subtotal</span>
                            <span id="modalSubtotal" class="font-bold">Rp 0</span>
                        </div>
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-gray-500">Diskon</span>
                            <span id="modalDiskon" class="font-bold text-red-500">- Rp 0</span>
                        </div>
                        <div class="flex justify-between text-base font-black border-t border-indigo-200 pt-2">
                            <span class="text-indigo-700">Total Bayar</span>
                            <span id="modalTotal" class="text-indigo-700">Rp 0</span>
                        </div>
                        <input type="hidden" name="subtotal" id="hiddenSubtotal">
                        <input type="hidden" name="discount" id="hiddenDiscount">
                        <input type="hidden" name="total" id="hiddenTotal">
                    </div>

                    {{-- Metode Pembayaran --}}
                    <div class="mb-4">
                        <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Metode Pembayaran</label>
                        <select name="payment_method"
                            class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none mt-1">
                            <option value="tunai">💵 Tunai</option>
                            <option value="transfer">🏦 Transfer Bank</option>
                            <option value="qris">📱 QRIS</option>
                            <option value="debit">💳 Kartu Debit</option>
                        </select>
                    </div>

                    {{-- Jumlah Bayar --}}
                    <div class="mb-4">
                        <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Jumlah Dibayar</label>
                        <input type="number" name="paid_amount" id="paidInput" min="0" placeholder="0"
                            oninput="hitungKembalian()"
                            class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 mt-1 text-lg font-bold">
                    </div>

                    {{-- Kembalian --}}
                    <div class="bg-green-50 rounded-2xl p-4 mb-5 flex justify-between items-center">
                        <span class="text-green-700 font-bold text-sm">Kembalian</span>
                        <span id="kembalianDisplay" class="text-green-700 font-black text-lg">Rp 0</span>
                    </div>

                    {{-- Catatan --}}
                    <div class="mb-4">
                        <label class="text-[10px] font-bold uppercase text-gray-400 ml-1">Catatan (Opsional)</label>
                        <input type="text" name="notes" placeholder="Catatan transaksi..."
                            class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none mt-1">
                    </div>

                    <div class="flex gap-3">
                        <button type="button" onclick="document.getElementById('modalBayar').classList.add('hidden')"
                            class="flex-1 p-3.5 rounded-2xl font-bold bg-gray-50 text-gray-500 hover:bg-gray-100">
                            Batal
                        </button>
                        <button type="submit"
                            class="flex-1 p-3.5 rounded-2xl font-bold bg-indigo-600 text-white shadow-lg hover:bg-indigo-700">
                            <i class="fa fa-check mr-1"></i> Selesaikan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endif

{{-- ============================================================ --}}
{{-- HALAMAN: RIWAYAT TRANSAKSI --}}
{{-- ============================================================ --}}
@if($page == 'riwayat')

    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Riwayat Transaksi</h2>
            <p class="text-xs text-gray-500 font-medium">Semua transaksi penjualan</p>
        </div>
    </div>

    {{-- Search --}}
    <div class="bg-white p-3 rounded-2xl border border-gray-100 mb-6 flex items-center gap-3 shadow-sm">
        <div class="flex items-center flex-1 bg-gray-50 rounded-xl px-4 py-2 border border-gray-100">
            <i class="fa fa-search text-gray-300 mr-3 text-sm"></i>
            <input type="text" id="searchTrx" placeholder="Cari nomor invoice..."
                class="w-full outline-none text-sm text-gray-600 bg-transparent" onkeyup="filterTrx()">
        </div>
    </div>

    {{-- Tabel --}}
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100">
        <table class="w-full text-left">
            <thead>
                <tr class="text-[11px] text-gray-400 uppercase tracking-widest border-b bg-gray-50/50">
                    <th class="p-5 font-bold">Invoice</th>
                    <th class="p-5 font-bold">Tanggal</th>
                    <th class="p-5 font-bold">Kasir</th>
                    <th class="p-5 font-bold text-center">Item</th>
                    <th class="p-5 font-bold">Metode</th>
                    <th class="p-5 font-bold text-right">Total</th>
                    <th class="p-5 font-bold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($transactions ?? collect() as $trx)
                    <tr class="hover:bg-gray-50/50 transition-all trx-row"
                        data-invoice="{{ strtolower($trx->invoice_number) }}">
                        <td class="p-5">
                            <span class="font-mono text-sm font-bold text-indigo-600">{{ $trx->invoice_number }}</span>
                        </td>
                        <td class="p-5 text-sm text-gray-600">
                            {{ $trx->created_at->format('d M Y H:i') }}
                        </td>
                        <td class="p-5 text-sm text-gray-600">{{ $trx->cashier ?? '-' }}</td>
                        <td class="p-5 text-center">
                            <span class="bg-indigo-50 text-indigo-600 px-3 py-1 rounded-lg text-xs font-bold">
                                {{ $trx->items->count() }} item
                            </span>
                        </td>
                        <td class="p-5">
                            <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-lg text-xs font-bold capitalize">
                                {{ $trx->payment_method }}
                            </span>
                        </td>
                        <td class="p-5 text-right font-bold text-gray-800">
                            Rp {{ number_format($trx->total, 0, ',', '.') }}
                        </td>
                        <td class="p-5 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button onclick="lihatTrx({{ $trx->id }})"
                                    class="p-2 text-gray-400 hover:text-indigo-600 transition-all" title="Lihat Detail">
                                    <i class="fa fa-eye text-xs"></i>
                                </button>
                                <a href="{{ route('kasir.print', $trx->id) }}" target="_blank"
                                    class="p-2 text-gray-400 hover:text-green-600 transition-all" title="Cetak Invoice">
                                    <i class="fa fa-print text-xs"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-20 text-center">
                            <div class="flex flex-col items-center opacity-30">
                                <i class="fa fa-receipt text-5xl text-gray-300 mb-3"></i>
                                <p class="text-gray-400 text-sm font-medium">Belum ada transaksi</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Modal Detail Transaksi --}}
    <div id="modalDetailTrx"
        class="fixed inset-0 bg-black/40 hidden z-50 flex items-center justify-center backdrop-blur-sm">
        <div class="bg-white w-full max-w-lg rounded-3xl shadow-2xl overflow-hidden">
            <div class="p-6 pb-4 flex justify-between items-start">
                <div>
                    <h3 class="font-bold text-xl text-gray-800" id="detail_trx_invoice">-</h3>
                    <p class="text-sm text-gray-400 mt-0.5" id="detail_trx_date">-</p>
                </div>
                <button onclick="document.getElementById('modalDetailTrx').classList.add('hidden')"
                    class="text-gray-300 hover:text-gray-500 mt-1">
                    <i class="fa fa-times text-lg"></i>
                </button>
            </div>
            <div class="px-6 pb-4 grid grid-cols-2 gap-y-2 text-sm">
                <div class="flex items-center gap-2">
                    <span class="text-gray-400">Kasir:</span>
                    <span class="font-bold text-gray-800" id="detail_trx_kasir">-</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-gray-400">Metode:</span>
                    <span class="font-bold text-gray-800 capitalize" id="detail_trx_method">-</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-gray-400">Subtotal:</span>
                    <span class="font-bold text-gray-800" id="detail_trx_subtotal">-</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-gray-400">Diskon:</span>
                    <span class="font-bold text-red-500" id="detail_trx_diskon">-</span>
                </div>
                <div class="col-span-2 flex items-center gap-2">
                    <span class="text-gray-400">Total:</span>
                    <span class="font-black text-indigo-600 text-lg" id="detail_trx_total">-</span>
                </div>
            </div>
            <div class="border-t border-gray-100"></div>
            <div class="overflow-y-auto max-h-[280px]">
                <table class="w-full text-left">
                    <thead class="sticky top-0 bg-white border-b border-gray-100">
                        <tr class="text-[11px] text-gray-500 uppercase">
                            <th class="px-6 py-3 font-bold">Item</th>
                            <th class="px-6 py-3 font-bold text-center">Qty</th>
                            <th class="px-6 py-3 font-bold text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody id="detail_trx_items" class="divide-y divide-gray-50"></tbody>
                </table>
            </div>
            <div class="p-6 pt-4 flex justify-end border-t border-gray-100">
                <button onclick="document.getElementById('modalDetailTrx').classList.add('hidden')"
                    class="px-6 py-2.5 rounded-xl font-bold text-sm bg-gray-100 text-gray-500 hover:bg-gray-200">
                    Tutup
                </button>
            </div>
        </div>
    </div>

@endif

{{-- ============================================================ --}}
{{-- HALAMAN: SLIP BAGI HASIL Teknisi --}}
{{-- Tambahkan di dashboard.blade.php sebelum penutup 



</main> --}}
{{-- @include('slip_bagi_hasil') --}}
{{-- ============================================================ --}}
@if($page == 'bagi_hasil')

    {{-- HEADER --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Slip Bagi Hasil Teknisi</h2>
            <p class="text-xs text-gray-400 mt-0.5 font-medium">Kelola dan cetak slip bagi hasil untuk Teknisi</p>
        </div>
        <div class="flex gap-3">
            <button onclick="exportBagiHasil()"
                class="flex items-center gap-2 bg-white border border-gray-200 text-gray-600 text-sm font-bold px-4 py-2.5 rounded-xl hover:bg-gray-50 transition-all">
                <i class="fa fa-download text-xs"></i> Export
            </button>
            <button onclick="document.getElementById('modalBuatSlip').classList.remove('hidden')"
                class="flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold px-5 py-2.5 rounded-xl transition-all shadow-lg shadow-indigo-100">
                <i class="fa fa-plus text-xs"></i> Buat Slip
            </button>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-gray-100 p-5 flex items-center gap-4 shadow-sm">
            <div class="w-11 h-11 bg-indigo-50 text-indigo-500 rounded-xl flex items-center justify-center shrink-0">
                <i class="fa fa-file-alt text-lg"></i>
            </div>
            <div>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Total Slip</p>
                <p class="text-2xl font-black text-gray-800">{{ $slips->count() }}</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-5 flex items-center gap-4 shadow-sm">
            <div class="w-11 h-11 bg-green-50 text-green-500 rounded-xl flex items-center justify-center shrink-0">
                <i class="fa fa-money-bill-wave text-lg"></i>
            </div>
            <div>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Total Bagi Hasil</p>
                <p class="text-xl font-black text-gray-800">Rp
                    {{ number_format($slips->sum('total_bagi_hasil'), 0, ',', '.') }}</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-5 flex items-center gap-4 shadow-sm">
            <div class="w-11 h-11 bg-blue-50 text-blue-500 rounded-xl flex items-center justify-center shrink-0">
                <i class="fa fa-clock text-lg"></i>
            </div>
            <div>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Total Bonus Lembur</p>
                <p class="text-xl font-black text-gray-800">Rp {{ number_format($slips->sum('bonus_lembur'), 0, ',', '.') }}
                </p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-5 flex items-center gap-4 shadow-sm">
            <div class="w-11 h-11 bg-red-50 text-red-400 rounded-xl flex items-center justify-center shrink-0">
                <i class="fa fa-minus-circle text-lg"></i>
            </div>
            <div>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Total Potongan Bahan</p>
                <p class="text-xl font-black text-gray-800">Rp
                    {{ number_format($slips->sum('potongan_bahan'), 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    {{-- FILTER & SEARCH --}}
    <div class="bg-white p-4 rounded-2xl border border-gray-100 mb-6 flex flex-wrap items-center gap-3 shadow-sm">
        <div class="flex items-center flex-1 min-w-[200px] bg-gray-50 rounded-xl px-4 py-2.5 border border-gray-100">
            <i class="fa fa-search text-gray-300 mr-3 text-sm"></i>
            <input type="text" id="searchSlip" placeholder="Cari Teknisi, invoice, atau jasa..."
                class="w-full outline-none text-sm text-gray-600 bg-transparent" onkeyup="filterSlip()">
        </div>
        <div class="flex items-center bg-gray-50 rounded-xl px-4 py-2.5 border border-gray-100">
            <select id="filterTeknisiSlip" onchange="filterSlip()"
                class="outline-none text-sm text-gray-600 bg-transparent pr-2">
                <option value="">Semua Teknisi</option>
                @foreach($mechanics as $mek)
                    <option value="{{ $mek->id }}">{{ $mek->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-center bg-gray-50 rounded-xl px-4 py-2.5 border border-gray-100 gap-2">
            <label class="text-[10px] text-gray-400 font-bold uppercase shrink-0">Dari</label>
            <input type="date" id="filterDari" onchange="filterSlip()"
                class="outline-none text-sm text-gray-600 bg-transparent">
        </div>
        <div class="flex items-center bg-gray-50 rounded-xl px-4 py-2.5 border border-gray-100 gap-2">
            <label class="text-[10px] text-gray-400 font-bold uppercase shrink-0">Sampai</label>
            <input type="date" id="filterSampai" onchange="filterSlip()"
                class="outline-none text-sm text-gray-600 bg-transparent">
        </div>
        <div class="flex items-center bg-gray-50 rounded-xl px-4 py-2.5 border border-gray-100">
            <select id="filterStatusSlip" onchange="filterSlip()"
                class="outline-none text-sm text-gray-600 bg-transparent pr-2">
                <option value="">Semua Status</option>
                <option value="pending">Pending</option>
                <option value="dibayar">Dibayar</option>
            </select>
        </div>
    </div>

    {{-- TABEL SLIP --}}
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100">
        <table class="w-full text-left">
            <thead>
                <tr class="text-[11px] text-gray-400 uppercase tracking-widest border-b border-gray-50 bg-gray-50/50">
                    <th class="px-5 py-4 font-bold">Teknisi</th>
                    <th class="px-5 py-4 font-bold">Invoice / Jasa</th>
                    <th class="px-5 py-4 font-bold text-right">Harga Jasa</th>
                    <th class="px-5 py-4 font-bold text-center">%</th>
                    <th class="px-5 py-4 font-bold text-right">Bonus</th>
                    <th class="px-5 py-4 font-bold text-right">Potongan</th>
                    <th class="px-5 py-4 font-bold text-right">Total Bagi Hasil</th>
                    <th class="px-5 py-4 font-bold text-center">Status</th>
                    <th class="px-5 py-4 font-bold text-center">Tanggal</th>
                    <th class="px-5 py-4 font-bold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50" id="slipTableBody">
                @forelse($slips as $slip)
                    <tr class="hover:bg-gray-50/50 transition-all slip-row" data-Teknisi="{{ $slip->mechanic_id }}"
                        data-nama="{{ strtolower($slip->mechanic->name ?? '') }}"
                        data-invoice="{{ strtolower($slip->invoice_number ?? '') }}"
                        data-jasa="{{ strtolower($slip->service_name ?? '') }}" data-status="{{ $slip->status }}"
                        data-tanggal="{{ $slip->tanggal ?? $slip->created_at->format('Y-m-d') }}">

                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-black text-sm uppercase shrink-0">
                                    {{ substr($slip->mechanic->name ?? '?', 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-bold text-gray-800 text-sm">{{ $slip->mechanic->name ?? '-' }}</p>
                                    <p class="text-[10px] text-gray-400">{{ $slip->mechanic->type ?? '' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <p class="font-mono text-xs text-indigo-600 font-bold">{{ $slip->invoice_number ?? '-' }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $slip->service_name ?? '-' }}</p>
                        </td>
                        <td class="px-5 py-4 text-right text-sm font-medium text-gray-700">
                            Rp {{ number_format($slip->harga_jasa, 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-4 text-center">
                            @if($slip->persentase)
                                <span class="bg-indigo-50 text-indigo-600 px-2 py-1 rounded-lg text-xs font-black">
                                    {{ $slip->persentase }}%
                                </span>
                            @else
                                <span class="text-gray-300 text-xs">-</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right text-sm font-medium text-green-600">
                            @if($slip->bonus_lembur > 0)
                                +Rp {{ number_format($slip->bonus_lembur, 0, ',', '.') }}
                            @else
                                <span class="text-gray-300">-</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right text-sm font-medium text-red-500">
                            @if($slip->potongan_bahan > 0)
                                -Rp {{ number_format($slip->potongan_bahan, 0, ',', '.') }}
                            @else
                                <span class="text-gray-300">-</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right">
                            <span class="font-black text-gray-800 text-sm">
                                Rp {{ number_format($slip->total_bagi_hasil, 0, ',', '.') }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-center">
                            <span
                                class="px-3 py-1 rounded-lg text-[10px] font-bold uppercase
                                    {{ $slip->status === 'dibayar' ? 'bg-green-50 text-green-600' : 'bg-yellow-50 text-yellow-600' }}">
                                {{ ucfirst($slip->status) }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-center text-xs text-gray-500">
                            {{ \Carbon\Carbon::parse($slip->tanggal ?? $slip->created_at)->format('d M Y') }}
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-center gap-1">
                                <button onclick="cetakSlip({{ $slip->id }})"
                                    class="p-2 text-gray-400 hover:text-indigo-600 transition-all" title="Cetak Slip">
                                    <i class="fa fa-print text-xs"></i>
                                </button>
                                <button onclick="editSlip({{ json_encode($slip) }})"
                                    class="p-2 text-gray-400 hover:text-blue-500 transition-all" title="Edit">
                                    <i class="fa fa-edit text-xs"></i>
                                </button>
                                @if($slip->status === 'pending')
                                    <form action="{{ route('bagi_hasil.bayar', $slip->id) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Tandai slip ini sudah dibayar?')">
                                        @csrf @method('PUT')
                                        <button type="submit" class="p-2 text-gray-400 hover:text-green-500 transition-all"
                                            title="Tandai Dibayar">
                                            <i class="fa fa-check text-xs"></i>
                                        </button>
                                    </form>
                                @endif
                                <form action="{{ route('bagi_hasil.destroy', $slip->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Hapus slip ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-red-500 transition-all"
                                        title="Hapus">
                                        <i class="fa fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="py-24 text-center">
                            <div class="flex flex-col items-center opacity-30">
                                <i class="fa fa-file-invoice-dollar text-6xl text-gray-300 mb-4"></i>
                                <p class="text-gray-400 text-sm font-bold uppercase tracking-widest">Belum ada slip bagi hasil
                                </p>
                                <p class="text-gray-400 text-xs mt-1 italic">Slip akan muncul setelah persentase bagi hasil
                                    diisi pada pekerjaan jasa</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- ============================================================ --}}
    {{-- MODAL: BUAT SLIP BAGI HASIL --}}
    {{-- ============================================================ --}}
    <div id="modalBuatSlip" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center backdrop-blur-sm">
        <div class="bg-white w-full max-w-2xl rounded-3xl shadow-2xl overflow-hidden max-h-[90vh] flex flex-col">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center shrink-0">
                <div>
                    <h3 class="font-bold text-xl text-gray-800">Buat Slip Bagi Hasil</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Isi data bagi hasil untuk Teknisi</p>
                </div>
                <button onclick="document.getElementById('modalBuatSlip').classList.add('hidden')"
                    class="text-gray-300 hover:text-gray-500 transition-all">
                    <i class="fa fa-times text-xl"></i>
                </button>
            </div>
            <div class="overflow-y-auto flex-1 p-6">
                <form action="{{ route('bagi_hasil.store') }}" method="POST" id="formBuatSlip">
                    @csrf
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2">
                            <label class="text-[10px] font-bold uppercase text-gray-400 ml-1 mb-1 block">Teknisi</label>
                            <select name="mechanic_id" id="slipTeknisi" required onchange="isiDataTeknisi(this)"
                                class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500">
                                <option value="">-- Pilih Teknisi --</option>
                                @foreach($mechanics as $mek)
                                    <option value="{{ $mek->id }}">{{ $mek->name }} ({{ $mek->type }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 ml-1 mb-1 block">No. Invoice</label>
                            <select name="transaction_id" id="slipInvoice" onchange="isiDataInvoice(this)"
                                class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500">
                                <option value="">-- Pilih Invoice (Opsional) --</option>
                                @foreach($transactions ?? collect() as $trx)
                                    @if($trx->items->where('item_type', 'service')->count() > 0)
                                        <option value="{{ $trx->id }}" data-invoice="{{ $trx->invoice_number }}"
                                            data-total="{{ $trx->total }}">
                                            {{ $trx->invoice_number }} — Rp {{ number_format($trx->total, 0, ',', '.') }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 ml-1 mb-1 block">Jasa
                                Dikerjakan</label>
                            <input type="text" name="service_name" id="slipServiceName"
                                placeholder="Contoh: Ganti LCD, Servis IC, Instal Ulang..."
                                class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 ml-1 mb-1 block">Harga Jasa
                                (Rp)</label>
                            <input type="number" name="harga_jasa" id="slipHargaJasa" min="0" placeholder="0"
                                oninput="hitungBagiHasil()"
                                class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500"
                                required>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 ml-1 mb-1 block">Persentase Bagi
                                Hasil (%)</label>
                            <div class="flex items-center gap-2">
                                <input type="number" name="persentase" id="slipPersentase" min="0" max="100" placeholder="0"
                                    oninput="hitungBagiHasil()"
                                    class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500"
                                    required>
                                <span class="text-gray-500 font-bold text-sm">%</span>
                            </div>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 ml-1 mb-1 block">Bonus Lembur
                                (Rp)</label>
                            <input type="number" name="bonus_lembur" id="slipBonus" min="0" placeholder="0" value="0"
                                oninput="hitungBagiHasil()"
                                class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 ml-1 mb-1 block">Potongan Bahan
                                (Rp)</label>
                            <input type="number" name="potongan_bahan" id="slipPotongan" min="0" placeholder="0" value="0"
                                oninput="hitungBagiHasil()"
                                class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 ml-1 mb-1 block">Tanggal</label>
                            <input type="date" name="tanggal" value="{{ date('Y-m-d') }}"
                                class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500"
                                required>
                        </div>
                        <div class="col-span-2">
                            <label class="text-[10px] font-bold uppercase text-gray-400 ml-1 mb-1 block">Catatan
                                (Opsional)</label>
                            <input type="text" name="catatan" placeholder="Keterangan tambahan..."
                                class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>

                    <div class="mt-5 bg-indigo-50 rounded-2xl p-4 border border-indigo-100">
                        <p class="text-[10px] font-bold uppercase text-indigo-400 mb-3 tracking-widest">Preview Perhitungan
                        </p>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500">Harga Jasa</span>
                                <span id="prevHarga" class="font-bold text-gray-800">Rp 0</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Bagi Hasil (<span id="prevPersen">0</span>%)</span>
                                <span id="prevBagiHasil" class="font-bold text-indigo-600">Rp 0</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">+ Bonus Lembur</span>
                                <span id="prevBonus" class="font-bold text-green-600">+ Rp 0</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">- Potongan Bahan</span>
                                <span id="prevPotongan" class="font-bold text-red-500">- Rp 0</span>
                            </div>
                            <div class="flex justify-between pt-2 border-t border-indigo-200 mt-2">
                                <span class="font-bold text-gray-700">Total Bagi Hasil</span>
                                <span id="prevTotal" class="font-black text-lg text-indigo-700">Rp 0</span>
                            </div>
                        </div>
                        <input type="hidden" name="total_bagi_hasil" id="hiddenTotalBagiHasil" value="0">
                    </div>

                    <div class="flex gap-3 mt-5">
                        <button type="button" onclick="document.getElementById('modalBuatSlip').classList.add('hidden')"
                            class="flex-1 p-3.5 rounded-2xl font-bold bg-gray-50 text-gray-500 hover:bg-gray-100 transition-all">
                            Batal
                        </button>
                        <button type="submit"
                            class="flex-1 p-3.5 rounded-2xl font-bold bg-indigo-600 text-white shadow-lg hover:bg-indigo-700 transition-all">
                            <i class="fa fa-save mr-2"></i> Simpan Slip
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- MODAL: EDIT SLIP --}}
    {{-- ============================================================ --}}
    <div id="modalEditSlip" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center backdrop-blur-sm">
        <div class="bg-white w-full max-w-2xl rounded-3xl shadow-2xl overflow-hidden max-h-[90vh] flex flex-col">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center shrink-0">
                <div>
                    <h3 class="font-bold text-xl text-gray-800">Edit Slip Bagi Hasil</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Perbarui data slip bagi hasil</p>
                </div>
                <button onclick="document.getElementById('modalEditSlip').classList.add('hidden')"
                    class="text-gray-300 hover:text-gray-500 transition-all">
                    <i class="fa fa-times text-xl"></i>
                </button>
            </div>
            <div class="overflow-y-auto flex-1 p-6">
                <form id="formEditSlip" method="POST">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2">
                            <label class="text-[10px] font-bold uppercase text-gray-400 ml-1 mb-1 block">Teknisi</label>
                            <select name="mechanic_id" id="editSlipTeknisi" required
                                class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500">
                                @foreach($mechanics as $mek)
                                    <option value="{{ $mek->id }}">{{ $mek->name }} ({{ $mek->type }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 ml-1 mb-1 block">No. Invoice</label>
                            <input type="text" name="invoice_number" id="editSlipInvoice"
                                class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 ml-1 mb-1 block">Nama Jasa</label>
                            <input type="text" name="service_name" id="editSlipServiceName"
                                class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 ml-1 mb-1 block">Harga Jasa
                                (Rp)</label>
                            <input type="number" name="harga_jasa" id="editSlipHargaJasa" min="0"
                                oninput="hitungEditBagiHasil()"
                                class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500"
                                required>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 ml-1 mb-1 block">Persentase
                                (%)</label>
                            <input type="number" name="persentase" id="editSlipPersentase" min="0" max="100"
                                oninput="hitungEditBagiHasil()"
                                class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500"
                                required>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 ml-1 mb-1 block">Bonus Lembur
                                (Rp)</label>
                            <input type="number" name="bonus_lembur" id="editSlipBonus" min="0"
                                oninput="hitungEditBagiHasil()"
                                class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 ml-1 mb-1 block">Potongan Bahan
                                (Rp)</label>
                            <input type="number" name="potongan_bahan" id="editSlipPotongan" min="0"
                                oninput="hitungEditBagiHasil()"
                                class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 ml-1 mb-1 block">Tanggal</label>
                            <input type="date" name="tanggal" id="editSlipTanggal"
                                class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500"
                                required>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 ml-1 mb-1 block">Status</label>
                            <select name="status" id="editSlipStatus"
                                class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500">
                                <option value="pending">Pending</option>
                                <option value="dibayar">Dibayar</option>
                            </select>
                        </div>
                        <div class="col-span-2">
                            <label class="text-[10px] font-bold uppercase text-gray-400 ml-1 mb-1 block">Catatan</label>
                            <input type="text" name="catatan" id="editSlipCatatan"
                                class="w-full bg-gray-50 border border-gray-100 p-3 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>

                    <div class="mt-5 bg-indigo-50 rounded-2xl p-4 border border-indigo-100">
                        <p class="text-[10px] font-bold uppercase text-indigo-400 mb-3 tracking-widest">Preview Perhitungan
                        </p>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500">Harga Jasa</span>
                                <span id="editPrevHarga" class="font-bold text-gray-800">Rp 0</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Bagi Hasil (<span id="editPrevPersen">0</span>%)</span>
                                <span id="editPrevBagiHasil" class="font-bold text-indigo-600">Rp 0</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">+ Bonus Lembur</span>
                                <span id="editPrevBonus" class="font-bold text-green-600">+ Rp 0</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">- Potongan Bahan</span>
                                <span id="editPrevPotongan" class="font-bold text-red-500">- Rp 0</span>
                            </div>
                            <div class="flex justify-between pt-2 border-t border-indigo-200">
                                <span class="font-bold text-gray-700">Total Bagi Hasil</span>
                                <span id="editPrevTotal" class="font-black text-lg text-indigo-700">Rp 0</span>
                            </div>
                        </div>
                        <input type="hidden" name="total_bagi_hasil" id="editHiddenTotal" value="0">
                    </div>

                    <div class="flex gap-3 mt-5">
                        <button type="button" onclick="document.getElementById('modalEditSlip').classList.add('hidden')"
                            class="flex-1 p-3.5 rounded-2xl font-bold bg-gray-50 text-gray-500 hover:bg-gray-100">
                            Batal
                        </button>
                        <button type="submit"
                            class="flex-1 p-3.5 rounded-2xl font-bold bg-indigo-600 text-white shadow-lg hover:bg-indigo-700">
                            <i class="fa fa-save mr-2"></i> Update Slip
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- MODAL: CETAK / PREVIEW SLIP --}}
    {{-- ============================================================ --}}
    <div id="modalCetakSlip"
        class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center backdrop-blur-sm">
        <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                <h3 class="font-bold text-xl text-gray-800">Preview Slip Bagi Hasil</h3>
                <button onclick="document.getElementById('modalCetakSlip').classList.add('hidden')"
                    class="text-gray-300 hover:text-gray-500 transition-all">
                    <i class="fa fa-times text-xl"></i>
                </button>
            </div>
            <div class="p-6" id="slipPrintArea">
                <div class="text-center mb-6">
                    <div class="text-2xl font-black text-indigo-600 mb-1">StokKita</div>
                    <p class="text-xs text-gray-400 uppercase tracking-widest">Slip Bagi Hasil Teknisi</p>
                    <div class="mt-3 border-t border-b border-dashed border-gray-200 py-2">
                        <p class="font-mono text-xs text-gray-500" id="printNoSlip">No. SLIP-...</p>
                        <p class="font-mono text-xs text-gray-400" id="printTanggal">-</p>
                    </div>
                </div>
                <div class="space-y-3 text-sm mb-5">
                    <div class="flex justify-between">
                        <span class="text-gray-400">Teknisi</span>
                        <span class="font-bold text-gray-800" id="printTeknisi">-</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">No. Invoice</span>
                        <span class="font-mono font-bold text-gray-600" id="printInvoice">-</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Jasa</span>
                        <span class="font-bold text-gray-700" id="printJasa">-</span>
                    </div>
                </div>
                <div class="bg-gray-50 rounded-2xl p-4 space-y-2 text-sm mb-4">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Harga Jasa</span>
                        <span class="font-bold text-gray-800" id="printHarga">Rp 0</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Bagi Hasil (<span id="printPersen">0</span>%)</span>
                        <span class="font-bold text-indigo-600" id="printBagiHasil">Rp 0</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">+ Bonus Lembur</span>
                        <span class="font-bold text-green-600" id="printBonus">Rp 0</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">- Potongan Bahan</span>
                        <span class="font-bold text-red-500" id="printPotongan">Rp 0</span>
                    </div>
                    <div class="flex justify-between pt-3 border-t border-gray-200 mt-2">
                        <span class="font-black text-gray-800 text-base">Total Diterima</span>
                        <span class="font-black text-indigo-700 text-xl" id="printTotal">Rp 0</span>
                    </div>
                </div>
                <div class="flex justify-between text-[10px] text-gray-400 border-t border-dashed border-gray-200 pt-3">
                    <span id="printStatus">-</span>
                    <span>Dicetak: {{ now()->format('d/m/Y H:i') }}</span>
                </div>
            </div>
            <div class="p-6 pt-2 flex gap-3">
                <button onclick="document.getElementById('modalCetakSlip').classList.add('hidden')"
                    class="flex-1 p-3 rounded-2xl font-bold bg-gray-50 text-gray-500 hover:bg-gray-100">
                    Tutup
                </button>
                <button onclick="printSlip()"
                    class="flex-1 p-3 rounded-2xl font-bold bg-indigo-600 text-white hover:bg-indigo-700">
                    <i class="fa fa-print mr-2"></i> Cetak
                </button>
            </div>
        </div>
    </div>

@endif

{{-- ============================= --}}
{{-- MODAL TAMBAH GUDANG --}}
{{-- ============================= --}}
<div id="modalWarehouse" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center">
    <div class="bg-white w-full max-w-lg p-8 rounded-3xl shadow-2xl">
        <h3 class="font-bold text-xl mb-6">Tambah Gudang</h3>

        <form action="{{ route('warehouse.store') }}" method="POST">
            @csrf

            <input type="text" name="name" placeholder="Nama Gudang" class="w-full mb-3 p-3 bg-gray-50 rounded-xl" required>
            <input type="text" name="code" placeholder="Kode Gudang" class="w-full mb-3 p-3 bg-gray-50 rounded-xl" required>

            <select name="branch_id" class="w-full mb-3 p-3 bg-gray-50 rounded-xl">
                <option value="">Pilih Cabang</option>
                @foreach($branches as $b)
                    <option value="{{ $b->id }}">{{ $b->name }}</option>
                @endforeach
            </select>

            <input type="text" name="city" placeholder="Kota" class="w-full mb-3 p-3 bg-gray-50 rounded-xl">
            <input type="text" name="manager" placeholder="Manager" class="w-full mb-4 p-3 bg-gray-50 rounded-xl">

            <div class="flex gap-3">
                <button type="button"
                    onclick="document.getElementById('modalWarehouse').classList.add('hidden')"
                    class="w-1/2 p-3 bg-gray-200 rounded-xl">
                    Batal
                </button>

                <button class="w-1/2 p-3 bg-indigo-600 text-white rounded-xl">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ============================================================ --}}
{{-- HALAMAN: LAPORAN STOK --}}
{{-- Tambahkan ini ke dashboard.blade.php sebelum penutup 



</main> --}}
{{-- ============================================================ --}}
@if($page == 'lap_stok')
 
    {{-- HEADER --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Laporan Stok</h2>
            <p class="text-xs text-gray-400 mt-0.5 font-medium">Laporan lengkap stok produk</p>
        </div>
        <a href="{{ route('lap_stok.export') }}"
            class="flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold px-5 py-2.5 rounded-xl transition-all shadow-lg shadow-indigo-100">
            <i class="fa fa-download text-xs"></i> Export Excel
        </a>
    </div>
 
    {{-- STATISTIK --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-gray-100 p-5 flex items-center gap-4 shadow-sm">
            <div class="w-11 h-11 bg-indigo-50 text-indigo-500 rounded-xl flex items-center justify-center shrink-0">
                <i class="fa fa-box text-lg"></i>
            </div>
            <div>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Total Item</p>
                <p class="text-2xl font-black text-indigo-600">{{ $lapTotalItem ?? $products->count() }}</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-5 flex items-center gap-4 shadow-sm">
            <div class="w-11 h-11 bg-blue-50 text-blue-500 rounded-xl flex items-center justify-center shrink-0">
                <i class="fa fa-boxes text-lg"></i>
            </div>
            <div>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Total Kuantitas</p>
                <p class="text-2xl font-black text-blue-600">{{ $lapTotalQty ?? $products->sum('stock') }}</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-orange-100 p-5 flex items-center gap-4 shadow-sm">
            <div class="w-11 h-11 bg-orange-50 text-orange-500 rounded-xl flex items-center justify-center shrink-0">
                <i class="fa fa-exclamation-triangle text-lg"></i>
            </div>
            <div>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Stok Rendah</p>
                <p class="text-2xl font-black text-orange-500">
                    {{ $lapStokRendah ?? $products->filter(fn($p) => $p->stock > 0 && $p->min_stock > 0 && $p->stock <= $p->min_stock)->count() }}
                </p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-red-100 p-5 flex items-center gap-4 shadow-sm">
            <div class="w-11 h-11 bg-red-50 text-red-500 rounded-xl flex items-center justify-center shrink-0">
                <i class="fa fa-times-circle text-lg"></i>
            </div>
            <div>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Stok Habis</p>
                <p class="text-2xl font-black text-red-500">
                    {{ $lapStokHabis ?? $products->where('stock', 0)->count() }}
                </p>
            </div>
        </div>
    </div>
 
    {{-- FILTER & SEARCH --}}
    <div class="bg-white p-4 rounded-2xl border border-gray-100 mb-6 flex flex-wrap items-center gap-3 shadow-sm">
        <div class="flex items-center flex-1 min-w-[200px] bg-gray-50 rounded-xl px-4 py-2.5 border border-gray-100">
            <i class="fa fa-search text-gray-300 mr-3 text-sm"></i>
            <input type="text" id="searchLapStok" placeholder="Cari SKU atau nama produk..."
                class="w-full outline-none text-sm text-gray-600 bg-transparent"
                onkeyup="filterLapStok()">
        </div>
        <div class="flex items-center bg-gray-50 rounded-xl px-4 py-2.5 border border-gray-100">
            <select id="filterGudangLap" onchange="filterLapStok()"
                class="outline-none text-sm text-gray-600 bg-transparent pr-2">
                <option value="">Semua Gudang</option>
                @foreach($warehouses as $wh)
                    <option value="{{ strtolower($wh->name) }}">{{ $wh->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-center bg-gray-50 rounded-xl px-4 py-2.5 border border-gray-100">
            <select id="filterKategoriLap" onchange="filterLapStok()"
                class="outline-none text-sm text-gray-600 bg-transparent pr-2">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ strtolower($cat->name) }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-center bg-gray-50 rounded-xl px-4 py-2.5 border border-gray-100">
            <select id="filterStatusLap" onchange="filterLapStok()"
                class="outline-none text-sm text-gray-600 bg-transparent pr-2">
                <option value="">Semua Stok</option>
                <option value="rendah">Stok Rendah</option>
                <option value="habis">Stok Habis</option>
                <option value="aman">Stok Aman</option>
            </select>
        </div>
    </div>
 
    {{-- TABEL LAPORAN STOK --}}
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100">
        <table class="w-full text-left">
            <thead>
                <tr class="text-[11px] text-gray-400 uppercase tracking-widest border-b border-gray-50 bg-gray-50/50">
                    <th class="px-5 py-4 font-bold">SKU</th>
                    <th class="px-5 py-4 font-bold">Produk</th>
                    <th class="px-5 py-4 font-bold">Kategori</th>
                    <th class="px-5 py-4 font-bold">Gudang</th>
                    <th class="px-5 py-4 font-bold text-center">Stok</th>
                    <th class="px-5 py-4 font-bold text-center">Min. Stok</th>
                    <th class="px-5 py-4 font-bold text-center">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50" id="lapStokBody">
                @php
                    $lapProducts = $lapStokProducts ?? $products;
                @endphp
                @forelse($lapProducts as $p)
                    @php
                        $stock = $p->stock ?? 0;
                        $minStock = $p->min_stock ?? 0;
 
                        if ($stock == 0) {
                            $status = 'habis';
                            $statusLabel = 'Habis';
                            $statusClass = 'bg-red-50 text-red-500';
                            $rowClass = 'bg-red-50/20';
                            $stockClass = 'text-red-500';
                        } elseif ($minStock > 0 && $stock <= $minStock) {
                            $status = 'rendah';
                            $statusLabel = 'Rendah';
                            $statusClass = 'bg-orange-50 text-orange-500';
                            $rowClass = 'bg-orange-50/10';
                            $stockClass = 'text-orange-500';
                        } else {
                            $status = 'aman';
                            $statusLabel = 'Aman';
                            $statusClass = 'bg-green-50 text-green-600';
                            $rowClass = '';
                            $stockClass = 'text-gray-800';
                        }
                    @endphp
                    <tr class="hover:bg-gray-50/50 transition-all lap-stok-row {{ $rowClass }}"
                        data-sku="{{ strtolower($p->sku) }}"
                        data-name="{{ strtolower($p->name) }}"
                        data-gudang="{{ strtolower($p->location ?? '') }}"
                        data-kategori="{{ strtolower($p->category ?? '') }}"
                        data-status="{{ $status }}">
 
                        <td class="px-5 py-4">
                            <span class="font-mono text-xs font-bold text-gray-500">{{ $p->sku }}</span>
                        </td>
                        <td class="px-5 py-4">
                            <p class="font-bold text-gray-800 text-sm">{{ $p->name }}</p>
                        </td>
                        <td class="px-5 py-4">
                            @if($p->category)
                                <span class="bg-indigo-50 text-indigo-600 px-3 py-1 rounded-lg text-[10px] font-bold">
                                    {{ $p->category }}
                                </span>
                            @else
                                <span class="text-gray-300 text-xs italic">-</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-lg text-[10px] font-bold">
                                {{ $p->location ?? 'Belum ditentukan' }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-center">
                            <span class="font-black text-sm {{ $stockClass }}">
                                {{ $stock }}
                                <span class="text-[10px] font-normal text-gray-400">{{ $p->unit ?? 'unit' }}</span>
                            </span>
                        </td>
                        <td class="px-5 py-4 text-center text-sm text-gray-500 font-medium">
                            {{ $minStock > 0 ? $minStock : '-' }}
                        </td>
                        <td class="px-5 py-4 text-center">
                            <span class="px-3 py-1 rounded-lg text-[10px] font-bold uppercase {{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-20 text-center">
                            <div class="flex flex-col items-center opacity-30">
                                <i class="fa fa-chart-bar text-5xl text-gray-300 mb-3"></i>
                                <p class="text-gray-400 text-sm font-medium">Belum ada data produk</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
 
@endif
 
{{-- ============================================================ --}}
{{-- HALAMAN: LAPORAN PEMBELIAN --}}
{{-- ============================================================ --}}
@if($page == 'lap_beli')
 
    {{-- HEADER --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Laporan Pembelian</h2>
            <p class="text-xs text-gray-400 mt-0.5 font-medium">Rekap seluruh purchase order</p>
        </div>
        <a href="{{ route('lap_beli.export') }}"
            class="flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold px-5 py-2.5 rounded-xl transition-all shadow-lg shadow-indigo-100">
            <i class="fa fa-download text-xs"></i> Export Excel
        </a>
    </div>
 
    {{-- STATISTIK --}}
    @php
        $lapBeliOrdersData = $lapBeliOrders ?? $purchaseOrders;
        $lapBeliNilaiData  = $lapBeliNilai ?? $lapBeliOrdersData->sum(fn($po) => $po->items->sum(fn($i) => $i->qty * $i->price));
    @endphp
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-gray-100 p-5 flex items-center gap-4 shadow-sm">
            <div class="w-11 h-11 bg-indigo-50 text-indigo-500 rounded-xl flex items-center justify-center shrink-0">
                <i class="fa fa-file-invoice text-lg"></i>
            </div>
            <div>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Total PO</p>
                <p class="text-2xl font-black text-indigo-600">{{ $lapBeliOrdersData->count() }}</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-5 flex items-center gap-4 shadow-sm">
            <div class="w-11 h-11 bg-green-50 text-green-500 rounded-xl flex items-center justify-center shrink-0">
                <i class="fa fa-money-bill-wave text-lg"></i>
            </div>
            <div>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Total Nilai</p>
                <p class="text-lg font-black text-green-600">Rp {{ number_format($lapBeliNilaiData, 0, ',', '.') }}</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-5 flex items-center gap-4 shadow-sm">
            <div class="w-11 h-11 bg-blue-50 text-blue-500 rounded-xl flex items-center justify-center shrink-0">
                <i class="fa fa-check-double text-lg"></i>
            </div>
            <div>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Selesai</p>
                <p class="text-2xl font-black text-blue-600">
                    {{ $lapBeliOrdersData->where('status', 'selesai')->count() }}
                </p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-yellow-100 p-5 flex items-center gap-4 shadow-sm">
            <div class="w-11 h-11 bg-yellow-50 text-yellow-500 rounded-xl flex items-center justify-center shrink-0">
                <i class="fa fa-clock text-lg"></i>
            </div>
            <div>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Pending</p>
                <p class="text-2xl font-black text-yellow-600">
                    {{ $lapBeliOrdersData->whereIn('status', ['draft','disetujui','sebagian'])->count() }}
                </p>
            </div>
        </div>
    </div>
 
    {{-- FILTER --}}
    <div class="bg-white p-4 rounded-2xl border border-gray-100 mb-6 flex flex-wrap items-center gap-3 shadow-sm">
        <div class="flex items-center flex-1 min-w-[200px] bg-gray-50 rounded-xl px-4 py-2.5 border border-gray-100">
            <i class="fa fa-search text-gray-300 mr-3 text-sm"></i>
            <input type="text" id="searchLapBeli" placeholder="Cari no. PO atau supplier..."
                class="w-full outline-none text-sm text-gray-600 bg-transparent"
                onkeyup="filterLapBeli()">
        </div>
        <div class="flex items-center bg-gray-50 rounded-xl px-4 py-2.5 border border-gray-100">
            <select id="filterSupplierLap" onchange="filterLapBeli()"
                class="outline-none text-sm text-gray-600 bg-transparent pr-2">
                <option value="">Semua Supplier</option>
                @foreach($suppliers as $s)
                    <option value="{{ strtolower($s->name) }}">{{ $s->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-center bg-gray-50 rounded-xl px-4 py-2.5 border border-gray-100">
            <select id="filterStatusLapBeli" onchange="filterLapBeli()"
                class="outline-none text-sm text-gray-600 bg-transparent pr-2">
                <option value="">Semua Status</option>
                <option value="draft">Draft</option>
                <option value="disetujui">Disetujui</option>
                <option value="sebagian">Sebagian</option>
                <option value="selesai">Selesai</option>
                <option value="dibatalkan">Dibatalkan</option>
            </select>
        </div>
        <div class="flex items-center bg-gray-50 rounded-xl px-4 py-2.5 border border-gray-100 gap-2">
            <label class="text-[10px] text-gray-400 font-bold uppercase shrink-0">Dari</label>
            <input type="date" id="filterLapBeliDari" onchange="filterLapBeli()"
                class="outline-none text-sm text-gray-600 bg-transparent">
        </div>
        <div class="flex items-center bg-gray-50 rounded-xl px-4 py-2.5 border border-gray-100 gap-2">
            <label class="text-[10px] text-gray-400 font-bold uppercase shrink-0">Sampai</label>
            <input type="date" id="filterLapBeliSampai" onchange="filterLapBeli()"
                class="outline-none text-sm text-gray-600 bg-transparent">
        </div>
    </div>
 
    {{-- TABEL LAPORAN PEMBELIAN --}}
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100">
        <table class="w-full text-left">
            <thead>
                <tr class="text-[11px] text-gray-400 uppercase tracking-widest border-b border-gray-50 bg-gray-50/50">
                    <th class="px-5 py-4 font-bold">No. PO</th>
                    <th class="px-5 py-4 font-bold">Tanggal</th>
                    <th class="px-5 py-4 font-bold">Supplier</th>
                    <th class="px-5 py-4 font-bold text-center">Item</th>
                    <th class="px-5 py-4 font-bold text-right">Nilai PO</th>
                    <th class="px-5 py-4 font-bold text-right">Dibayar</th>
                    <th class="px-5 py-4 font-bold text-right">Sisa Hutang</th>
                    <th class="px-5 py-4 font-bold text-center">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($lapBeliOrdersData as $po)
                    @php
                        $nilaiPO = $po->items->sum(fn($i) => $i->qty * $i->price);
                        $sisaHutang = ($po->total ?? $nilaiPO) - ($po->paid_amount ?? 0);
 
                        $statusColor = match ($po->status) {
                            'draft'      => 'bg-gray-100 text-gray-500',
                            'disetujui'  => 'bg-blue-50 text-blue-600',
                            'sebagian'   => 'bg-yellow-50 text-yellow-600',
                            'selesai'    => 'bg-green-50 text-green-600',
                            'dibatalkan' => 'bg-red-50 text-red-500',
                            default      => 'bg-gray-100 text-gray-500',
                        };
                    @endphp
                    <tr class="hover:bg-gray-50/50 transition-all lap-beli-row"
                        data-po="{{ strtolower($po->po_number) }}"
                        data-supplier="{{ strtolower($po->supplier->name ?? '') }}"
                        data-status="{{ $po->status }}"
                        data-tanggal="{{ $po->order_date }}">
 
                        <td class="px-5 py-4">
                            <span class="font-mono text-sm font-bold text-indigo-600">{{ $po->po_number }}</span>
                        </td>
                        <td class="px-5 py-4 text-sm text-gray-600">
                            {{ \Carbon\Carbon::parse($po->order_date)->format('d M Y') }}
                        </td>
                        <td class="px-5 py-4">
                            <p class="font-bold text-gray-800 text-sm">{{ $po->supplier->name ?? '-' }}</p>
                            <p class="text-[10px] text-gray-400 font-mono">{{ $po->supplier->code ?? '' }}</p>
                        </td>
                        <td class="px-5 py-4 text-center">
                            <span class="bg-indigo-50 text-indigo-600 px-3 py-1 rounded-lg text-xs font-bold">
                                {{ $po->items->count() }} item
                            </span>
                        </td>
                        <td class="px-5 py-4 text-right font-bold text-gray-800 text-sm">
                            Rp {{ number_format($nilaiPO, 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-4 text-right text-sm font-medium text-green-600">
                            Rp {{ number_format($po->paid_amount ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-4 text-right text-sm font-medium">
                            @if($sisaHutang > 0)
                                <span class="text-red-500 font-bold">Rp {{ number_format($sisaHutang, 0, ',', '.') }}</span>
                            @else
                                <span class="text-green-600 font-bold">Lunas</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-center">
                            <span class="px-3 py-1 rounded-lg text-[10px] font-bold uppercase {{ $statusColor }}">
                                {{ ucfirst($po->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-20 text-center">
                            <div class="flex flex-col items-center opacity-30">
                                <i class="fa fa-chart-line text-5xl text-gray-300 mb-3"></i>
                                <p class="text-gray-400 text-sm font-medium">Belum ada data pembelian</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
 
            {{-- FOOTER TOTAL --}}
            @if($lapBeliOrdersData->count() > 0)
            <tfoot>
                <tr class="border-t-2 border-gray-100 bg-gray-50/50">
                    <td colspan="4" class="px-5 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest">
                        Total ({{ $lapBeliOrdersData->count() }} PO)
                    </td>
                    <td class="px-5 py-4 text-right font-black text-indigo-700">
                        Rp {{ number_format($lapBeliNilaiData, 0, ',', '.') }}
                    </td>
                    <td class="px-5 py-4 text-right font-black text-green-600">
                        Rp {{ number_format($lapBeliOrdersData->sum('paid_amount'), 0, ',', '.') }}
                    </td>
                    <td class="px-5 py-4 text-right font-black text-red-500">
                        Rp {{ number_format($lapBeliOrdersData->sum(fn($po) => ($po->total ?? 0) - ($po->paid_amount ?? 0)), 0, ',', '.') }}
                    </td>
                    <td></td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
 
@endif


{{-- ============================= --}}
{{-- MODAL EDIT GUDANG --}}
{{-- ============================= --}}
<div id="modalEditWarehouse" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center">
    <div class="bg-white w-full max-w-lg p-8 rounded-3xl shadow-2xl">
        <h3 class="font-bold text-xl mb-6">Edit Gudang</h3>

        <form id="formEditWarehouse" method="POST">
            @csrf
            @method('PUT')

            <input type="text" id="edit_wh_name" name="name" class="w-full mb-3 p-3 bg-gray-50 rounded-xl" required>
            <input type="text" id="edit_wh_code" name="code" class="w-full mb-3 p-3 bg-gray-50 rounded-xl" required>

            <select id="edit_wh_branch" name="branch_id" class="w-full mb-3 p-3 bg-gray-50 rounded-xl">
                @foreach($branches as $b)
                    <option value="{{ $b->id }}">{{ $b->name }}</option>
                @endforeach
            </select>

            <input type="text" id="edit_wh_city" name="city" class="w-full mb-3 p-3 bg-gray-50 rounded-xl">
            <input type="text" id="edit_wh_manager" name="manager" class="w-full mb-4 p-3 bg-gray-50 rounded-xl">

            <div class="flex gap-3">
                <button type="button"
                    onclick="document.getElementById('modalEditWarehouse').classList.add('hidden')"
                    class="w-1/2 p-3 bg-gray-200 rounded-xl">
                    Batal
                </button>

                <button class="w-1/2 p-3 bg-indigo-600 text-white rounded-xl">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>

            





@php
    $permissionGroups = [
        'Branches' => ['create', 'delete', 'edit', 'view'],
        'Cashier' => ['process', 'view', 'void'],
        'Categories' => ['create', 'delete', 'edit', 'view'],
        'Dashboard' => ['view'],
        'Goods Receipts' => ['complete', 'create', 'view'],
        'Mechanics' => ['create', 'delete', 'edit', 'view'],
        'Products' => ['create', 'delete', 'edit', 'view'],
        'Purchase Orders' => ['approve', 'cancel', 'create', 'view'],
        'Settings' => ['manage'],
        'Users' => ['create', 'delete', 'edit', 'view']
    ];
@endphp

{{-- ============================================================ --}}
{{-- HALAMAN: PENGGUNA --}}
{{-- ============================================================ --}}
@if($page == 'pengguna')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Pengguna</h2>
            <p class="text-xs text-gray-400 mt-0.5 font-medium">Kelola pengguna aplikasi</p>
        </div>
        <button onclick="document.getElementById('modalTambahPengguna').classList.remove('hidden')" class="flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold px-5 py-2.5 rounded-xl transition-all shadow-lg shadow-indigo-100">
            <i class="fa fa-plus text-xs"></i> Tambah Pengguna
        </button>
    </div>

    <div class="bg-white p-4 rounded-2xl border border-gray-100 mb-6 flex flex-wrap items-center gap-3 shadow-sm">
        <div class="flex items-center flex-1 min-w-[200px] bg-gray-50 rounded-xl px-4 py-2.5 border border-gray-100">
            <i class="fa fa-search text-gray-300 mr-3 text-sm"></i>
            <input type="text" id="searchPengguna" placeholder="Cari pengguna..." class="w-full outline-none text-sm text-gray-600 bg-transparent" onkeyup="filterPengguna()">
        </div>
        <div class="flex items-center bg-gray-50 rounded-xl px-4 py-2.5 border border-gray-100">
            <select id="filterRolePengguna" onchange="filterPengguna()" class="outline-none text-sm text-gray-600 bg-transparent pr-2">
                <option value="">Semua Role</option>
                @foreach($roles as $r)
                    <option value="{{ strtolower($r->name) }}">{{ $r->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100">
        <table class="w-full text-left">
            <thead>
                <tr class="text-[11px] text-gray-400 uppercase tracking-widest border-b border-gray-50 bg-gray-50/50">
                    <th class="px-5 py-4 font-bold">Nama</th>
                    <th class="px-5 py-4 font-bold">Email</th>
                    <th class="px-5 py-4 font-bold">Role</th>
                    <th class="px-5 py-4 font-bold">Cabang</th>
                    <th class="px-5 py-4 font-bold">Terdaftar</th>
                    <th class="px-5 py-4 font-bold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($users as $u)
                <tr class="hover:bg-gray-50/50 transition-all row-pengguna" data-name="{{ strtolower($u->name) }}" data-email="{{ strtolower($u->email) }}" data-role="{{ strtolower($u->role->name ?? '') }}">
                    <td class="px-5 py-4 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-xs">
                            {{ substr($u->name, 0, 1) }}
                        </div>
                        <span class="font-bold text-gray-800 text-sm">{{ $u->name }}</span>
                    </td>
                    <td class="px-5 py-4 text-sm text-gray-500">{{ $u->email }}</td>
                    <td class="px-5 py-4">
                        @if($u->role)
                            @php
                                $color = $u->role->color ?? 'gray';
                            @endphp
                            <span class="bg-{{ $color }}-50 text-{{ $color }}-600 px-3 py-1 rounded-lg text-xs font-bold">{{ $u->role->name }}</span>
                        @else
                            <span class="text-gray-400 italic text-xs">-</span>
                        @endif
                    </td>
                    <td class="px-5 py-4">
                        @if($u->branch)
                            <span class="bg-purple-50 text-purple-600 px-3 py-1 rounded-lg text-xs font-bold">{{ $u->branch->name }}</span>
                        @else
                            <span class="text-gray-400 italic text-xs">-</span>
                        @endif
                    </td>
                    <td class="px-5 py-4 text-sm text-gray-500">{{ $u->created_at->format('d M Y') }}</td>
                    <td class="px-5 py-4 text-center">
                        <button onclick="editPengguna({{ $u->id }}, '{{ $u->name }}', '{{ $u->email }}', '{{ $u->role_id }}', '{{ $u->branch_id }}')" class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-100 transition-all mr-1">
                            <i class="fa fa-pen text-xs"></i>
                        </button>
                        @if($u->id !== auth()->id())
                        <form action="{{ route('user.destroy', $u->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus pengguna ini?')">
                            @csrf @method('DELETE')
                            <button class="w-8 h-8 rounded-xl bg-red-50 text-red-600 hover:bg-red-100 transition-all">
                                <i class="fa fa-trash text-xs"></i>
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

{{-- ============================================================ --}}
{{-- HALAMAN: ROLES & HAK AKSES --}}
{{-- ============================================================ --}}
@if($page == 'roles')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Role & Hak Akses</h2>
        <p class="text-xs text-gray-400 mt-0.5 font-medium">Kelola hak akses untuk setiap role</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        @foreach($roles as $r)
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm relative">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 rounded-xl bg-{{ $r->color ?? 'gray' }}-50 text-{{ $r->color ?? 'gray' }}-500 flex items-center justify-center text-xl">
                    <i class="fa fa-shield-alt"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800">{{ $r->name }}</h3>
                    <p class="text-xs text-gray-400">{{ $r->users_count }} pengguna</p>
                </div>
            </div>
            <div class="flex items-center justify-between mt-2">
                <span class="bg-{{ $r->color ?? 'gray' }}-50 text-{{ $r->color ?? 'gray' }}-600 px-3 py-1 rounded-lg text-xs font-bold">
                    {{ is_array($r->permissions) ? count($r->permissions) : 0 }} permission
                </span>
                <button onclick="editRole({{ $r->id }}, '{{ $r->name }}', '{{ $r->color }}', {{ json_encode($r->permissions ?? []) }})" class="text-xs font-bold text-gray-600 hover:text-indigo-600 flex items-center gap-1">
                    <i class="fa fa-pen"></i> Edit
                </button>
            </div>
        </div>
        @endforeach
        
        <button onclick="document.getElementById('modalTambahRole').classList.remove('hidden')" class="bg-gray-50 border-2 border-dashed border-gray-200 hover:border-indigo-400 hover:bg-indigo-50 transition-all rounded-2xl flex flex-col items-center justify-center p-5 text-gray-400 hover:text-indigo-500 min-h-[140px]">
            <i class="fa fa-plus-circle text-2xl mb-2"></i>
            <span class="text-sm font-bold">Tambah Role</span>
        </button>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
        <h3 class="font-bold text-gray-800 mb-6">Daftar Permission</h3>
        
        @php
            $permissionGroups = [
                'Branches' => ['create', 'delete', 'edit', 'view'],
                'Cashier' => ['process', 'view', 'void'],
                'Categories' => ['create', 'delete', 'edit', 'view'],
                'Dashboard' => ['view'],
                'Goods Receipts' => ['complete', 'create', 'view'],
                'Mechanics' => ['create', 'delete', 'edit', 'view'],
                'Products' => ['create', 'delete', 'edit', 'view'],
                'Purchase Orders' => ['approve', 'cancel', 'create', 'view'],
                'Settings' => ['manage'],
                'Users' => ['create', 'delete', 'edit', 'view']
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($permissionGroups as $group => $perms)
            <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                <h4 class="text-sm font-bold text-gray-800 mb-3">{{ $group }}</h4>
                <div class="flex flex-wrap gap-2">
                    @foreach($perms as $p)
                    <span class="bg-white border border-gray-200 text-gray-600 px-2.5 py-1 rounded text-[10px] font-bold shadow-sm uppercase">
                        {{ $p }}
                    </span>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
@endif

{{-- ============================================================ --}}
{{-- HALAMAN: SETTINGS --}}
{{-- ============================================================ --}}
@if($page == 'settings')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Settings</h2>
        <p class="text-xs text-gray-400 mt-0.5 font-medium">Manage your profile and account settings</p>
    </div>

    <div class="flex flex-col md:flex-row gap-8">
        <div class="w-full md:w-64 shrink-0">
            <div class="flex flex-col gap-1">
                <button onclick="switchSettingsTab('profile')" id="btn-tab-profile" class="text-left px-4 py-2.5 rounded-xl text-sm font-bold text-indigo-700 bg-indigo-50 transition-all">Profile</button>
                <button onclick="switchSettingsTab('password')" id="btn-tab-password" class="text-left px-4 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition-all">Password</button>
                <button onclick="switchSettingsTab('2fa')" id="btn-tab-2fa" class="text-left px-4 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition-all">Two-Factor Auth</button>
                <button onclick="switchSettingsTab('appearance')" id="btn-tab-appearance" class="text-left px-4 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition-all">Appearance</button>
            </div>
        </div>

        <div class="flex-1">
            {{-- PROFILE SECTION --}}
            <div id="tab-profile" class="settings-tab block">
                <h3 class="text-lg font-bold text-gray-800 mb-1">Profile Information</h3>
                <p class="text-xs text-gray-500 mb-6">Update your account's profile information and email address.</p>

                <form action="{{ route('settings.profile.update') }}" method="POST" class="max-w-md">
                    @csrf @method('PUT')
                    <div class="mb-4">
                        <label class="block text-xs font-bold text-gray-500 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ auth()->user()->name }}" required class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-indigo-500">
                    </div>
                    <div class="mb-6">
                        <label class="block text-xs font-bold text-gray-500 mb-1">Email</label>
                        <input type="email" name="email" value="{{ auth()->user()->email }}" required class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-indigo-500">
                    </div>
                    <button class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-xl transition-all text-sm">Save Changes</button>
                </form>
            </div>

            {{-- PASSWORD SECTION --}}
            <div id="tab-password" class="settings-tab hidden">
                <h3 class="text-lg font-bold text-gray-800 mb-1">Update Password</h3>
                <p class="text-xs text-gray-500 mb-6">Ensure your account is using a long, random password to stay secure.</p>

                <form action="{{ route('settings.password.update') }}" method="POST" class="max-w-md">
                    @csrf @method('PUT')
                    <div class="mb-4">
                        <label class="block text-xs font-bold text-gray-500 mb-1">Current Password</label>
                        <input type="password" name="current_password" required class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-indigo-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-xs font-bold text-gray-500 mb-1">New Password</label>
                        <input type="password" name="password" required class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-indigo-500">
                    </div>
                    <div class="mb-6">
                        <label class="block text-xs font-bold text-gray-500 mb-1">Confirm Password</label>
                        <input type="password" name="password_confirmation" required class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-indigo-500">
                    </div>
                    <button class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-xl transition-all text-sm">Save Password</button>
                </form>
            </div>

            {{-- TWO FACTOR SECTION --}}
            <div id="tab-2fa" class="settings-tab hidden">
                <h3 class="text-lg font-bold text-gray-800 mb-1">Two-Factor Authentication</h3>
                <p class="text-xs text-gray-500 mb-6">Add additional security to your account using two-factor authentication.</p>

                <div class="bg-gray-50 border border-gray-100 rounded-2xl p-6 max-w-md">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center shrink-0">
                            <i class="fa fa-shield-alt text-gray-500"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800 text-sm mb-1">Two-factor auth is not enabled.</h4>
                            <p class="text-xs text-gray-500 mb-4">When two-factor authentication is enabled, you will be prompted for a secure, random token during authentication.</p>
                            <button class="bg-gray-800 hover:bg-gray-900 text-white font-bold py-2.5 px-6 rounded-xl transition-all text-sm">Enable 2FA</button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- APPEARANCE SECTION --}}
            <div id="tab-appearance" class="settings-tab hidden">
                <h3 class="text-lg font-bold text-gray-800 mb-1">Appearance</h3>
                <p class="text-xs text-gray-500 mb-6">Update the appearance settings for your account</p>

                <form action="{{ route('settings.update') }}" method="POST">
                    @csrf @method('PUT')
                    
                    @php
                        $appearance = auth()->user()->settings['appearance'] ?? 'system';
                    @endphp

                    <div class="bg-gray-100 p-1.5 rounded-xl inline-flex mb-8">
                        <label class="cursor-pointer">
                            <input type="radio" name="appearance" value="light" class="peer hidden" {{ $appearance === 'light' ? 'checked' : '' }} onchange="this.form.submit()">
                            <div class="px-6 py-2 rounded-lg text-sm font-medium text-gray-500 peer-checked:bg-white peer-checked:text-gray-800 peer-checked:shadow-sm transition-all flex items-center gap-2">
                                <i class="fa fa-sun"></i> Light
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="appearance" value="dark" class="peer hidden" {{ $appearance === 'dark' ? 'checked' : '' }} onchange="this.form.submit()">
                            <div class="px-6 py-2 rounded-lg text-sm font-medium text-gray-500 peer-checked:bg-white peer-checked:text-gray-800 peer-checked:shadow-sm transition-all flex items-center gap-2">
                                <i class="fa fa-moon"></i> Dark
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="appearance" value="system" class="peer hidden" {{ $appearance === 'system' ? 'checked' : '' }} onchange="this.form.submit()">
                            <div class="px-6 py-2 rounded-lg text-sm font-medium text-gray-500 peer-checked:bg-white peer-checked:text-gray-800 peer-checked:shadow-sm transition-all flex items-center gap-2">
                                <i class="fa fa-desktop"></i> System
                            </div>
                        </label>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
{{-- MODAL TAMBAH PENGGUNA --}}
<div id="modalTambahPengguna" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-2xl">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-gray-800">Tambah Pengguna</h3>
            <button onclick="document.getElementById('modalTambahPengguna').classList.add('hidden')" class="text-gray-400 hover:text-red-500"><i class="fa fa-times"></i></button>
        </div>
        <form action="{{ route('user.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-xs font-bold text-gray-500 mb-1">Nama Lengkap</label>
                <input type="text" name="name" required class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-indigo-500">
            </div>
            <div class="mb-4">
                <label class="block text-xs font-bold text-gray-500 mb-1">Email</label>
                <input type="email" name="email" required class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-indigo-500">
            </div>
            <div class="mb-4">
                <label class="block text-xs font-bold text-gray-500 mb-1">Password</label>
                <input type="password" name="password" required class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-indigo-500">
            </div>
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Role</label>
                    <select name="role_id" required class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-indigo-500">
                        @foreach($roles as $r)
                        <option value="{{ $r->id }}">{{ $r->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Cabang</label>
                    <select name="branch_id" class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-indigo-500">
                        <option value="">Semua Cabang</option>
                        @foreach($branches as $b)
                        <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl transition-all">Simpan Pengguna</button>
        </form>
    </div>
</div>

{{-- MODAL EDIT PENGGUNA --}}
<div id="modalEditPengguna" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-2xl">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-gray-800">Edit Pengguna</h3>
            <button onclick="document.getElementById('modalEditPengguna').classList.add('hidden')" class="text-gray-400 hover:text-red-500"><i class="fa fa-times"></i></button>
        </div>
        <form id="formEditPengguna" method="POST">
            @csrf @method('PUT')
            <div class="mb-4">
                <label class="block text-xs font-bold text-gray-500 mb-1">Nama Lengkap</label>
                <input type="text" name="name" id="edit_user_name" required class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-indigo-500">
            </div>
            <div class="mb-4">
                <label class="block text-xs font-bold text-gray-500 mb-1">Email</label>
                <input type="email" name="email" id="edit_user_email" required class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-indigo-500">
            </div>
            <div class="mb-4">
                <label class="block text-xs font-bold text-gray-500 mb-1">Password (Kosongkan jika tidak diubah)</label>
                <input type="password" name="password" class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-indigo-500">
            </div>
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Role</label>
                    <select name="role_id" id="edit_user_role" required class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-indigo-500">
                        @foreach($roles as $r)
                        <option value="{{ $r->id }}">{{ $r->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Cabang</label>
                    <select name="branch_id" id="edit_user_branch" class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-indigo-500">
                        <option value="">Semua Cabang</option>
                        @foreach($branches as $b)
                        <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl transition-all">Simpan Perubahan</button>
        </form>
    </div>
</div>

{{-- MODAL TAMBAH ROLE --}}
<div id="modalTambahRole" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-2xl p-6 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-gray-800">Tambah Role</h3>
            <button onclick="document.getElementById('modalTambahRole').classList.add('hidden')" class="text-gray-400 hover:text-red-500"><i class="fa fa-times"></i></button>
        </div>
        <form action="{{ route('role.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Nama Role</label>
                    <input type="text" name="name" required class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Warna Badge</label>
                    <select name="color" class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-indigo-500">
                        <option value="gray">Gray</option>
                        <option value="red">Red</option>
                        <option value="orange">Orange</option>
                        <option value="yellow">Yellow</option>
                        <option value="green">Green</option>
                        <option value="teal">Teal</option>
                        <option value="blue">Blue</option>
                        <option value="indigo">Indigo</option>
                        <option value="purple">Purple</option>
                        <option value="pink">Pink</option>
                    </select>
                </div>
            </div>
            <h4 class="font-bold text-gray-800 mb-3 text-sm">Hak Akses (Permissions)</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                @foreach($permissionGroups as $group => $perms)
                <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                    <h5 class="text-xs font-bold text-gray-800 mb-2">{{ $group }}</h5>
                    <div class="flex flex-col gap-1.5">
                        @foreach($perms as $p)
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="permissions[]" value="{{ strtolower(str_replace(' ', '', $group)) }}.{{ $p }}" class="w-4 h-4 text-indigo-600 rounded border-gray-300">
                            <span class="text-xs text-gray-600 uppercase font-medium">{{ $p }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
            <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl transition-all">Simpan Role</button>
        </form>
    </div>
</div>

{{-- MODAL EDIT ROLE --}}
<div id="modalEditRole" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-2xl p-6 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-gray-800">Edit Role</h3>
            <button onclick="document.getElementById('modalEditRole').classList.add('hidden')" class="text-gray-400 hover:text-red-500"><i class="fa fa-times"></i></button>
        </div>
        <form id="formEditRole" method="POST">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Nama Role</label>
                    <input type="text" name="name" id="edit_role_name" required class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Warna Badge</label>
                    <select name="color" id="edit_role_color" class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-indigo-500">
                        <option value="gray">Gray</option>
                        <option value="red">Red</option>
                        <option value="orange">Orange</option>
                        <option value="yellow">Yellow</option>
                        <option value="green">Green</option>
                        <option value="teal">Teal</option>
                        <option value="blue">Blue</option>
                        <option value="indigo">Indigo</option>
                        <option value="purple">Purple</option>
                        <option value="pink">Pink</option>
                    </select>
                </div>
            </div>
            <h4 class="font-bold text-gray-800 mb-3 text-sm">Hak Akses (Permissions)</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                @foreach($permissionGroups as $group => $perms)
                <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                    <h5 class="text-xs font-bold text-gray-800 mb-2">{{ $group }}</h5>
                    <div class="flex flex-col gap-1.5">
                        @foreach($perms as $p)
                        @php $permVal = strtolower(str_replace(' ', '', $group)) . '.' . $p; @endphp
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="permissions[]" value="{{ $permVal }}" class="w-4 h-4 text-indigo-600 rounded border-gray-300 edit-role-perm">
                            <span class="text-xs text-gray-600 uppercase font-medium">{{ $p }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
            <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl transition-all">Simpan Perubahan</button>
        </form>
    </div>
</div>

</main>
        </div>
    </div>

<script>
    function filterPengguna() {
        const search = document.getElementById('searchPengguna').value.toLowerCase();
        const role = document.getElementById('filterRolePengguna').value.toLowerCase();
        
        document.querySelectorAll('.row-pengguna').forEach(row => {
            const matchSearch = row.dataset.name.includes(search) || row.dataset.email.includes(search);
            const matchRole = !role || row.dataset.role === role;
            row.style.display = (matchSearch && matchRole) ? '' : 'none';
        });
    }

    function editPengguna(id, name, email, role_id, branch_id) {
        document.getElementById('formEditPengguna').action = '/user-update/' + id;
        document.getElementById('edit_user_name').value = name;
        document.getElementById('edit_user_email').value = email;
        document.getElementById('edit_user_role').value = role_id;
        document.getElementById('edit_user_branch').value = branch_id;
        document.getElementById('modalEditPengguna').classList.remove('hidden');
    }

    function editRole(id, name, color, permissions) {
        document.getElementById('formEditRole').action = '/role-update/' + id;
        document.getElementById('edit_role_name').value = name;
        document.getElementById('edit_role_color').value = color;
        
        document.querySelectorAll('.edit-role-perm').forEach(cb => {
            cb.checked = permissions.includes(cb.value);
        });

        document.getElementById('modalEditRole').classList.remove('hidden');
    }
    

    // ============================================================
    // CHARTS
    // ============================================================

    const trendCtx = document.getElementById('trendChart');
    if (trendCtx) {
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: ['Sep', 'Okt', 'Nov', 'Des', 'Jan', 'Feb'],
                datasets: [{
                    label: 'Trend Pembelian',
                    data: [0, 0, 0, 0, 0, 0],
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, grid: { display: false } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    const categoryCtx = document.getElementById('categoryChart');
    if (categoryCtx) {
        const labelsKategori = @json($catLabels);
        const dataStok = @json($catStocks);
        const totalStok = dataStok.reduce((a, b) => a + b, 0);
        const labelsWithNumbers = labelsKategori.map((label, i) => `${label}: ${dataStok[i]} Unit`);

        new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: labelsKategori.length > 0 ? labelsWithNumbers : ['Belum ada data'],
                datasets: [{
                    data: totalStok > 0 ? dataStok : [100],
                    backgroundColor: ['#4f46e5', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6'],
                    borderWidth: 0,
                    cutout: '70%'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true, padding: 20, font: { size: 12, weight: 'bold' }, color: '#374151' }
                    },
                    tooltip: {
                        enabled: true,
                        callbacks: { label: (ctx) => ` Total Stok: ${ctx.raw} Unit` }
                    }
                }
            }
        });
    }

    // ============================================================
    // DATA GLOBAL
    // ============================================================

    const produkList = @json($produkList ?? []);
    const produkTransferList = produkList;

    // ============================================================
    // FUNGSI EDIT MODAL
    // ============================================================

    function editBranch(branch) {
        document.getElementById('edit_name').value = branch.name;
        document.getElementById('edit_code').value = branch.code;
        document.getElementById('edit_city').value = branch.city;
        document.getElementById('formEditBranch').action = '/branch-update/' + branch.id;
        document.getElementById('modalEditBranch').classList.remove('hidden');
    }

    function editCategory(category) {
        document.getElementById('edit_cat_name').value = category.name;
        document.getElementById('edit_cat_description').value = category.description ?? '';
        document.getElementById('edit_cat_parent').value = category.parent_id ?? '';
        document.getElementById('formEditCategory').action = '/category-update/' + category.id;
        document.getElementById('modalEditCategory').classList.remove('hidden');
    }

    function editProduct(product) {
        document.getElementById('edit_prod_name').value = product.name;
        document.getElementById('edit_prod_sku').value = product.sku;
        document.getElementById('edit_prod_category').value = product.category ?? '';
        document.getElementById('edit_prod_location').value = product.location ?? '';
        document.getElementById('edit_prod_purchase').value = product.purchase_price ?? 0;
        document.getElementById('edit_prod_selling').value = product.selling_price ?? 0;
        document.getElementById('edit_prod_stock').value = product.stock;
        document.getElementById('formEditProduct').action = '/products-update/' + product.id;
        document.getElementById('modalEditProduct').classList.remove('hidden');
    }

    function editSupplier(supplier) {
        document.getElementById('edit_sup_name').value = supplier.name;
        document.getElementById('edit_sup_code').value = supplier.code;
        document.getElementById('edit_sup_pic').value = supplier.pic_name ?? '';
        document.getElementById('edit_sup_phone').value = supplier.phone ?? '';
        document.getElementById('edit_sup_email').value = supplier.email ?? '';
        document.getElementById('edit_sup_city').value = supplier.city ?? '';
        document.getElementById('edit_sup_terms').value = supplier.terms ?? '';
        document.getElementById('formEditSupplier').action = '/supplier-update/' + supplier.id;
        document.getElementById('modalEditSupplier').classList.remove('hidden');
    }

    function editWarehouse(w) {
        document.getElementById('edit_wh_name').value = w.name;
        document.getElementById('edit_wh_code').value = w.code;
        document.getElementById('edit_wh_branch').value = w.branch_id ?? '';
        document.getElementById('edit_wh_city').value = w.city ?? '';
        document.getElementById('edit_wh_manager').value = w.manager ?? '';
        document.getElementById('formEditWarehouse').action = '/warehouse-update/' + w.id;
        document.getElementById('modalEditWarehouse').classList.remove('hidden');
    }

    function editRack(rack) {
        document.getElementById('edit_rack_code').value = rack.code;
        document.getElementById('edit_rack_name').value = rack.name;
        document.getElementById('edit_rack_warehouse').value = rack.warehouse_id ?? '';
        document.getElementById('edit_rack_location').value = rack.location ?? '';
        document.getElementById('edit_rack_capacity').value = rack.capacity ?? '';
        document.getElementById('formEditRack').action = '/rack-update/' + rack.id;
        document.getElementById('modalEditRack').classList.remove('hidden');
    }

    function editJasa(sv) {
        document.getElementById('edit_jasa_name').value = sv.name;
        document.getElementById('edit_jasa_sku').value = sv.sku ?? '';
        document.getElementById('edit_jasa_category').value = sv.category ?? '';
        document.getElementById('edit_jasa_type').value = sv.type ?? '';
        document.getElementById('edit_jasa_estimation').value = sv.estimation ?? '';
        document.getElementById('edit_jasa_cost').value = sv.production_cost ?? 0;
        document.getElementById('edit_jasa_price').value = sv.selling_price ?? 0;
        document.getElementById('edit_jasa_status').value = sv.status ?? 'aktif';
        document.getElementById('formEditJasa').action = '/service-update/' + sv.id;
        document.getElementById('modalEditJasa').classList.remove('hidden');
    }

    function editTeknisi(m) {
        document.getElementById('edit_mek_name').value = m.name;
        document.getElementById('edit_mek_phone').value = m.phone ?? '';
        document.getElementById('edit_mek_type').value = m.type ?? 'Internal';
        document.getElementById('edit_mek_branch').value = m.branch_id ?? '';
        document.getElementById('edit_mek_spec').value = m.specialization ?? '';
        document.getElementById('edit_mek_jobs').value = m.active_jobs ?? 0;
        document.getElementById('edit_mek_address').value = m.address ?? '';
        document.getElementById('edit_mek_status').value = m.status ?? 'aktif';
        document.getElementById('formEditTeknisi').action = '/mechanic-update/' + m.id;
        document.getElementById('modalEditTeknisi').classList.remove('hidden');
    }

    // ============================================================
    // FUNGSI FILTER TABEL
    // ============================================================

    function filterJasa() {
        const search = document.getElementById('searchJasa')?.value.toLowerCase() ?? '';
        const kategori = document.getElementById('filterKategoriJasa')?.value.toLowerCase() ?? '';
        document.querySelectorAll('.jasa-row').forEach(row => {
            const matchSearch = row.dataset.name.includes(search) || row.dataset.sku.includes(search);
            const matchKategori = !kategori || row.dataset.kategori.toLowerCase() === kategori;
            row.style.display = (matchSearch && matchKategori) ? '' : 'none';
        });
    }

    function filterRak() {
        const search = document.getElementById('searchRak')?.value.toLowerCase() ?? '';
        const gudang = document.getElementById('filterGudang')?.value.toLowerCase() ?? '';
        document.querySelectorAll('.rack-row').forEach(row => {
            const matchSearch = row.dataset.name.includes(search) || row.dataset.code.includes(search);
            const matchGudang = !gudang || row.dataset.gudang.toLowerCase() === gudang;
            row.style.display = (matchSearch && matchGudang) ? '' : 'none';
        });
    }

    function filterTeknisi() {
        const search = document.getElementById('searchTeknisi')?.value.toLowerCase() ?? '';
        const jenis = document.getElementById('filterJenisTeknisi')?.value ?? '';
        const cabang = document.getElementById('filterCabangTeknisi')?.value.toLowerCase() ?? '';
        document.querySelectorAll('.Teknisi-row').forEach(row => {
            const matchSearch = row.dataset.name.includes(search) || row.dataset.phone.includes(search);
            const matchJenis = !jenis || row.dataset.jenis === jenis;
            const matchCabang = !cabang || row.dataset.cabang.toLowerCase() === cabang;
            row.style.display = (matchSearch && matchJenis && matchCabang) ? '' : 'none';
        });
    }

    function filterStok() {
        const search = document.getElementById('searchStok')?.value.toLowerCase() ?? '';
        const gudang = document.getElementById('filterGudangStok')?.value.toLowerCase() ?? '';
        const status = document.getElementById('filterStatusStok')?.value ?? '';
        document.querySelectorAll('.stok-row').forEach(row => {
            const matchSearch = row.dataset.name.includes(search) || row.dataset.sku.includes(search);
            const matchGudang = !gudang || row.dataset.gudang.includes(gudang);
            const matchStatus = !status || row.dataset.status === status;
            row.style.display = (matchSearch && matchGudang && matchStatus) ? '' : 'none';
        });
    }

    function filterPenyesuaian() {
        const search = document.getElementById('searchPenyesuaian')?.value.toLowerCase() ?? '';
        const status = document.getElementById('filterStatusPenyesuaian')?.value ?? '';
        document.querySelectorAll('.penyesuaian-row').forEach(row => {
            const matchSearch = row.dataset.number.includes(search);
            const matchStatus = !status || row.dataset.status === status;
            row.style.display = (matchSearch && matchStatus) ? '' : 'none';
        });
    }

    function filterTransfer() {
        const search = document.getElementById('searchTransfer')?.value.toLowerCase() ?? '';
        const status = document.getElementById('filterStatusTransfer')?.value ?? '';
        document.querySelectorAll('.transfer-row').forEach(row => {
            const matchSearch = row.dataset.number.includes(search);
            const matchStatus = !status || row.dataset.status === status;
            row.style.display = (matchSearch && matchStatus) ? '' : 'none';
        });
    }

    function filterPO() {
        const search = document.getElementById('searchPO')?.value.toLowerCase() ?? '';
        const supplier = document.getElementById('filterSupplierPO')?.value.toLowerCase() ?? '';
        const status = document.getElementById('filterStatusPO')?.value ?? '';
        document.querySelectorAll('.po-row').forEach(row => {
            const matchSearch = row.dataset.po.includes(search);
            const matchSupplier = !supplier || row.dataset.supplier.includes(supplier);
            const matchStatus = !status || row.dataset.status === status;
            row.style.display = (matchSearch && matchSupplier && matchStatus) ? '' : 'none';
        });
    }

    function filterGR() {
        const search = document.getElementById('searchGR')?.value.toLowerCase() ?? '';
        document.querySelectorAll('.gr-row').forEach(row => {
            const match = row.dataset.number.includes(search) || row.dataset.po.includes(search);
            row.style.display = match ? '' : 'none';
        });
    }

    function filterHutang() {
        const search = document.getElementById('searchHutang')?.value.toLowerCase() ?? '';
        const status = document.getElementById('filterStatusHutang')?.value ?? '';
        document.querySelectorAll('.hutang-row').forEach(row => {
            const matchSearch = row.dataset.supplier.includes(search) || row.dataset.po.includes(search);
            const matchStatus = !status || row.dataset.status === status;
            row.style.display = (matchSearch && matchStatus) ? '' : 'none';
        });
    }

    function filterTrx() {
        const q = document.getElementById('searchTrx')?.value.toLowerCase() ?? '';
        document.querySelectorAll('.trx-row').forEach(row => {
            row.style.display = row.dataset.invoice.includes(q) ? '' : 'none';
        });
    }

    // ─── LAPORAN STOK ─────────────────────────────────────────
    function filterLapStok() {
        const search   = document.getElementById('searchLapStok')?.value.toLowerCase() ?? '';
        const gudang   = document.getElementById('filterGudangLap')?.value ?? '';
        const kategori = document.getElementById('filterKategoriLap')?.value ?? '';
        const status   = document.getElementById('filterStatusLap')?.value ?? '';

        document.querySelectorAll('.lap-stok-row').forEach(row => {
            const matchSearch   = row.dataset.name.includes(search) || row.dataset.sku.includes(search);
            const matchGudang   = !gudang   || row.dataset.gudang.includes(gudang);
            const matchKategori = !kategori || row.dataset.kategori.includes(kategori);
            const matchStatus   = !status   || row.dataset.status === status;
            row.style.display   = (matchSearch && matchGudang && matchKategori && matchStatus) ? '' : 'none';
        });
    }

    // ─── LAPORAN PEMBELIAN ────────────────────────────────────
    function filterLapBeli() {
        const search   = document.getElementById('searchLapBeli')?.value.toLowerCase() ?? '';
        const supplier = document.getElementById('filterSupplierLap')?.value ?? '';
        const status   = document.getElementById('filterStatusLapBeli')?.value ?? '';
        const dari     = document.getElementById('filterLapBeliDari')?.value ?? '';
        const sampai   = document.getElementById('filterLapBeliSampai')?.value ?? '';

        document.querySelectorAll('.lap-beli-row').forEach(row => {
            const matchSearch   = row.dataset.po.includes(search) || row.dataset.supplier.includes(search);
            const matchSupplier = !supplier || row.dataset.supplier.includes(supplier);
            const matchStatus   = !status   || row.dataset.status === status;
            const tanggal       = row.dataset.tanggal ?? '';
            const matchDari     = !dari     || tanggal >= dari;
            const matchSampai   = !sampai   || tanggal <= sampai;
            row.style.display   = (matchSearch && matchSupplier && matchStatus && matchDari && matchSampai) ? '' : 'none';
        });
    }

    // ============================================================
    // PURCHASE ORDER - BUAT BARU
    // ============================================================

    let poItemCount = 0;

    function tambahBarisPO() {
        const emptyRow = document.getElementById('poEmptyRow');
        if (emptyRow) emptyRow.remove();

        const tbody = document.getElementById('poItemsBody');
        const index = poItemCount++;

        const options = produkList.map(p =>
            `<option value="${p.id}" data-price="${p.purchase_price ?? 0}">${p.name} (${p.sku})</option>`
        ).join('');

        const row = document.createElement('tr');
        row.id = `poRow_${index}`;
        row.className = 'border-b border-gray-100';
        row.innerHTML = `
        <td class="p-2">
            <select name="products[${index}][id]" onchange="onPilihProdukPO(this, ${index})"
                class="w-full bg-white border border-gray-200 p-2 rounded-xl text-xs outline-none">
                <option value="">-- Pilih --</option>
                ${options}
            </select>
        </td>
        <td class="p-2">
            <input type="number" name="products[${index}][qty]" value="1" min="1"
                onchange="updateSubtotalPO(${index})"
                class="w-full bg-white border border-gray-200 p-2 rounded-xl text-xs text-center outline-none">
        </td>
        <td class="p-2">
            <input type="number" name="products[${index}][price]" value="0" min="0"
                id="poPrice_${index}" onchange="updateSubtotalPO(${index})"
                class="w-full bg-white border border-gray-200 p-2 rounded-xl text-xs text-center outline-none">
        </td>
        <td class="p-2 text-center text-xs font-bold text-gray-700" id="poSubtotal_${index}">Rp 0</td>
        <td class="p-2 text-center">
            <button type="button" onclick="hapusBarisPO(${index})" class="text-red-400 hover:text-red-600">
                <i class="fa fa-times text-xs"></i>
            </button>
        </td>
    `;
        tbody.appendChild(row);
    }

    function onPilihProdukPO(select, index) {
        const price = select.options[select.selectedIndex].dataset.price ?? 0;
        document.getElementById(`poPrice_${index}`).value = price;
        updateSubtotalPO(index);
    }

    function updateSubtotalPO(index) {
        const row = document.getElementById(`poRow_${index}`);
        if (!row) return;
        const qty = parseFloat(row.querySelector('[name*="[qty]"]').value) || 0;
        const price = parseFloat(row.querySelector('[name*="[price]"]').value) || 0;
        document.getElementById(`poSubtotal_${index}`).textContent =
            'Rp ' + (qty * price).toLocaleString('id-ID');
        updateTotalPO();
    }

    function hapusBarisPO(index) {
        document.getElementById(`poRow_${index}`)?.remove();
        updateTotalPO();
    }

    function updateTotalPO() {
        let total = 0;
        document.querySelectorAll('[id^="poSubtotal_"]').forEach(el => {
            total += parseInt(el.textContent.replace(/[^0-9]/g, '')) || 0;
        });
        const el = document.getElementById('poTotalDisplay');
        if (el) el.textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    // ============================================================
    // PURCHASE ORDER - LIHAT DETAIL
    // ============================================================

    function lihatPO(po) {
        const statusColors = {
            draft: 'bg-gray-100 text-gray-600',
            disetujui: 'bg-blue-50 text-blue-600',
            sebagian: 'bg-yellow-50 text-yellow-600',
            selesai: 'bg-green-50 text-green-600',
            dibatalkan: 'bg-red-50 text-red-500',
        };

        document.getElementById('detail_po_number').textContent = po.po_number;

        const tgl = po.order_date ? new Date(po.order_date).toLocaleDateString('id-ID', {
            day: '2-digit', month: 'long', year: 'numeric'
        }) : '-';
        document.getElementById('detail_po_date').textContent = tgl;

        document.getElementById('detail_po_supplier').textContent = po.supplier?.name ?? '-';
        document.getElementById('detail_po_creator').textContent = po.created_by ?? '-';

        const eta = po.estimated_arrive ? new Date(po.estimated_arrive).toLocaleDateString('id-ID', {
            day: '2-digit', month: 'long', year: 'numeric'
        }) : '-';
        document.getElementById('detail_po_arrive').textContent = eta;

        const badge = document.getElementById('detail_po_status');
        badge.textContent = po.status.charAt(0).toUpperCase() + po.status.slice(1);
        badge.className = 'px-3 py-1 rounded-lg text-xs font-bold uppercase ' +
            (statusColors[po.status] ?? 'bg-gray-100 text-gray-600');

        const notesEl = document.getElementById('detail_po_notes');
        if (po.notes) {
            notesEl.textContent = 'Catatan: ' + po.notes;
            notesEl.classList.remove('hidden');
        } else {
            notesEl.classList.add('hidden');
        }

        const items = po.items ?? [];
        let totalHitung = 0;

        const tbody = document.getElementById('detail_po_items');
        tbody.innerHTML = items.map(item => {
            const qty = parseInt(item.qty) || 0;
            const price = parseFloat(item.price) || 0;
            const subtotal = qty * price;
            totalHitung += subtotal;

            return `
            <tr class="border-b border-gray-50">
                <td class="py-3">
                    <p class="font-bold text-gray-800">${item.product?.name ?? '-'}</p>
                    <p class="text-[10px] text-gray-400">${item.product?.sku ?? ''}</p>
                </td>
                <td class="py-3 text-center">${qty}</td>
                <td class="py-3 text-center">${item.qty_received ?? 0}</td>
                <td class="py-3 text-center">Rp ${price.toLocaleString('id-ID')}</td>
                <td class="py-3 text-right font-bold">Rp ${subtotal.toLocaleString('id-ID')}</td>
            </tr>
        `;
        }).join('');

        document.getElementById('detail_po_total').textContent =
            'Rp ' + totalHitung.toLocaleString('id-ID');

        document.getElementById('modalDetailPO').classList.remove('hidden');
    }

    // ============================================================
    // PURCHASE ORDER - EDIT
    // ============================================================

    let poEditItemCount = 0;

    function editPO(po) {
        document.getElementById('formEditPO').action = '/po-update/' + po.id;
        document.getElementById('edit_po_supplier').value = po.supplier_id;
        document.getElementById('edit_po_order_date').value = po.order_date;
        document.getElementById('edit_po_estimated').value = po.estimated_arrive ?? '';
        document.getElementById('edit_po_notes').value = po.notes ?? '';

        document.getElementById('editPoItemsBody').innerHTML = '';
        poEditItemCount = 0;

        (po.items ?? []).forEach(item => tambahBarisEditPO(item));
        updateTotalEditPO();
        document.getElementById('modalEditPO').classList.remove('hidden');
    }

    function tambahBarisEditPO(existingItem = null) {
        const tbody = document.getElementById('editPoItemsBody');
        const index = poEditItemCount++;

        const options = produkList.map(p =>
            `<option value="${p.id}" data-price="${p.purchase_price ?? 0}"
            ${existingItem && existingItem.product_id == p.id ? 'selected' : ''}>
            ${p.name} (${p.sku})
        </option>`
        ).join('');

        const qty = existingItem?.qty ?? 1;
        const price = existingItem?.price ?? 0;
        const subtotal = qty * price;

        const row = document.createElement('tr');
        row.id = `editPoRow_${index}`;
        row.className = 'border-b border-gray-100';
        row.innerHTML = `
        <td class="p-2">
            <select name="products[${index}][id]" onchange="onPilihProdukEditPO(this, ${index})"
                class="w-full bg-white border border-gray-200 p-2 rounded-xl text-xs outline-none">
                <option value="">-- Pilih --</option>
                ${options}
            </select>
        </td>
        <td class="p-2">
            <input type="number" name="products[${index}][qty]" value="${qty}" min="1"
                onchange="updateSubtotalEditPO(${index})"
                class="w-full bg-white border border-gray-200 p-2 rounded-xl text-xs text-center outline-none">
        </td>
        <td class="p-2">
            <input type="number" name="products[${index}][price]" value="${price}" min="0"
                id="editPoPrice_${index}" onchange="updateSubtotalEditPO(${index})"
                class="w-full bg-white border border-gray-200 p-2 rounded-xl text-xs text-center outline-none">
        </td>
        <td class="p-2 text-center text-xs font-bold text-gray-700" id="editPoSubtotal_${index}">
            Rp ${subtotal.toLocaleString('id-ID')}
        </td>
        <td class="p-2 text-center">
            <button type="button" onclick="hapusBarisEditPO(${index})" class="text-red-400 hover:text-red-600">
                <i class="fa fa-times text-xs"></i>
            </button>
        </td>
    `;
        tbody.appendChild(row);
    }

    function onPilihProdukEditPO(select, index) {
        const price = select.options[select.selectedIndex].dataset.price ?? 0;
        document.getElementById(`editPoPrice_${index}`).value = price;
        updateSubtotalEditPO(index);
    }

    function updateSubtotalEditPO(index) {
        const row = document.getElementById(`editPoRow_${index}`);
        if (!row) return;
        const qty = parseFloat(row.querySelector('[name*="[qty]"]').value) || 0;
        const price = parseFloat(row.querySelector('[name*="[price]"]').value) || 0;
        document.getElementById(`editPoSubtotal_${index}`).textContent =
            'Rp ' + (qty * price).toLocaleString('id-ID');
        updateTotalEditPO();
    }

    function hapusBarisEditPO(index) {
        document.getElementById(`editPoRow_${index}`)?.remove();
        updateTotalEditPO();
    }

    function updateTotalEditPO() {
        let total = 0;
        document.querySelectorAll('[id^="editPoSubtotal_"]').forEach(el => {
            total += parseInt(el.textContent.replace(/[^0-9]/g, '')) || 0;
        });
        const el = document.getElementById('editPoTotalDisplay');
        if (el) el.textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    // ============================================================
    // PENERIMAAN BARANG
    // ============================================================

    function loadItemsPO(select) {
        const opt = select.options[select.selectedIndex];
        const items = JSON.parse(opt.dataset.items ?? '[]');
        const tbody = document.getElementById('grItemsBody');

        if (!items.length) {
            tbody.innerHTML = `<tr><td colspan="6" class="p-6 text-center text-gray-400 text-xs italic">
            Tidak ada item pada PO ini</td></tr>`;
            return;
        }

        tbody.innerHTML = items.map((item, i) => `
        <tr class="border-b border-gray-100">
            <td class="p-2">
                <input type="hidden" name="items[${i}][product_id]" value="${item.product_id}">
                <p class="font-bold text-gray-800 text-xs">${item.product_name}</p>
                <p class="text-[10px] text-gray-400 font-mono">${item.product_sku}</p>
            </td>
            <td class="p-2 text-center text-xs font-bold text-gray-600">${item.qty}</td>
            <td class="p-2 text-center text-xs text-gray-500">${item.qty_received}</td>
            <td class="p-2 text-center">
                <span class="font-bold text-xs ${item.sisa > 0 ? 'text-orange-500' : 'text-green-600'}">${item.sisa}</span>
            </td>
            <td class="p-2">
                <input type="number" name="items[${i}][qty_received]"
                    min="1" max="${item.sisa}" value="${item.sisa}"
                    class="w-full bg-white border border-gray-200 p-2 rounded-xl text-xs text-center outline-none"
                    ${item.sisa === 0 ? 'disabled' : 'required'}>
            </td>
            <td class="p-2">
                <input type="text" name="items[${i}][note]" placeholder="Opsional"
                    class="w-full bg-white border border-gray-200 p-2 rounded-xl text-xs outline-none">
            </td>
        </tr>
    `).join('');
    }

    async function lihatGR(id) {
        document.getElementById('modalDetailGR').classList.remove('hidden');
        document.getElementById('detail_gr_items').innerHTML = `
        <tr><td colspan="2" class="py-10 text-center text-gray-300 text-sm italic">
            <i class="fa fa-spinner fa-spin mr-2"></i> Memuat...
        </td></tr>`;
        try {
            const res = await fetch(`/gr-show/${id}`);
            const d = await res.json();

            document.getElementById('detail_gr_number').textContent = d.gr_number;
            document.getElementById('detail_gr_date').textContent =
                new Date(d.received_date).toLocaleDateString('id-ID', {
                    day: '2-digit', month: 'long', year: 'numeric'
                });
            document.getElementById('detail_gr_po').textContent = d.purchase_order?.po_number ?? '-';
            document.getElementById('detail_gr_supplier').textContent = d.purchase_order?.supplier?.name ?? '-';
            document.getElementById('detail_gr_gudang').textContent = d.warehouse?.name ?? '-';
            document.getElementById('detail_gr_by').textContent = d.received_by;

            const notesEl = document.getElementById('detail_gr_notes');
            if (d.notes) {
                notesEl.textContent = 'Catatan: ' + d.notes;
                notesEl.classList.remove('hidden');
            } else {
                notesEl.classList.add('hidden');
            }

            document.getElementById('detail_gr_items').innerHTML = d.items.map(item => `
            <tr class="border-b border-gray-50 hover:bg-gray-50/50">
                <td class="py-4 px-6">
                    <p class="font-bold text-gray-800 text-sm">${item.product?.name ?? '-'}</p>
                    <p class="text-[10px] text-gray-400 font-mono mt-0.5">${item.product?.sku ?? ''}</p>
                </td>
                <td class="py-4 px-6 text-right">
                    <span class="text-lg font-black text-green-500">+${item.qty_received}</span>
                </td>
            </tr>
        `).join('');

        } catch (e) {
            document.getElementById('detail_gr_items').innerHTML = `
            <tr><td colspan="2" class="py-10 text-center text-red-400 text-sm">Gagal memuat data</td></tr>`;
        }
    }

    // ============================================================
    // PENYESUAIAN STOK
    // ============================================================

    let itemPenyesuaianCount = 0;

    function tambahItemPenyesuaian() {
        const body = document.getElementById('itemPenyesuaianBody');
        const emptyRow = document.getElementById('emptyItemRow');
        if (emptyRow) emptyRow.remove();

        const idx = itemPenyesuaianCount++;
        const options = produkList.map(p =>
            `<option value="${p.id}" data-stock="${p.stock}" data-unit="${p.unit ?? ''}">${p.name} (${p.sku}) - Stok: ${p.stock}</option>`
        ).join('');

        const tr = document.createElement('tr');
        tr.className = 'border-t border-gray-100';
        tr.id = `item-row-${idx}`;
        tr.innerHTML = `
        <td class="p-2">
            <select name="items[${idx}][product_id]" onchange="updateStokSekarang(this, ${idx})"
                class="w-full bg-white border border-gray-200 p-2 rounded-xl text-sm outline-none" required>
                <option value="">-- Pilih Produk --</option>
                ${options}
            </select>
        </td>
        <td class="p-2 text-center">
            <span id="stok-sekarang-${idx}" class="text-sm font-bold text-gray-500">-</span>
            <span id="unit-label-${idx}" class="text-[10px] text-gray-400"></span>
        </td>
        <td class="p-2">
            <input type="number" name="items[${idx}][qty_after]" id="qty-after-${idx}"
                min="0" placeholder="0" onchange="hitungSelisih(${idx})"
                class="w-full bg-white border border-gray-200 p-2 rounded-xl text-sm text-center outline-none" required>
        </td>
        <td class="p-2 text-center">
            <span id="selisih-${idx}" class="text-sm font-bold text-gray-400">-</span>
        </td>
        <td class="p-2">
            <input type="text" name="items[${idx}][note]" placeholder="Catatan..."
                class="w-full bg-white border border-gray-200 p-2 rounded-xl text-sm outline-none">
        </td>
        <td class="p-2 text-center">
            <button type="button" onclick="hapusItemPenyesuaian(${idx})"
                class="text-gray-300 hover:text-red-500 transition-all">
                <i class="fa fa-times"></i>
            </button>
        </td>
    `;
        body.appendChild(tr);
    }

    function updateStokSekarang(select, idx) {
        const opt = select.options[select.selectedIndex];
        document.getElementById(`stok-sekarang-${idx}`).textContent = opt.dataset.stock ?? '-';
        document.getElementById(`unit-label-${idx}`).textContent = ' ' + (opt.dataset.unit ?? '');
        hitungSelisih(idx);
    }

    function hitungSelisih(idx) {
        const stok = parseInt(document.getElementById(`stok-sekarang-${idx}`).textContent) || 0;
        const qtyBaru = parseInt(document.getElementById(`qty-after-${idx}`).value) || 0;
        const diff = qtyBaru - stok;
        const el = document.getElementById(`selisih-${idx}`);
        el.textContent = (diff >= 0 ? '+' : '') + diff;
        el.className = `text-sm font-bold ${diff > 0 ? 'text-green-600' : diff < 0 ? 'text-red-500' : 'text-gray-400'}`;
    }

    function hapusItemPenyesuaian(idx) {
        document.getElementById(`item-row-${idx}`)?.remove();
        if (!document.querySelector('#itemPenyesuaianBody tr')) {
            document.getElementById('itemPenyesuaianBody').innerHTML = `
            <tr id="emptyItemRow">
                <td colspan="6" class="p-6 text-center text-gray-300 text-sm italic">
                    Klik "+ Tambah Item" untuk menambahkan produk
                </td>
            </tr>`;
        }
    }

    // ============================================================
    // TRANSFER GUDANG
    // ============================================================

    let itemTransferCount = 0;

    function validateGudang() {
        const from = document.getElementById('fromWarehouse').value;
        const to = document.getElementById('toWarehouse').value;
        const err = document.getElementById('gudangError');
        const same = from && to && from === to;
        err.classList.toggle('hidden', !same);
        return !same;
    }

    function tambahItemTransfer() {
        const body = document.getElementById('itemTransferBody');
        const emptyRow = document.getElementById('emptyItemTransferRow');
        if (emptyRow) emptyRow.remove();

        const idx = itemTransferCount++;
        const options = produkList.map(p =>
            `<option value="${p.id}" data-stock="${p.stock}" data-unit="${p.unit ?? ''}">${p.name} (${p.sku}) - Stok: ${p.stock}</option>`
        ).join('');

        const tr = document.createElement('tr');
        tr.className = 'border-t border-gray-100';
        tr.id = `transfer-row-${idx}`;
        tr.innerHTML = `
        <td class="p-2">
            <select name="items[${idx}][product_id]" onchange="updateStokTransfer(this, ${idx})"
                class="w-full bg-white border border-gray-200 p-2 rounded-xl text-sm outline-none" required>
                <option value="">-- Pilih Produk --</option>
                ${options}
            </select>
        </td>
        <td class="p-2 text-center">
            <span id="stok-transfer-${idx}" class="text-sm font-bold text-gray-500">-</span>
            <span id="unit-transfer-${idx}" class="text-[10px] text-gray-400"></span>
        </td>
        <td class="p-2">
            <input type="number" name="items[${idx}][qty]" id="qty-transfer-${idx}"
                min="1" placeholder="0" onchange="validateQtyTransfer(${idx})"
                class="w-full bg-white border border-gray-200 p-2 rounded-xl text-sm text-center outline-none" required>
        </td>
        <td class="p-2">
            <input type="text" name="items[${idx}][note]" placeholder="Catatan..."
                class="w-full bg-white border border-gray-200 p-2 rounded-xl text-sm outline-none">
        </td>
        <td class="p-2 text-center">
            <button type="button" onclick="hapusItemTransfer(${idx})"
                class="text-gray-300 hover:text-red-500 transition-all">
                <i class="fa fa-times"></i>
            </button>
        </td>
    `;
        body.appendChild(tr);
    }

    function updateStokTransfer(select, idx) {
        const opt = select.options[select.selectedIndex];
        document.getElementById(`stok-transfer-${idx}`).textContent = opt.dataset.stock ?? '-';
        document.getElementById(`unit-transfer-${idx}`).textContent = ' ' + (opt.dataset.unit ?? '');
        validateQtyTransfer(idx);
    }

    function validateQtyTransfer(idx) {
        const stok = parseInt(document.getElementById(`stok-transfer-${idx}`).textContent) || 0;
        const inp = document.getElementById(`qty-transfer-${idx}`);
        const qty = parseInt(inp.value) || 0;
        inp.classList.toggle('border-red-400', qty > stok);
        inp.title = qty > stok ? 'Qty melebihi stok tersedia!' : '';
    }

    function hapusItemTransfer(idx) {
        document.getElementById(`transfer-row-${idx}`)?.remove();
        if (!document.querySelector('#itemTransferBody tr')) {
            document.getElementById('itemTransferBody').innerHTML = `
            <tr id="emptyItemTransferRow">
                <td colspan="5" class="p-6 text-center text-gray-300 text-sm italic">
                    Klik "+ Tambah Item" untuk menambahkan produk
                </td>
            </tr>`;
        }
    }

    // ============================================================
    // LIHAT RIWAYAT STOK
    // ============================================================

    async function lihatRiwayat(productId, productName, location) {
        document.getElementById('riwayatSubtitle').textContent = `${productName} @ ${location}`;
        document.getElementById('modalRiwayatStok').classList.remove('hidden');
        document.getElementById('riwayatTableBody').innerHTML = `
        <tr><td colspan="5" class="py-10 text-center text-gray-300 text-sm italic">
            <i class="fa fa-spinner fa-spin mr-2"></i> Memuat data...
        </td></tr>`;
        try {
            const res = await fetch(`/stock-history/${productId}`);
            const data = await res.json();
            if (!data.length) {
                document.getElementById('riwayatTableBody').innerHTML = `
                <tr><td colspan="5" class="py-10 text-center text-gray-400 text-sm italic opacity-40">
                    Belum ada riwayat pergerakan stok
                </td></tr>`;
                return;
            }
            document.getElementById('riwayatTableBody').innerHTML = data.map(m => `
            <tr class="hover:bg-gray-50/50">
                <td class="px-6 py-4 text-xs text-gray-500 whitespace-nowrap">
                    ${new Date(m.created_at).toLocaleDateString('id-ID', {
                day: '2-digit', month: 'short', year: 'numeric',
                hour: '2-digit', minute: '2-digit'
            })}
                </td>
                <td class="px-6 py-4 text-center">
                    <span class="px-3 py-1 rounded-lg text-[10px] font-bold uppercase
                        ${m.type === 'masuk' ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-500'}">
                        ${m.type === 'masuk' ? 'Masuk' : 'Keluar'}
                    </span>
                </td>
                <td class="px-6 py-4 text-center font-bold text-sm
                    ${m.type === 'masuk' ? 'text-green-600' : 'text-red-500'}">
                    ${m.type === 'masuk' ? '+' : '-'}${m.qty}
                </td>
                <td class="px-6 py-4 text-center text-xs text-gray-500">${m.stock_before} → ${m.stock_after}</td>
                <td class="px-6 py-4 text-xs text-gray-500">${m.note ?? '-'}</td>
            </tr>
        `).join('');
        } catch (e) {
            document.getElementById('riwayatTableBody').innerHTML = `
            <tr><td colspan="5" class="py-10 text-center text-red-400 text-sm">Gagal memuat data</td></tr>`;
        }
    }

    // ============================================================
    // LIHAT DETAIL PENYESUAIAN STOK
    // ============================================================

    async function lihatDetailPenyesuaian(id) {
        document.getElementById('modalDetailPenyesuaian').classList.remove('hidden');
        document.getElementById('detailAdjContent').innerHTML = `
        <div class="py-10 text-center text-gray-300">
            <i class="fa fa-spinner fa-spin mr-2"></i> Memuat...
        </div>`;
        try {
            const res = await fetch(`/adjustment-show/${id}`);
            const d = await res.json();
            const statusColor = {
                draft: 'bg-gray-100 text-gray-500',
                menunggu: 'bg-yellow-50 text-yellow-600',
                disetujui: 'bg-green-50 text-green-600',
                ditolak: 'bg-red-50 text-red-500',
            };
            document.getElementById('detailAdjNumber').textContent = d.number;
            document.getElementById('detailAdjContent').innerHTML = `
            <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
                <div class="bg-gray-50 p-4 rounded-2xl">
                    <p class="text-[10px] text-gray-400 uppercase font-bold mb-1">Tanggal</p>
                    <p class="font-bold text-gray-800">
                        ${new Date(d.date).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' })}
                    </p>
                </div>
                <div class="bg-gray-50 p-4 rounded-2xl">
                    <p class="text-[10px] text-gray-400 uppercase font-bold mb-1">Gudang</p>
                    <p class="font-bold text-gray-800">${d.warehouse?.name ?? '-'}</p>
                </div>
                <div class="bg-gray-50 p-4 rounded-2xl">
                    <p class="text-[10px] text-gray-400 uppercase font-bold mb-1">Alasan</p>
                    <p class="font-bold text-gray-800 capitalize">${d.reason}</p>
                </div>
                <div class="bg-gray-50 p-4 rounded-2xl">
                    <p class="text-[10px] text-gray-400 uppercase font-bold mb-1">Status</p>
                    <span class="px-3 py-1 rounded-lg text-[10px] font-bold uppercase ${statusColor[d.status] ?? ''}">
                        ${d.status}
                    </span>
                </div>
                ${d.note ? `<div class="col-span-2 bg-gray-50 p-4 rounded-2xl">
                    <p class="text-[10px] text-gray-400 uppercase font-bold mb-1">Catatan</p>
                    <p class="text-gray-700">${d.note}</p>
                </div>` : ''}
                <div class="bg-gray-50 p-4 rounded-2xl">
                    <p class="text-[10px] text-gray-400 uppercase font-bold mb-1">Dibuat Oleh</p>
                    <p class="font-bold text-gray-800">${d.creator?.name ?? '-'}</p>
                </div>
                ${d.approver ? `<div class="bg-gray-50 p-4 rounded-2xl">
                    <p class="text-[10px] text-gray-400 uppercase font-bold mb-1">Disetujui Oleh</p>
                    <p class="font-bold text-gray-800">${d.approver.name}</p>
                </div>` : ''}
            </div>
            <h4 class="text-[10px] font-bold uppercase text-gray-400 mb-3">Item Produk</h4>
            <div class="bg-gray-50 rounded-2xl overflow-hidden border border-gray-100">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] text-gray-400 uppercase border-b border-gray-100">
                            <th class="p-3 font-bold">Produk</th>
                            <th class="p-3 font-bold text-center">Stok Lama</th>
                            <th class="p-3 font-bold text-center">Stok Baru</th>
                            <th class="p-3 font-bold text-center">Selisih</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        ${d.items.map(item => `
                            <tr>
                                <td class="p-3 text-sm font-bold text-gray-800">${item.product?.name ?? '-'}</td>
                                <td class="p-3 text-center text-sm text-gray-500">${item.qty_before}</td>
                                <td class="p-3 text-center text-sm font-bold text-gray-800">${item.qty_after}</td>
                                <td class="p-3 text-center text-sm font-bold ${item.qty_diff >= 0 ? 'text-green-600' : 'text-red-500'}">
                                    ${item.qty_diff >= 0 ? '+' : ''}${item.qty_diff}
                                </td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            </div>
        `;
        } catch (e) {
            document.getElementById('detailAdjContent').innerHTML = `
            <div class="py-10 text-center text-red-400 text-sm">Gagal memuat data</div>`;
        }
    }

    // ============================================================
    // LIHAT DETAIL TRANSFER GUDANG
    // ============================================================

    async function lihatDetailTransfer(id) {
        document.getElementById('modalDetailTransfer').classList.remove('hidden');
        document.getElementById('detailTransferContent').innerHTML = `
        <div class="py-10 text-center text-gray-300">
            <i class="fa fa-spinner fa-spin mr-2"></i> Memuat...
        </div>`;
        try {
            const res = await fetch(`/transfer-show/${id}`);
            const d = await res.json();
            const statusColor = {
                draft: 'bg-gray-100 text-gray-500',
                menunggu: 'bg-yellow-50 text-yellow-600',
                disetujui: 'bg-green-50 text-green-600',
                ditolak: 'bg-red-50 text-red-500',
            };
            document.getElementById('detailTransferNumber').textContent = d.number;
            document.getElementById('detailTransferContent').innerHTML = `
            <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
                <div class="bg-gray-50 p-4 rounded-2xl">
                    <p class="text-[10px] text-gray-400 uppercase font-bold mb-1">Tanggal</p>
                    <p class="font-bold text-gray-800">
                        ${new Date(d.date).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' })}
                    </p>
                </div>
                <div class="bg-gray-50 p-4 rounded-2xl">
                    <p class="text-[10px] text-gray-400 uppercase font-bold mb-1">Status</p>
                    <span class="px-3 py-1 rounded-lg text-[10px] font-bold uppercase ${statusColor[d.status] ?? ''}">
                        ${d.status}
                    </span>
                </div>
                <div class="bg-gray-50 p-4 rounded-2xl">
                    <p class="text-[10px] text-gray-400 uppercase font-bold mb-1">Dari Gudang</p>
                    <p class="font-bold text-gray-800">${d.from_warehouse?.name ?? '-'}</p>
                </div>
                <div class="bg-gray-50 p-4 rounded-2xl">
                    <p class="text-[10px] text-gray-400 uppercase font-bold mb-1">Ke Gudang</p>
                    <p class="font-bold text-gray-800">${d.to_warehouse?.name ?? '-'}</p>
                </div>
                ${d.note ? `<div class="col-span-2 bg-gray-50 p-4 rounded-2xl">
                    <p class="text-[10px] text-gray-400 uppercase font-bold mb-1">Catatan</p>
                    <p class="text-gray-700">${d.note}</p>
                </div>` : ''}
                <div class="bg-gray-50 p-4 rounded-2xl">
                    <p class="text-[10px] text-gray-400 uppercase font-bold mb-1">Dibuat Oleh</p>
                    <p class="font-bold text-gray-800">${d.creator?.name ?? '-'}</p>
                </div>
                ${d.approver ? `<div class="bg-gray-50 p-4 rounded-2xl">
                    <p class="text-[10px] text-gray-400 uppercase font-bold mb-1">Disetujui Oleh</p>
                    <p class="font-bold text-gray-800">${d.approver.name}</p>
                </div>` : ''}
            </div>
            <h4 class="text-[10px] font-bold uppercase text-gray-400 mb-3">Item Produk</h4>
            <div class="bg-gray-50 rounded-2xl overflow-hidden border border-gray-100">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] text-gray-400 uppercase border-b border-gray-100">
                            <th class="p-3 font-bold">Produk</th>
                            <th class="p-3 font-bold text-center">Qty Transfer</th>
                            <th class="p-3 font-bold">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        ${d.items.map(item => `
                            <tr>
                                <td class="p-3 text-sm font-bold text-gray-800">${item.product?.name ?? '-'}</td>
                                <td class="p-3 text-center text-sm font-bold text-indigo-600">${item.qty}</td>
                                <td class="p-3 text-xs text-gray-500">${item.note ?? '-'}</td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            </div>
        `;
        } catch (e) {
            document.getElementById('detailTransferContent').innerHTML = `
            <div class="py-10 text-center text-red-400 text-sm">Gagal memuat data</div>`;
        }
    }

    // ============================================================
    // HUTANG SUPPLIER
    // ============================================================

    function setJatuhTempo(poId) {
        document.getElementById('formSetDueDate').action = '/hutang-due-date/' + poId;
        document.getElementById('modalSetDueDate').classList.remove('hidden');
    }

    function bayarHutang(poId, poNumber, sisa) {
        document.getElementById('formBayarHutang').action = '/hutang-pay/' + poId;
        document.getElementById('bayarPoNumber').textContent = poNumber;
        document.getElementById('bayarSisaHutang').textContent = 'Rp ' + Number(sisa).toLocaleString('id-ID');
        document.getElementById('bayarAmount').max = sisa;
        document.getElementById('modalBayarHutang').classList.remove('hidden');
    }

    async function lihatDetailHutang(id) {
        document.getElementById('modalDetailHutang').classList.remove('hidden');
        document.getElementById('detailHutangPO').textContent = '';
        document.getElementById('detailHutangContent').innerHTML = `
        <div class="py-10 text-center text-gray-300">
            <i class="fa fa-spinner fa-spin mr-2"></i> Memuat...
        </div>`;
        try {
            const res = await fetch(`/hutang-show/${id}`);
            const d = await res.json();

            document.getElementById('detailHutangPO').textContent = d.po_number;

            const statusColor = {
                belum_bayar: 'bg-gray-100 text-gray-500',
                sebagian: 'bg-yellow-50 text-yellow-600',
                lunas: 'bg-green-50 text-green-600',
            };

            const sisa = parseFloat(d.total) - parseFloat(d.paid_amount);

            document.getElementById('detailHutangContent').innerHTML = `
            <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
                <div class="bg-gray-50 p-4 rounded-2xl">
                    <p class="text-[10px] text-gray-400 uppercase font-bold mb-1">Supplier</p>
                    <p class="font-bold text-gray-800">${d.supplier?.name ?? '-'}</p>
                </div>
                <div class="bg-gray-50 p-4 rounded-2xl">
                    <p class="text-[10px] text-gray-400 uppercase font-bold mb-1">Total PO</p>
                    <p class="font-bold text-gray-800">Rp ${parseFloat(d.total).toLocaleString('id-ID')}</p>
                </div>
                <div class="bg-gray-50 p-4 rounded-2xl">
                    <p class="text-[10px] text-gray-400 uppercase font-bold mb-1">Sudah Dibayar</p>
                    <p class="font-bold text-green-600">Rp ${parseFloat(d.paid_amount).toLocaleString('id-ID')}</p>
                </div>
                <div class="bg-gray-50 p-4 rounded-2xl">
                    <p class="text-[10px] text-gray-400 uppercase font-bold mb-1">Sisa Hutang</p>
                    <p class="font-bold text-red-600">Rp ${sisa.toLocaleString('id-ID')}</p>
                </div>
                <div class="bg-gray-50 p-4 rounded-2xl">
                    <p class="text-[10px] text-gray-400 uppercase font-bold mb-1">Jatuh Tempo</p>
                    <p class="font-bold text-gray-800">${d.due_date
                    ? new Date(d.due_date).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' })
                    : '-'
                }</p>
                </div>
                <div class="bg-gray-50 p-4 rounded-2xl">
                    <p class="text-[10px] text-gray-400 uppercase font-bold mb-1">Status</p>
                    <span class="px-3 py-1 rounded-lg text-[10px] font-bold uppercase ${statusColor[d.payment_status] ?? 'bg-gray-100 text-gray-500'}">
                        ${(d.payment_status ?? '-').replace('_', ' ')}
                    </span>
                </div>
            </div>

            <h4 class="text-[10px] font-bold uppercase text-gray-400 mb-3">Riwayat Pembayaran</h4>
            <div class="bg-gray-50 rounded-2xl overflow-hidden border border-gray-100">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] text-gray-400 uppercase border-b border-gray-100">
                            <th class="p-3 font-bold">Tanggal</th>
                            <th class="p-3 font-bold">Metode</th>
                            <th class="p-3 font-bold">Referensi</th>
                            <th class="p-3 font-bold text-right">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        ${d.payments && d.payments.length > 0
                    ? d.payments.map(p => `
                                <tr>
                                    <td class="p-3 text-sm text-gray-600">
                                        ${new Date(p.payment_date).toLocaleDateString('id-ID', {
                        day: '2-digit', month: 'short', year: 'numeric'
                    })}
                                    </td>
                                    <td class="p-3 text-sm capitalize text-gray-600">${p.method ?? '-'}</td>
                                    <td class="p-3 text-sm text-gray-500 font-mono">${p.reference ?? '-'}</td>
                                    <td class="p-3 text-sm font-bold text-green-600 text-right">
                                        Rp ${parseFloat(p.amount).toLocaleString('id-ID')}
                                    </td>
                                </tr>
                            `).join('')
                    : `<tr>
                                <td colspan="4" class="p-6 text-center text-gray-300 text-sm italic">
                                    Belum ada riwayat pembayaran
                                </td>
                               </tr>`
                }
                    </tbody>
                </table>
            </div>
        `;
        } catch (e) {
            document.getElementById('detailHutangContent').innerHTML = `
            <div class="py-10 text-center text-red-400 text-sm">Gagal memuat data</div>`;
        }
    }

    // ============================================================
    // KASIR / POS
    // ============================================================

    let cart = [];
    let currentTab = 'barang';

    function switchTab(tab) {
        currentTab = tab;
        document.getElementById('gridBarang').classList.toggle('hidden', tab !== 'barang');
        document.getElementById('gridJasa').classList.toggle('hidden', tab !== 'jasa');
        document.getElementById('tabBarang').className = tab === 'barang'
            ? 'flex-1 py-2 px-4 rounded-lg text-sm font-bold transition-all bg-indigo-600 text-white'
            : 'flex-1 py-2 px-4 rounded-lg text-sm font-bold transition-all text-gray-500 hover:text-gray-700';
        document.getElementById('tabJasa').className = tab === 'jasa'
            ? 'flex-1 py-2 px-4 rounded-lg text-sm font-bold transition-all bg-indigo-600 text-white'
            : 'flex-1 py-2 px-4 rounded-lg text-sm font-bold transition-all text-gray-500 hover:text-gray-700';
        filterKasirItems();
    }

    function filterKasirItems() {
        const q = document.getElementById('kasirSearch')?.value.toLowerCase() ?? '';
        const selector = currentTab === 'barang' ? '.barang-item' : '.jasa-item';
        document.querySelectorAll(selector).forEach(el => {
            const match = el.dataset.name.toLowerCase().includes(q) ||
                el.dataset.sku.toLowerCase().includes(q);
            el.style.display = match ? '' : 'none';
        });
    }

    function addToCart(el) {
        const id = el.dataset.id;
        const type = el.dataset.type;
        const name = el.dataset.name;
        const sku = el.dataset.sku;
        const price = parseFloat(el.dataset.price);
        const stock = parseInt(el.dataset.stock);

        const existing = cart.find(i => i.id === id && i.type === type);

        if (existing) {
            if (type === 'product' && existing.qty >= stock) {
                alert(`Stok ${name} hanya ${stock} unit!`);
                return;
            }
            existing.qty++;
        } else {
            cart.push({ id, type, name, sku, price, qty: 1, maxStock: stock });
        }

        el.classList.add('border-indigo-500', 'bg-indigo-50');
        setTimeout(() => el.classList.remove('border-indigo-500', 'bg-indigo-50'), 300);

        renderCart();
    }

    function renderCart() {
        const empty = document.getElementById('cartEmpty');
        const list = document.getElementById('cartList');
        const count = document.getElementById('cartCount');

        if (cart.length === 0) {
            empty.classList.remove('hidden');
            list.classList.add('hidden');
            count.textContent = '0';
            updateSummary();
            return;
        }

        empty.classList.add('hidden');
        list.classList.remove('hidden');
        count.textContent = cart.reduce((s, i) => s + i.qty, 0);

        list.innerHTML = cart.map((item, idx) => `
        <div class="flex items-center gap-3 p-3 hover:bg-gray-50/50">
            <div class="w-8 h-8 rounded-xl flex items-center justify-center flex-shrink-0
                ${item.type === 'product' ? 'bg-indigo-100' : 'bg-green-100'}">
                <i class="fa fa-${item.type === 'product' ? 'box' : 'wrench'} text-xs
                    ${item.type === 'product' ? 'text-indigo-400' : 'text-green-500'}"></i>
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-bold text-gray-800 text-xs truncate">${item.name}</p>
                <p class="text-[10px] text-gray-400">Rp ${item.price.toLocaleString('id-ID')}</p>
            </div>
            <div class="flex items-center gap-1">
                <button onclick="changeQty(${idx}, -1)"
                    class="w-6 h-6 rounded-lg bg-gray-100 text-gray-500 hover:bg-red-50 hover:text-red-500 text-xs font-bold transition-all">−</button>
                <span class="w-6 text-center text-sm font-bold text-gray-800">${item.qty}</span>
                <button onclick="changeQty(${idx}, 1)"
                    class="w-6 h-6 rounded-lg bg-gray-100 text-gray-500 hover:bg-indigo-50 hover:text-indigo-500 text-xs font-bold transition-all">+</button>
            </div>
            <p class="text-xs font-black text-indigo-600 w-16 text-right">
                Rp ${(item.price * item.qty).toLocaleString('id-ID')}
            </p>
            <button onclick="removeFromCart(${idx})"
                class="text-gray-300 hover:text-red-400 ml-1 text-xs">
                <i class="fa fa-times"></i>
            </button>
        </div>
    `).join('');

        updateSummary();
    }

    function changeQty(idx, delta) {
        const item = cart[idx];
        item.qty += delta;
        if (item.qty <= 0) {
            cart.splice(idx, 1);
        } else if (item.type === 'product' && item.qty > item.maxStock) {
            item.qty = item.maxStock;
        }
        renderCart();
    }

    function removeFromCart(idx) {
        cart.splice(idx, 1);
        renderCart();
    }

    function clearCart() {
        if (cart.length === 0) return;
        if (!confirm('Kosongkan keranjang?')) return;
        cart = [];
        renderCart();
    }

    function updateSummary() {
        const subtotal = cart.reduce((s, i) => s + i.price * i.qty, 0);
        const discount = parseFloat(document.getElementById('discountInput')?.value ?? 0) || 0;
        const total = Math.max(0, subtotal - discount);
        const fmt = n => 'Rp ' + n.toLocaleString('id-ID');
        const el = id => document.getElementById(id);
        if (el('summarySubtotal')) el('summarySubtotal').textContent = fmt(subtotal);
        if (el('summaryTotal')) el('summaryTotal').textContent = fmt(total);
    }

    function openPayModal() {
        if (cart.length === 0) { alert('Keranjang masih kosong!'); return; }

        const subtotal = cart.reduce((s, i) => s + i.price * i.qty, 0);
        const discount = parseFloat(document.getElementById('discountInput').value) || 0;
        const total = Math.max(0, subtotal - discount);
        const fmt = n => 'Rp ' + n.toLocaleString('id-ID');

        document.getElementById('modalSubtotal').textContent = fmt(subtotal);
        document.getElementById('modalDiskon').textContent = '- ' + fmt(discount);
        document.getElementById('modalTotal').textContent = fmt(total);
        document.getElementById('hiddenSubtotal').value = subtotal;
        document.getElementById('hiddenDiscount').value = discount;
        document.getElementById('hiddenTotal').value = total;
        document.getElementById('paidInput').value = '';
        document.getElementById('kembalianDisplay').textContent = fmt(0);

        const hiddenDiv = document.getElementById('hiddenCartItems');
        hiddenDiv.innerHTML = cart.map((item, i) => `
        <input type="hidden" name="items[${i}][item_type]" value="${item.type}">
        <input type="hidden" name="items[${i}][item_id]"   value="${item.id}">
        <input type="hidden" name="items[${i}][item_name]" value="${item.name}">
        <input type="hidden" name="items[${i}][item_sku]"  value="${item.sku}">
        <input type="hidden" name="items[${i}][qty]"       value="${item.qty}">
        <input type="hidden" name="items[${i}][price]"     value="${item.price}">
    `).join('');

        document.getElementById('modalBayar').classList.remove('hidden');
    }

    function hitungKembalian() {
        const total = parseFloat(document.getElementById('hiddenTotal').value) || 0;
        const paid = parseFloat(document.getElementById('paidInput').value) || 0;
        const change = paid - total;
        document.getElementById('kembalianDisplay').textContent =
            'Rp ' + Math.max(0, change).toLocaleString('id-ID');
    }

    async function lihatTrx(id) {
        document.getElementById('modalDetailTrx').classList.remove('hidden');
        document.getElementById('detail_trx_items').innerHTML = `
        <tr><td colspan="3" class="py-10 text-center text-gray-300 text-sm">
            <i class="fa fa-spinner fa-spin mr-2"></i> Memuat...
        </td></tr>`;
        try {
            const res = await fetch(`/kasir-show/${id}`);
            const d = await res.json();
            const fmt = n => 'Rp ' + parseInt(n).toLocaleString('id-ID');

            document.getElementById('detail_trx_invoice').textContent = d.invoice_number;
            document.getElementById('detail_trx_date').textContent =
                new Date(d.created_at).toLocaleString('id-ID');
            document.getElementById('detail_trx_kasir').textContent = d.cashier ?? '-';
            document.getElementById('detail_trx_method').textContent = d.payment_method;
            document.getElementById('detail_trx_subtotal').textContent = fmt(d.subtotal);
            document.getElementById('detail_trx_diskon').textContent = '- ' + fmt(d.discount);
            document.getElementById('detail_trx_total').textContent = fmt(d.total);

            document.getElementById('detail_trx_items').innerHTML = d.items.map(item => `
            <tr class="border-b border-gray-50">
                <td class="px-6 py-3">
                    <p class="font-bold text-gray-800 text-sm">${item.item_name}</p>
                    <p class="text-[10px] text-gray-400 font-mono">${item.item_sku ?? ''}</p>
                </td>
                <td class="px-6 py-3 text-center text-sm text-gray-600">${item.qty}x</td>
                <td class="px-6 py-3 text-right font-bold text-gray-800">
                    ${fmt(item.subtotal)}
                </td>
            </tr>
        `).join('');
        } catch {
            document.getElementById('detail_trx_items').innerHTML =
                `<tr><td colspan="3" class="py-10 text-center text-red-400">Gagal memuat</td></tr>`;
        }
    }

    // ============================================================
    // SLIP BAGI HASIL Teknisi
    // ============================================================

    function hitungBagiHasil() {
        const harga = parseFloat(document.getElementById('slipHargaJasa').value) || 0;
        const persen = parseFloat(document.getElementById('slipPersentase').value) || 0;
        const bonus = parseFloat(document.getElementById('slipBonus').value) || 0;
        const potongan = parseFloat(document.getElementById('slipPotongan').value) || 0;

        const bagiHasil = (harga * persen) / 100;
        const total = bagiHasil + bonus - potongan;
        const fmt = n => 'Rp ' + Math.max(0, n).toLocaleString('id-ID');

        document.getElementById('prevHarga').textContent = fmt(harga);
        document.getElementById('prevPersen').textContent = persen;
        document.getElementById('prevBagiHasil').textContent = fmt(bagiHasil);
        document.getElementById('prevBonus').textContent = '+ ' + fmt(bonus);
        document.getElementById('prevPotongan').textContent = '- ' + fmt(potongan);
        document.getElementById('prevTotal').textContent = fmt(total);
        document.getElementById('hiddenTotalBagiHasil').value = Math.max(0, total);
    }

    function hitungEditBagiHasil() {
        const harga = parseFloat(document.getElementById('editSlipHargaJasa').value) || 0;
        const persen = parseFloat(document.getElementById('editSlipPersentase').value) || 0;
        const bonus = parseFloat(document.getElementById('editSlipBonus').value) || 0;
        const potongan = parseFloat(document.getElementById('editSlipPotongan').value) || 0;

        const bagiHasil = (harga * persen) / 100;
        const total = bagiHasil + bonus - potongan;
        const fmt = n => 'Rp ' + Math.max(0, n).toLocaleString('id-ID');

        document.getElementById('editPrevHarga').textContent = fmt(harga);
        document.getElementById('editPrevPersen').textContent = persen;
        document.getElementById('editPrevBagiHasil').textContent = fmt(bagiHasil);
        document.getElementById('editPrevBonus').textContent = '+ ' + fmt(bonus);
        document.getElementById('editPrevPotongan').textContent = '- ' + fmt(potongan);
        document.getElementById('editPrevTotal').textContent = fmt(total);
        document.getElementById('editHiddenTotal').value = Math.max(0, total);
    }

    function editSlip(slip) {
        document.getElementById('formEditSlip').action = '/bagi-hasil-update/' + slip.id;
        document.getElementById('editSlipTeknisi').value = slip.mechanic_id;
        document.getElementById('editSlipInvoice').value = slip.invoice_number ?? '';
        document.getElementById('editSlipServiceName').value = slip.service_name ?? '';
        document.getElementById('editSlipHargaJasa').value = slip.harga_jasa ?? 0;
        document.getElementById('editSlipPersentase').value = slip.persentase ?? 0;
        document.getElementById('editSlipBonus').value = slip.bonus_lembur ?? 0;
        document.getElementById('editSlipPotongan').value = slip.potongan_bahan ?? 0;
        document.getElementById('editSlipTanggal').value = slip.tanggal ?? '';
        document.getElementById('editSlipStatus').value = slip.status ?? 'pending';
        document.getElementById('editSlipCatatan').value = slip.catatan ?? '';
        hitungEditBagiHasil();
        document.getElementById('modalEditSlip').classList.remove('hidden');
    }

    function isiDataInvoice(select) {
        const opt = select.options[select.selectedIndex];
        if (opt.value) {
            document.getElementById('slipServiceName').value = 'Dari Invoice ' + opt.dataset.invoice;
            document.getElementById('slipHargaJasa').value = opt.dataset.total ?? 0;
            hitungBagiHasil();
        }
    }

    async function cetakSlip(id) {
        document.getElementById('modalCetakSlip').classList.remove('hidden');

        const elIds = [
            'printTeknisi', 'printInvoice', 'printJasa', 'printHarga',
            'printBagiHasil', 'printBonus', 'printPotongan', 'printTotal',
            'printPersen', 'printStatus', 'printNoSlip', 'printTanggal'
        ];
        elIds.forEach(elId => document.getElementById(elId).textContent = 'Memuat...');

        try {
            const res = await fetch(`/bagi-hasil-show/${id}`);
            const d = await res.json();
            const fmt = n => 'Rp ' + parseInt(n || 0).toLocaleString('id-ID');
            const bagiHasil = (d.harga_jasa * d.persentase) / 100;

            document.getElementById('printNoSlip').textContent = 'No. SLIP-' + String(d.id).padStart(4, '0');
            document.getElementById('printTanggal').textContent = new Date(d.tanggal ?? d.created_at)
                .toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' });
            document.getElementById('printTeknisi').textContent = d.mechanic?.name ?? '-';
            document.getElementById('printInvoice').textContent = d.invoice_number ?? '-';
            document.getElementById('printJasa').textContent = d.service_name ?? '-';
            document.getElementById('printHarga').textContent = fmt(d.harga_jasa);
            document.getElementById('printPersen').textContent = d.persentase ?? 0;
            document.getElementById('printBagiHasil').textContent = fmt(bagiHasil);
            document.getElementById('printBonus').textContent = fmt(d.bonus_lembur);
            document.getElementById('printPotongan').textContent = fmt(d.potongan_bahan);
            document.getElementById('printTotal').textContent = fmt(d.total_bagi_hasil);
            document.getElementById('printStatus').textContent = 'Status: ' +
                (d.status === 'dibayar' ? '✅ Dibayar' : '🕐 Pending');

        } catch (e) {
            alert('Gagal memuat data slip');
            document.getElementById('modalCetakSlip').classList.add('hidden');
        }
    }

    function printSlip() {
        const content = document.getElementById('slipPrintArea').innerHTML;
        const win = window.open('', '', 'width=400,height=600');
        win.document.write(`
            <html>
            <head>
                <title>Slip Bagi Hasil</title>
                <style>
                    body { font-family: monospace; padding: 20px; font-size: 12px; }
                    * { box-sizing: border-box; }
                </style>
            </head>
            <body>${content}</body>
            </html>
        `);
        win.document.close();
        win.print();
    }

    function filterSlip() {
        const search = document.getElementById('searchSlip')?.value.toLowerCase() ?? '';
        const Teknisi = document.getElementById('filterTeknisiSlip')?.value ?? '';
        const status = document.getElementById('filterStatusSlip')?.value ?? '';
        const dari = document.getElementById('filterDari')?.value ?? '';
        const sampai = document.getElementById('filterSampai')?.value ?? '';

        document.querySelectorAll('.slip-row').forEach(row => {
            const matchSearch = row.dataset.nama.includes(search) ||
                row.dataset.invoice.includes(search) ||
                row.dataset.jasa.includes(search);
            const matchTeknisi = !Teknisi || row.dataset.Teknisi === Teknisi;
            const matchStatus = !status || row.dataset.status === status;
            const tanggal = row.dataset.tanggal ?? '';
            const matchDari = !dari || tanggal >= dari;
            const matchSampai = !sampai || tanggal <= sampai;

            row.style.display = (matchSearch && matchTeknisi && matchStatus && matchDari && matchSampai)
                ? '' : 'none';
        });
    }

    function exportBagiHasil() {
        const rows = document.querySelectorAll('.slip-row:not([style*="none"])');
        const lines = [['Teknisi', 'Invoice', 'Jasa', 'Harga Jasa', '%', 'Bonus', 'Potongan', 'Total', 'Status', 'Tanggal']];

        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            lines.push([
                cells[0]?.innerText.trim().split('\n')[0],
                cells[1]?.innerText.trim().split('\n')[0],
                cells[1]?.innerText.trim().split('\n')[1] ?? '',
                cells[2]?.innerText.trim(),
                cells[3]?.innerText.trim(),
                cells[4]?.innerText.trim(),
                cells[5]?.innerText.trim(),
                cells[6]?.innerText.trim(),
                cells[7]?.innerText.trim(),
                cells[8]?.innerText.trim(),
            ]);
        });

        const csv = lines.map(r => r.map(v => `"${(v || '').replace(/"/g, '""')}"`).join(',')).join('\n');
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `slip-bagi-hasil-${new Date().toISOString().slice(0, 10)}.csv`;
        a.click();
        URL.revokeObjectURL(url);
    }

    function switchSettingsTab(tabId) {
        // Hide all tabs
        document.querySelectorAll('.settings-tab').forEach(el => {
            el.classList.remove('block');
            el.classList.add('hidden');
        });
        
        // Show target tab
        document.getElementById('tab-' + tabId).classList.remove('hidden');
        document.getElementById('tab-' + tabId).classList.add('block');

        // Reset all buttons
        const btns = ['profile', 'password', '2fa', 'appearance'];
        btns.forEach(id => {
            const btn = document.getElementById('btn-tab-' + id);
            btn.className = 'text-left px-4 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition-all';
        });

        // Highlight active button
        const activeBtn = document.getElementById('btn-tab-' + tabId);
        activeBtn.className = 'text-left px-4 py-2.5 rounded-xl text-sm font-bold text-indigo-700 bg-indigo-50 transition-all';
    }

</script>
</body>
</html>
