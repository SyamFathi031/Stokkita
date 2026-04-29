<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

echo "Testing Purchase Order export logic...\n";
$pos = \App\Models\PurchaseOrder::with(['supplier', 'items'])->orderByDesc('created_at')->get();
foreach ($pos as $po) {
    $nilaiPO = $po->items->sum(fn($i) => $i->qty * $i->price);
    $sisaHutang = ($po->total ?? $nilaiPO) - ($po->paid_amount ?? 0);
}
echo "PO OK\n";

echo "Testing Product export logic...\n";
$products = \App\Models\Product::all();
foreach ($products as $p) {
    $status = 'Aman';
    if ($p->stock == 0) $status = 'Habis';
    elseif ($p->min_stock > 0 && $p->stock <= $p->min_stock) $status = 'Rendah';
}
echo "STOK OK\n";
