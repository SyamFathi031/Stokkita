<?php

$file = __DIR__ . '/../resources/views/dashboard.blade.php';
$content = file_get_contents($file);

$html = <<<'HTML'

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
                <button class="text-left px-4 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition-all">Profile</button>
                <button class="text-left px-4 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition-all">Password</button>
                <button class="text-left px-4 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition-all">Two-Factor Auth</button>
                <button class="text-left px-4 py-2.5 rounded-xl text-sm font-bold text-indigo-700 bg-indigo-50 transition-all">Appearance</button>
            </div>
        </div>

        <div class="flex-1">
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
@endif

HTML;

$html .= <<<'MODALS'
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

MODALS;

$js = <<<'JS'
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
JS;

$content = preg_replace('/<\/main>\s*<\/div>\s*<\/div>\s*<script>/s', "\n" . $html . "\n</main>\n        </div>\n    </div>\n\n<script>\n" . $js, $content, 1);

file_put_contents($file, $content);
echo "UI Injected exactly once.\n";
