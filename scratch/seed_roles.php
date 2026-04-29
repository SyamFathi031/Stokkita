<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$adminRole = App\Models\Role::firstOrCreate(['name' => 'Admin'], ['color' => 'red', 'permissions' => ['all']]);
$managerRole = App\Models\Role::firstOrCreate(['name' => 'Manager'], ['color' => 'blue', 'permissions' => ['dashboard.view', 'products.view', 'reports.view']]);
$purchasingRole = App\Models\Role::firstOrCreate(['name' => 'Purchasing'], ['color' => 'yellow', 'permissions' => ['po.create', 'po.view', 'po.edit']]);
$warehouseRole = App\Models\Role::firstOrCreate(['name' => 'Warehouse staff'], ['color' => 'green', 'permissions' => ['stock.adjust', 'stock.transfer', 'gr.create']]);

$user = App\Models\User::where('email', 'admin@stokkita.com')->first();
if ($user) {
    $user->role_id = $adminRole->id;
    $user->save();
    echo "Admin user updated with role Admin.\n";
} else {
    echo "Admin user not found.\n";
}

echo "Roles seeded successfully.\n";
