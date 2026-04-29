<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\RackController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\MechanicController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\StockAdjustmentController;
use App\Http\Controllers\StockTransferController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\GoodReceiptController;
use App\Http\Controllers\SupplierPaymentController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\BagiHasilController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SettingController;

use App\Models\Product;
use App\Models\Branch;
use App\Models\User;
use App\Models\Role;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Warehouse;
use App\Models\Rack;
use App\Models\Service;
use App\Models\Mechanic;
use App\Models\StockAdjustment;
use App\Models\StockTransfer;
use App\Models\PurchaseOrder;
use App\Models\GoodReceipt;
use App\Models\Transaction;
use App\Models\BagiHasil;

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login')
    ->middleware('guest');

Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth', 'no-cache'])->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function (Request $request) {

        $products = Product::all();
        $branches = Branch::all();
        $suppliers = Supplier::all();
        $categories = Category::withCount('products')->get();
        $racks = Rack::with('warehouse')->get();
        $services = Service::orderBy('name')->get();
        $mechanics = Mechanic::with('branch')->orderBy('name')->get();
        $warehouses = Warehouse::with('branch')->get();
        $adjustments = StockAdjustment::with(['warehouse', 'items', 'creator'])
            ->orderByDesc('created_at')->get();
        $transfers = StockTransfer::with(['fromWarehouse', 'toWarehouse', 'items', 'creator'])
            ->orderByDesc('created_at')->get();
        $purchaseOrders = PurchaseOrder::with(['supplier', 'items.product', 'payments'])
            ->orderByDesc('created_at')->get();
        $goodReceipts = GoodReceipt::with(['purchaseOrder.supplier', 'warehouse', 'items.product'])
            ->orderByDesc('created_at')->get();
        $transactions = Transaction::with('items')
            ->orderByDesc('created_at')->get();

        // Statistik PO
        $poPending = $purchaseOrders->whereIn('status', ['draft', 'disetujui'])->count();

        // Statistik Hutang
        $today = now()->startOfDay();
        $totalHutang = $purchaseOrders->sum(fn($po) => max(0, $po->total - $po->paid_amount));
        $hutangJatuhTempo = $purchaseOrders->filter(
            fn($po) =>
            $po->payment_status !== 'lunas' &&
            $po->due_date &&
            \Carbon\Carbon::parse($po->due_date)->lt($today)
        )->count();

        $warehousesWithStats = $warehouses->map(function ($w) {
            $w->total_item = Product::where('location', $w->code)->count();
            $w->total_qty = Product::where('location', $w->code)->sum('stock');
            return $w;
        });

        $totalBarang = $products->count();
        $totalStok = $products->sum('stock');
        $stokMenipis = $products->where('stock', '<=', 5)->count();
        $totalCabang = $branches->count();
        $totalSupplier = $suppliers->count();
        $totalGudang = $warehouses->count();

        $categoryData = Category::all()->map(fn($cat) => [
            'name' => $cat->name,
            'stock' => Product::where('category', $cat->name)->sum('stock'),
        ]);
        $catLabels = $categoryData->pluck('name');
        $catStocks = $categoryData->pluck('stock');

        $produkList = $products->map(fn($p) => [
            'id' => $p->id,
            'name' => $p->name,
            'sku' => $p->sku,
            'stock' => $p->stock,
            'unit' => $p->unit ?? 'unit',
            'purchase_price' => $p->purchase_price ?? 0,
        ])->values();

        $slips = BagiHasil::with('mechanic')
            ->orderByDesc('tanggal')
            ->orderByDesc('created_at')
            ->get();

        $users = User::with(['role', 'branch'])->get();
        $roles = Role::withCount('users')->get();

        $page = $request->query('page', 'main');

        return view('dashboard', compact(
            'totalBarang',
            'totalStok',
            'stokMenipis',
            'totalCabang',
            'totalSupplier',
            'totalGudang',
            'products',
            'branches',
            'categories',
            'suppliers',
            'warehouses',
            'racks',
            'services',
            'mechanics',
            'adjustments',
            'transfers',
            'catLabels',
            'catStocks',
            'page',
            'produkList',
            'purchaseOrders',
            'poPending',
            'goodReceipts',
            'totalHutang',
            'hutangJatuhTempo',
            'transactions',
            'slips',
            'users',
            'roles'
        ))->with('warehousesForModal', $warehouses);

    })->name('dashboard');

    // Produk
    Route::post('/products-store', [ProductController::class, 'store'])->name('products.store');
    Route::put('/products-update/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

    // Cabang
    Route::post('/branch-store', [BranchController::class, 'store'])->name('branch.store');
    Route::put('/branch-update/{id}', [BranchController::class, 'update'])->name('branch.update');
    Route::delete('/branch-destroy/{id}', [BranchController::class, 'destroy'])->name('branch.destroy');

    // Kategori
    Route::post('/category-store', [CategoryController::class, 'store'])->name('category.store');
    Route::put('/category-update/{id}', [CategoryController::class, 'update'])->name('category.update');
    Route::delete('/category-destroy/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');

    // Supplier
    Route::post('/supplier-store', [SupplierController::class, 'store'])->name('supplier.store');
    Route::put('/supplier-update/{id}', [SupplierController::class, 'update'])->name('supplier.update');
    Route::delete('/supplier-destroy/{id}', [SupplierController::class, 'destroy'])->name('supplier.destroy');

    // Gudang
    Route::post('/warehouse-store', [WarehouseController::class, 'store'])->name('warehouse.store');
    Route::put('/warehouse-update/{id}', [WarehouseController::class, 'update'])->name('warehouse.update');
    Route::delete('/warehouse-destroy/{id}', [WarehouseController::class, 'destroy'])->name('warehouse.destroy');

    // Rak
    Route::post('/rack-store', [RackController::class, 'store'])->name('rack.store');
    Route::put('/rack-update/{id}', [RackController::class, 'update'])->name('rack.update');
    Route::delete('/rack-destroy/{id}', [RackController::class, 'destroy'])->name('rack.destroy');

    // Jasa
    Route::post('/service-store', [ServiceController::class, 'store'])->name('service.store');
    Route::put('/service-update/{id}', [ServiceController::class, 'update'])->name('service.update');
    Route::delete('/service-destroy/{id}', [ServiceController::class, 'destroy'])->name('service.destroy');

    // Mekanik
    Route::post('/mechanic-store', [MechanicController::class, 'store'])->name('mechanic.store');
    Route::put('/mechanic-update/{mechanic}', [MechanicController::class, 'update'])->name('mechanic.update');
    Route::delete('/mechanic-destroy/{mechanic}', [MechanicController::class, 'destroy'])->name('mechanic.destroy');

    // Stok History
    Route::get('/stock-history/{productId}', [StockMovementController::class, 'history'])->name('stock.history');

    // Penyesuaian Stok
    Route::post('/adjustment-store', [StockAdjustmentController::class, 'store'])->name('adjustment.store');
    Route::put('/adjustment-submit/{adjustment}', [StockAdjustmentController::class, 'submit'])->name('adjustment.submit');
    Route::put('/adjustment-approve/{adjustment}', [StockAdjustmentController::class, 'approve'])->name('adjustment.approve');
    Route::put('/adjustment-reject/{adjustment}', [StockAdjustmentController::class, 'reject'])->name('adjustment.reject');
    Route::delete('/adjustment-destroy/{adjustment}', [StockAdjustmentController::class, 'destroy'])->name('adjustment.destroy');
    Route::get('/adjustment-show/{adjustment}', [StockAdjustmentController::class, 'show'])->name('adjustment.show');

    // Transfer Gudang
    Route::post('/transfer-store', [StockTransferController::class, 'store'])->name('transfer.store');
    Route::put('/transfer-submit/{transfer}', [StockTransferController::class, 'submit'])->name('transfer.submit');
    Route::put('/transfer-approve/{transfer}', [StockTransferController::class, 'approve'])->name('transfer.approve');
    Route::put('/transfer-reject/{transfer}', [StockTransferController::class, 'reject'])->name('transfer.reject');
    Route::delete('/transfer-destroy/{transfer}', [StockTransferController::class, 'destroy'])->name('transfer.destroy');
    Route::get('/transfer-show/{transfer}', [StockTransferController::class, 'show'])->name('transfer.show');

    // Purchase Order
    Route::post('/po-store', [PurchaseOrderController::class, 'store'])->name('po.store');
    Route::put('/po-update/{id}', [PurchaseOrderController::class, 'update'])->name('po.update');
    Route::put('/po-approve/{id}', [PurchaseOrderController::class, 'approve'])->name('po.approve');
    Route::put('/po-sebagian/{id}', [PurchaseOrderController::class, 'sebagian'])->name('po.sebagian');
    Route::put('/po-selesai/{id}', [PurchaseOrderController::class, 'selesai'])->name('po.selesai');
    Route::put('/po-cancel/{id}', [PurchaseOrderController::class, 'cancel'])->name('po.cancel');
    Route::delete('/po-destroy/{id}', [PurchaseOrderController::class, 'destroy'])->name('po.destroy');

    // Penerimaan Barang
    Route::post('/gr-store', [GoodReceiptController::class, 'store'])->name('gr.store');
    Route::get('/gr-show/{id}', [GoodReceiptController::class, 'show'])->name('gr.show');

    // Hutang Supplier
    Route::post('/hutang-pay/{purchaseOrder}', [SupplierPaymentController::class, 'pay'])->name('hutang.pay');
    Route::get('/hutang-show/{purchaseOrder}', [SupplierPaymentController::class, 'show'])->name('hutang.show');
    Route::put('/hutang-due-date/{purchaseOrder}', [SupplierPaymentController::class, 'setDueDate'])->name('hutang.due_date');

    // Kasir / POS
    Route::post('/kasir-store', [KasirController::class, 'store'])->name('kasir.store');
    Route::get('/kasir-show/{id}', [KasirController::class, 'show'])->name('kasir.show');
    Route::get('/kasir-print/{id}', [KasirController::class, 'print'])->name('kasir.print');

    // Bagi Hasil Mekanik
    Route::post('/bagi-hasil-store', [BagiHasilController::class, 'store'])->name('bagi_hasil.store');
    Route::put('/bagi-hasil-update/{bagiHasil}', [BagiHasilController::class, 'update'])->name('bagi_hasil.update');
    Route::put('/bagi-hasil-bayar/{bagiHasil}', [BagiHasilController::class, 'bayar'])->name('bagi_hasil.bayar');
    Route::delete('/bagi-hasil-destroy/{bagiHasil}', [BagiHasilController::class, 'destroy'])->name('bagi_hasil.destroy');
    Route::get('/bagi-hasil-show/{bagiHasil}', [BagiHasilController::class, 'show'])->name('bagi_hasil.show');

    // Laporan
    Route::get('/laporan/stok/export', function () {
        $products = \App\Models\Product::all();
        $fileName = 'Laporan_Stok_' . date('Y-m-d') . '.csv';

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($products) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['SKU', 'Produk', 'Kategori', 'Gudang', 'Stok', 'Min. Stok', 'Status']);

            foreach ($products as $p) {
                $status = 'Aman';
                if ($p->stock == 0) $status = 'Habis';
                elseif ($p->min_stock > 0 && $p->stock <= $p->min_stock) $status = 'Rendah';

                fputcsv($file, [
                    $p->sku,
                    $p->name,
                    $p->category ?? '-',
                    $p->location ?? '-',
                    $p->stock,
                    $p->min_stock ?? '-',
                    $status
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    })->name('lap_stok.export');

    Route::get('/laporan/pembelian/export', function () {
        $pos = \App\Models\PurchaseOrder::with(['supplier', 'items'])->orderByDesc('created_at')->get();
        $fileName = 'Laporan_Pembelian_' . date('Y-m-d') . '.csv';

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($pos) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No. PO', 'Tanggal', 'Supplier', 'Total Item', 'Nilai PO', 'Dibayar', 'Sisa Hutang', 'Status']);

            foreach ($pos as $po) {
                $nilaiPO = $po->items->sum(fn($i) => $i->qty * $i->price);
                $sisaHutang = ($po->total ?? $nilaiPO) - ($po->paid_amount ?? 0);

                fputcsv($file, [
                    $po->po_number,
                    $po->order_date ? \Carbon\Carbon::parse($po->order_date)->format('d M Y') : '-',
                    $po->supplier->name ?? '-',
                    $po->items->sum('qty'),
                    $nilaiPO,
                    $po->paid_amount ?? 0,
                    $sisaHutang,
                    $po->status
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    })->name('lap_beli.export');

    // Pengguna
    Route::post('/user-store', [UserController::class, 'store'])->name('user.store');
    Route::put('/user-update/{user}', [UserController::class, 'update'])->name('user.update');
    Route::delete('/user-destroy/{user}', [UserController::class, 'destroy'])->name('user.destroy');

    // Role
    Route::post('/role-store', [RoleController::class, 'store'])->name('role.store');
    Route::put('/role-update/{role}', [RoleController::class, 'update'])->name('role.update');
    Route::delete('/role-destroy/{role}', [RoleController::class, 'destroy'])->name('role.destroy');

    // Settings
    Route::put('/settings-update', [SettingController::class, 'update'])->name('settings.update');
    Route::put('/settings-profile', [SettingController::class, 'updateProfile'])->name('settings.profile.update');
    Route::put('/settings-password', [SettingController::class, 'updatePassword'])->name('settings.password.update');
});

if (file_exists(__DIR__ . '/auth.php')) {
    require __DIR__ . '/auth.php';
}