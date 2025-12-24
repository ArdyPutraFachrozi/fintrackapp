<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fintrack - Tabungan</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
    <style>
        :root {
            /* selaras dengan profil */
            --primary-blue: #0f7dd0;
            --primary-dark: #085b9e;
            --accent-cyan: #40c4ff;
            --frame-dark: #033049;
            --header-inner: #0a5ca2;
            --bg-surface: #e8f2ff;
            --income: #12b76a;
            --expense: #ef4444;
            --button-primary: #5bb0e6;
            --button-primary-border: #1e80b9;
            --muted: #c8d7e5;
        }

        body{
            background: linear-gradient(135deg, #0b63b3, #0f83df);
            min-height:100vh;
        }

        /* Header inner/nav styling to match mock */
        .header-inner { padding: 8px 12px; border-radius: 12px; background: linear-gradient(90deg, var(--header-inner), var(--primary-dark)); box-shadow: inset 0 -6px rgba(0,0,0,0.08); }
        .header-inner nav { display:flex; gap:1rem; align-items:center }
        .header-inner nav a, .header-inner nav button { color: #fff; padding: 8px 12px; border-radius: 10px; }
        .header-inner nav a.active, .header-inner nav a.bg-blue-700 { background: rgba(255,255,255,0.06); color: var(--accent-cyan); font-weight:700 }

        /* Bottom action buttons look in the mock */
        .mt-6 .bg-blue-500 { background: linear-gradient(180deg, var(--button-primary), var(--button-primary-border)) !important; border-radius: 10px !important; padding: 0.9rem 1.25rem !important; }
        .mt-6 .bg-blue-500:hover { filter: brightness(.98) }

        /* Make table container have a softer inner background with rounded corners */
        .transactions-table { border-radius: 1rem; box-shadow: 0 6px 18px rgba(3,32,63,0.05); }


        /* App frame to mimic mockup outer border */
        .app-frame { background: linear-gradient(90deg, var(--frame-dark), var(--primary-dark)); padding: 18px; border-radius: 10px; box-shadow: 0 8px 0 rgba(0,0,0,0.25); }
        .app-core { background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01)); border-radius: 8px; padding: 12px; }

        .bg-blue-custom {
            background: linear-gradient(90deg, #0f72c0, #0a5ca2);
            box-shadow: 0 10px 24px rgba(6,54,92,0.28);
            border-bottom: 3px solid rgba(0,0,0,0.12);
        }
        .nav-link{
            font-size: 1rem;
            transition: transform .2s ease, background-color .2s ease, color .2s ease;
            color:#fff;
            padding:10px 16px;
            border-radius:9999px;
        }
        .nav-link:hover{background:rgba(255,255,255,0.12);transform:translateY(-1px);}
        .nav-link.active,
        .nav-link.bg-blue-700{color:var(--accent-cyan);font-weight:800;background:rgba(255,255,255,0.12);}
        .bg-light-blue {
            background: transparent;
        }

        /* Filter pills */
        .filter-pills .pill { padding: 0.35rem 0.75rem; border-radius: 9999px; background: rgba(255,255,255,0.03); color: rgba(255,255,255,0.9); border: 1px solid rgba(255,255,255,0.04); cursor: pointer; font-weight: 600 }
        .filter-pills .pill.active { background: rgba(255,255,255,0.12); color: var(--accent-cyan); box-shadow: 0 2px 0 rgba(0,0,0,0.06); }

        /* Make transactions card and table more rounded and airy */
        .transactions-card { border-radius: 1.25rem; padding: 0.75rem; }
        .transactions-table { background: #fff; border-radius: 1rem; overflow: hidden; border: 1px solid rgba(11,79,122,0.06); }

        /* Big bottom action buttons */
        .big-action { padding: 1rem 1.25rem; border-radius: 0.9rem; font-size: 1.05rem; background: linear-gradient(180deg, var(--button-primary), var(--button-primary-border)); color: #fff; font-weight: 700; border: none }
        .big-action:hover { filter: brightness(.97) }

        /* Left list styling */
        .left-list .item { display:flex; align-items:center; gap:0.8rem; padding:0.6rem; border-radius:0.6rem }
        .left-list .item .avatar { width:40px; height:40px; border-radius:9999px; overflow:hidden; display:flex; align-items:center; justify-content:center }
        .left-list .item .meta { font-size:0.9rem }

        /* small tweaks */
        .filter-bar { background: transparent; border-radius: 9999px; padding: 0.25rem; border: 1px solid rgba(11,79,122,0.12); }
        .filter-select, .filter-input { padding: 0.45rem 0.7rem; border-radius: 9999px; border: none; background: #fff; color: var(--primary-dark); min-width: 110px }
        .filter-button { padding: 0.35rem 0.65rem; border-radius: 9999px; border: none; background: var(--primary-blue); color: #fff; display: inline-flex; align-items: center; justify-content: center }
        .filter-select:focus, .filter-input:focus, .filter-button:focus { outline: none; box-shadow: 0 0 0 3px rgba(20,184,255,0.08); }
        .text-blue-custom {
            color: var(--primary-blue);
        }
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
        }
        .modal-overlay.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .modal-content {
            background-color: var(--primary-blue);
            color: white;
            padding: 2rem;
            border-radius: 1rem;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }
        .success-popup {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #10b981;
            color: white;
            padding: 1.5rem 2rem;
            border-radius: 0.5rem;
            z-index: 2000;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            min-width: 300px;
            text-align: center;
        }
        .success-popup.active {
            display: block;
            animation: fadeInScale 0.3s ease-out;
        }
        @keyframes fadeInScale {
            from {
                transform: translate(-50%, -50%) scale(0.8);
                opacity: 0;
            }
            to {
                transform: translate(-50%, -50%) scale(1);
                opacity: 1;
            }
        }
        .role-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 0.375rem;
            font-size: 0.75rem;
            font-weight: 500;
        }
        .role-owner {
            background-color: #10b981;
        }
        .role-editor {
            background-color: #ef4444;
        }
        .role-viewer {
            background-color: #3b82f6;
        }

        /* Filter bar styling */
        .filter-bar {
            background: transparent;
            border-radius: 9999px;
            padding: 0.25rem;
            border: 1px solid rgba(11,79,122,0.12);
        }
        .filter-select,
        .filter-input {
            padding: 0.45rem 0.7rem;
            border-radius: 9999px;
            border: none;
            background: #fff;
            color: var(--primary-dark);
            min-width: 110px;
        }
        .filter-button {
            padding: 0.35rem 0.65rem;
            border-radius: 9999px;
            border: none;
            background: var(--primary-blue);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .filter-select:focus, .filter-input:focus, .filter-button:focus { outline: none; box-shadow: 0 0 0 3px rgba(20,184,255,0.08); }

        /* Transactions */
        .transactions-table { background: #fff; border-radius: 0.88rem; overflow: hidden; border: 1px solid rgba(11,79,122,0.06); }
        .transactions-table tbody tr:hover { background: #f7fbff; }
        .transaction-badge { font-size: 0.72rem; padding: 0.2rem 0.6rem; border-radius: 9999px; color:#fff; white-space:nowrap; font-weight:600; }
        .badge-income { background: var(--income); }
        .badge-expense { background: var(--expense); }
        .amount-income { color: var(--income); font-weight:700; }
        .amount-expense { color: var(--expense); font-weight:700; }
        .transactions-table th, .transactions-table td { padding: 0.9rem 1rem; }

        /* Primary action buttons (bottom) */
        .mt-6 .bg-blue-500 {
            background: var(--button-primary) !important;
            border: 2px solid var(--button-primary-border) !important;
            color: #fff !important;
            border-radius: 0.75rem !important;
            box-shadow: none !important;
        }
        .mt-6 .bg-blue-500:hover {
            background: #47a7d6 !important;
            border-color: #0f6aa0 !important;
        }
    </style>
</head>
<body class="bg-light-blue">
    <!-- Header -->
    <div class="bg-blue-custom text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <div class="text-2xl font-bold">FINTRACK</div>
            <nav class="flex gap-4 items-center">
                <a href="{{ route('dashboard') }}" class="nav-link">Home</a>
                <a href="{{ route('tabungan.index') }}" class="nav-link bg-blue-700">Tabungan</a>
                <a href="{{ route('profil.index') }}" class="nav-link">Profil</a>
                <button type="button" onclick="openLogoutModal()" class="nav-link">Logout</button>
            </nav>
            <form id="logoutForm" method="POST" action="{{ url('/logout') }}" class="hidden">
                @csrf
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto p-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Panel - Saving -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-bold">Saving</h2>
                        <button onclick="openModal('addTabunganModal')" class="w-8 h-8 bg-blue-500 text-white rounded-full flex items-center justify-center hover:bg-blue-600">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <div class="space-y-3">
                        @forelse($tabungans as $tab)
                            <div class="p-3 rounded-lg hover:bg-gray-100 {{ $selectedTabungan && $selectedTabungan->id == $tab->id ? 'bg-blue-50 border-2 border-blue-500' : '' }}">
                                <div onclick="selectTabungan({{ $tab->id }})" class="flex items-center justify-between cursor-pointer">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-wallet text-blue-500"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium">{{ $tab->nama }}</p>
                                            <p class="text-sm text-gray-500">{{ $tab->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold">Rp{{ number_format($tab->jumlah, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                                @php
                                    $userRole = $tab->sharedUsers()->where('user_id', Auth::id())->first();
                                    $isOwner = $userRole && $userRole->pivot->role === 'owner';
                                @endphp
                                @if($isOwner)
                                    <div class="flex gap-2 mt-2">
                                        <button onclick="event.stopPropagation(); openEditTabunganModal({{ $tab->id }}, '{{ $tab->nama }}')" class="flex-1 px-3 py-1 bg-yellow-500 text-white rounded-lg text-sm hover:bg-yellow-600">
                                            <i class="fas fa-edit mr-1"></i> Edit
                                        </button>
                                        <button onclick="event.stopPropagation(); deleteTabungan({{ $tab->id }})" class="flex-1 px-3 py-1 bg-red-500 text-white rounded-lg text-sm hover:bg-red-600">
                                            <i class="fas fa-trash mr-1"></i> Hapus
                                        </button>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p class="text-gray-500 text-center py-4">Belum ada tabungan</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Right Panel - Transactions -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow p-6">
                    @php
                        $userRole = $selectedTabungan
                            ? $selectedTabungan->sharedUsers()->where('user_id', Auth::id())->first()
                            : null;
                        $canEditSelected = $userRole && in_array($userRole->pivot->role, ['owner', 'editor']);
                    @endphp
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-bold">Transactions</h2>
                        <div class="flex items-center gap-2 filter-bar">
                            <select id="filterTipeSelect" class="filter-select px-3 py-1 border rounded-lg text-sm">
                                <option value="all">All</option>
                                <option value="income">Income</option>
                                <option value="expense">Outcome</option>
                            </select>
                            <input id="filterTanggalInput" type="date" class="filter-input px-3 py-1 border rounded-lg text-sm" name="filter_tanggal">
                            <button class="filter-button px-3 py-1 border rounded-lg text-sm">
                                <i class="fas fa-filter"></i>
                            </button>
                            @if($canEditSelected)
                                <button onclick="openModal('addTransaksiModal')" class="px-4 py-2 bg-blue-500 text-white rounded-lg text-sm font-medium hover:bg-blue-600 flex items-center gap-2">
                                    <i class="fas fa-plus"></i> Tambah Transaksi
                                </button>
                            @endif
                        </div>
                    </div>
                    @if($selectedTabungan)
                        <div class="overflow-x-auto">
                            <table class="w-full transactions-table">
                                <thead>
                                    <tr class="border-b">
                                        <th class="text-left py-3 px-4 text-gray-600 font-medium">Name</th>
                                        <th class="text-left py-3 px-4 text-gray-600 font-medium">Transaction ID</th>
                                        <th class="text-left py-3 px-4 text-gray-600 font-medium">Card</th>
                                        <th class="text-left py-3 px-4 text-gray-600 font-medium">Date</th>
                                        <th class="text-left py-3 px-4 text-gray-600 font-medium">Amount</th>
                                        <th class="text-left py-3 px-4 text-gray-600 font-medium">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($transaksis as $transaksi)
                                        <tr class="border-b hover:bg-gray-50" data-tipe="{{ $transaksi->tipe }}" data-tanggal="{{ $transaksi->tanggal->format('Y-m-d') }}">
                                            <td class="py-3 px-4">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                                                        <i class="fas fa-receipt text-gray-500 text-sm"></i>
                                                    </div>
                                                    <div class="flex items-center gap-2">
                                                        <span class="font-medium">{{ $transaksi->nama }}</span>
                                                        <span class="transaction-badge {{ $transaksi->tipe === 'income' ? 'badge-income' : 'badge-expense' }}">
                                                            {{ $transaksi->tipe === 'income' ? 'Income' : 'Outcome' }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-3 px-4 text-gray-600">{{ $transaksi->transaction_id }}</td>
                                            <td class="py-3 px-4 text-gray-600">{{ $transaksi->card }}</td>
                                            <td class="py-3 px-4 text-gray-600">{{ $transaksi->tanggal->format('d M, h:i A') }}</td>
                                            <td class="py-3 px-4">
                                                <span class="font-medium {{ $transaksi->tipe === 'income' ? 'amount-income' : 'amount-expense' }}">
                                                    {{ $transaksi->tipe === 'income' ? '+' : '-' }}Rp{{ number_format($transaksi->jumlah, 0, ',', '.') }}
                                                </span>
                                            </td>
                                            <td class="py-3 px-4">
                                                @if($canEditSelected)
                                                    <button onclick="deleteTransaksi({{ $transaksi->id }})" class="px-3 py-1 bg-red-500 text-white rounded-lg text-sm hover:bg-red-600">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="py-8 text-center text-gray-500">Belum ada transaksi</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-12 text-gray-500">
                            <p>Pilih tabungan untuk melihat transaksi</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Bottom Buttons -->
        @if($selectedTabungan)
            @php
                $incomeTotal = $transaksis->where('tipe', 'income')->sum('jumlah');
                $expenseTotal = $transaksis->where('tipe', 'expense')->sum('jumlah');
                $saldoAkhir = ($selectedTabungan->jumlah ?? 0) + $incomeTotal - $expenseTotal;
            @endphp
            <div class="mt-6 flex gap-4">
                <button onclick="openModal('shareModal')" class="flex-1 bg-blue-500 text-white py-3 rounded-lg font-medium hover:bg-blue-600">
                    Share
                </button>
                <button type="button" onclick="openReportModal()" class="flex-1 bg-blue-500 text-white py-3 rounded-lg font-medium hover:bg-blue-600">
                    Laporan
                </button>
            </div>
        @endif
    </div>

    <!-- Modal Add Tabungan -->
    <div id="addTabunganModal" class="modal-overlay">
        <div class="modal-content">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold">Tambah Tabungan</h3>
                <button onclick="closeModal('addTabunganModal')" class="text-white hover:text-gray-300">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <p class="text-gray-300 mb-4">Tambah tabungan baru untuk mengelola keuangan Anda.</p>
            <form action="{{ route('tabungan.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Nama Tabungan</label>
                    <input type="text" name="nama" placeholder="Masukkan nama tabungan" required
                        class="w-full px-4 py-2 rounded-lg text-gray-900">
                </div>
                <button type="submit" class="w-full bg-purple-600 text-white py-2 rounded-lg font-medium hover:bg-purple-700">
                    Tambah
                </button>
            </form>
        </div>
    </div>

    <!-- Modal Add Transaksi -->
    <div id="addTransaksiModal" class="modal-overlay">
        <div class="modal-content">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold">Tambah Transaksi</h3>
                <button onclick="closeModal('addTransaksiModal')" class="text-white hover:text-gray-300">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <p class="text-gray-300 mb-4">Tambah transaksi baru untuk mengelola keuangan Anda.</p>
            <form action="{{ route('transaksi.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Nama Transaksi</label>
                    <input type="text" name="nama" placeholder="Masukkan nama transaksi" required
                        class="w-full px-4 py-2 rounded-lg text-gray-900">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Jumlah Transaksi</label>
                    <input type="number" name="jumlah" step="0.01" placeholder="Masukkan jumlah transaksi" required
                        class="w-full px-4 py-2 rounded-lg text-gray-900">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ now()->format('Y-m-d') }}" required
                        class="w-full px-4 py-2 rounded-lg text-gray-900">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Pilih Tabungan</label>
                    <select name="tabungan_id" required class="w-full px-4 py-2 rounded-lg text-gray-900">
                        <option value="">Pilih tabungan</option>
                        @foreach($tabungans as $tab)
                            <option value="{{ $tab->id }}" {{ $selectedTabungan && $selectedTabungan->id == $tab->id ? 'selected' : '' }}>
                                {{ $tab->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Tipe</label>
                    <select name="tipe" required class="w-full px-4 py-2 rounded-lg text-gray-900">
                        <option value="expense">Pengeluaran</option>
                        <option value="income">Pemasukan</option>
                    </select>
                </div>
                <button type="submit" class="w-full bg-purple-600 text-white py-2 rounded-lg font-medium hover:bg-purple-700">
                    Tambah
                </button>
            </form>
        </div>
    </div>

    <!-- Modal Edit Tabungan -->
    <div id="editTabunganModal" class="modal-overlay">
        <div class="modal-content">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold">Edit Tabungan</h3>
                <button onclick="closeModal('editTabunganModal')" class="text-white hover:text-gray-300">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <p class="text-gray-300 mb-4">Ubah nama tabungan Anda.</p>
            <form id="editTabunganForm" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Nama Tabungan</label>
                    <input type="text" name="nama" id="editTabunganNama" placeholder="Masukkan nama tabungan" required
                        class="w-full px-4 py-2 rounded-lg text-gray-900">
                </div>
                <button type="submit" class="w-full bg-purple-600 text-white py-2 rounded-lg font-medium hover:bg-purple-700">
                    Update
                </button>
            </form>
        </div>
    </div>

    <!-- Modal Share -->
    @if($selectedTabungan)
        <div id="shareModal" class="modal-overlay">
            <div class="modal-content">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold">Share | {{ $selectedTabungan->nama }}</h3>
                    <button onclick="closeModal('shareModal')" class="text-white hover:text-gray-300">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <p class="text-gray-300 mb-4">Tambahkan orang lain untuk melihat tabungan ini.</p>
                <form action="{{ route('tabungan.share', $selectedTabungan->id) }}" method="POST" class="mb-4">
                    @csrf
                    <div class="flex gap-2">
                        <input type="email" name="email" placeholder="Masukkan nama atau email" required
                            class="flex-1 px-4 py-2 rounded-lg text-gray-900">
                        <select name="role" required class="px-4 py-2 rounded-lg text-gray-900">
                            <option value="viewer">Viewer</option>
                            <option value="editor">Editor</option>
                            <option value="owner">Owner</option>
                        </select>
                        <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-purple-700">
                            Invite
                        </button>
                    </div>
                </form>
                <div class="space-y-3">
                    @php
                        $sharedUsers = $selectedTabungan->sharedUsers;
                    @endphp
                    @if($sharedUsers->count() > 0)
                        @foreach($sharedUsers as $user)
                            <div class="flex items-center justify-between p-3 bg-blue-900 rounded-lg">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-blue-700 rounded-full flex items-center justify-center">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium">{{ $user->name }}</p>
                                        <p class="text-sm text-gray-300">{{ $user->email }}</p>
                                    </div>
                                </div>
                                <span class="role-badge role-{{ $user->pivot->role }}">
                                    {{ ucfirst($user->pivot->role) }}
                                </span>
                            </div>
                        @endforeach
                    @else
                        <p class="text-gray-300 text-center py-2">Belum ada user yang di-share</p>
                    @endif
                </div>
            </div>
        </div>
    @endif

    @if($selectedTabungan)
    <!-- Modal Laporan -->
    <div id="reportModal" class="modal-overlay">
        <div class="modal-content w-full max-w-3xl bg-white text-gray-900">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-blue-900">Laporan Keuangan - {{ $selectedTabungan->nama }}</h3>
                <button onclick="closeModal('reportModal')" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="reportContent" class="text-sm">
                <div class="flex justify-between mb-4">
                    <div>
                        <p class="font-semibold text-blue-900">Ringkasan</p>
                        <p>Nama Tabungan: {{ $selectedTabungan->nama }}</p>
                        <p>Dibuat: {{ $selectedTabungan->created_at->format('d M Y') }}</p>
                    </div>
                    <div class="text-right">
                        <p>Total Pemasukan: <span class="text-green-600 font-semibold">Rp{{ number_format($incomeTotal,0,',','.') }}</span></p>
                        <p>Total Pengeluaran: <span class="text-red-600 font-semibold">Rp{{ number_format($expenseTotal,0,',','.') }}</span></p>
                        <p>Saldo Akhir: <span class="text-blue-700 font-bold">Rp{{ number_format($saldoAkhir,0,',','.') }}</span></p>
                    </div>
                </div>
                <table class="w-full border border-gray-200 text-xs">
                    <thead class="bg-blue-900 text-white">
                        <tr>
                            <th class="py-2 px-2 text-left">Tanggal</th>
                            <th class="py-2 px-2 text-left">Nama</th>
                            <th class="py-2 px-2 text-left">Tipe</th>
                            <th class="py-2 px-2 text-left">Jumlah</th>
                            <th class="py-2 px-2 text-left">Catatan/ID</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksis as $transaksi)
                            <tr class="border-t">
                                <td class="py-2 px-2">{{ $transaksi->tanggal->format('d M Y, H:i') }}</td>
                                <td class="py-2 px-2">{{ $transaksi->nama }}</td>
                                <td class="py-2 px-2 capitalize">{{ $transaksi->tipe }}</td>
                                <td class="py-2 px-2 {{ $transaksi->tipe === 'income' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $transaksi->tipe === 'income' ? '+' : '-' }}Rp{{ number_format($transaksi->jumlah,0,',','.') }}
                                </td>
                                <td class="py-2 px-2">{{ $transaksi->transaction_id ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 px-2 text-center text-gray-500">Belum ada transaksi</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4 flex gap-3">
                <button onclick="downloadReportAsPDF()" class="flex-1 bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700">
                    Download PDF
                </button>
                <button onclick="closeModal('reportModal')" class="flex-1 bg-gray-200 text-gray-800 py-2 rounded-lg font-medium hover:bg-gray-300">
                    Tutup
                </button>
            </div>
        </div>
    </div>
    @endif

    <!-- Modal Logout -->
    <div id="logoutModal" class="modal-overlay">
        <div class="bg-white rounded-xl p-6 w-full max-w-sm mx-4 text-gray-900">
            <div class="flex justify-between items-center mb-3">
                <h3 class="text-lg font-bold">Konfirmasi</h3>
                <button onclick="closeLogoutModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <p class="mb-4">Yakin ingin logout?</p>
            <div class="flex gap-3">
                <button onclick="confirmLogout()" class="flex-1 bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700">Ya</button>
                <button onclick="closeLogoutModal()" class="flex-1 bg-gray-200 text-gray-800 py-2 rounded-lg font-medium hover:bg-gray-300">Tidak</button>
            </div>
        </div>
    </div>

    <!-- Success Popup -->
    <div id="successPopup" class="success-popup">
        <div class="flex items-center gap-2">
            <i class="fas fa-check-circle"></i>
            <span id="successMessage">Berhasil!</span>
        </div>
    </div>

    <script>
        function openModal(modalId) {
            document.getElementById(modalId).classList.add('active');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
        }

        function selectTabungan(id) {
            window.location.href = '{{ route("tabungan.index") }}/' + id;
        }

        // Close modal when clicking outside
        document.querySelectorAll('.modal-overlay').forEach(overlay => {
            overlay.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('active');
                }
            });
        });

        // Show success popup if there's a success message
        @if(session('success'))
            showSuccessPopup('{{ session("success") }}');
        @endif

        function showSuccessPopup(message) {
            document.getElementById('successMessage').textContent = message;
            document.getElementById('successPopup').classList.add('active');
            setTimeout(() => {
                document.getElementById('successPopup').classList.remove('active');
            }, 3000);
        }

        function openEditTabunganModal(id, nama) {
            document.getElementById('editTabunganNama').value = nama;
            document.getElementById('editTabunganForm').action = '{{ url("/tabungan") }}/' + id;
            openModal('editTabunganModal');
        }

        function deleteTabungan(id) {
            if (confirm('Apakah Anda yakin ingin menghapus tabungan ini? Semua transaksi yang terkait juga akan dihapus.')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ url("/tabungan") }}/' + id;
                
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';
                
                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';
                
                form.appendChild(csrfInput);
                form.appendChild(methodInput);
                document.body.appendChild(form);
                form.submit();
            }
        }

        function deleteTransaksi(id) {
            if (confirm('Apakah Anda yakin ingin menghapus transaksi ini?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ url("/transaksi") }}/' + id;
                
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';
                
                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';
                
                form.appendChild(csrfInput);
                form.appendChild(methodInput);
                document.body.appendChild(form);
                form.submit();
            }
        }

        function openReportModal() {
            openModal('reportModal');
        }

        function applyFilters() {
            var tipeSel = document.getElementById('filterTipeSelect');
            var tanggalInput = document.getElementById('filterTanggalInput');
            if (!tipeSel) return;
            var tipeVal = tipeSel.value;
            var dateVal = tanggalInput ? tanggalInput.value : '';
            var rows = document.querySelectorAll('table.w-full tbody tr[data-tipe]');
            rows.forEach(function(r) {
                var matchTipe = (tipeVal === 'all') || (r.getAttribute('data-tipe') === tipeVal);
                var matchDate = (!dateVal) || (r.getAttribute('data-tanggal') === dateVal);
                r.style.display = (matchTipe && matchDate) ? '' : 'none';
            });
        }
        // initialize filters on load and attach change listeners
        document.addEventListener('DOMContentLoaded', function () {
            applyFilters();
            var tipeSel = document.getElementById('filterTipeSelect');
            if (tipeSel) tipeSel.addEventListener('change', function(){
                syncPillsWithSelect(tipeSel.value);
                applyFilters();
            });
            var tanggalInput = document.getElementById('filterTanggalInput');
            if (tanggalInput) tanggalInput.addEventListener('change', applyFilters);

            // pill listener (desktop)
            var pills = document.querySelectorAll('.filter-pills .pill');
            pills.forEach(function(b){
                b.addEventListener('click', function(){
                    pills.forEach(p=>p.classList.remove('active'));
                    b.classList.add('active');
                    var v = b.getAttribute('data-val');
                    if (tipeSel) {
                        tipeSel.value = v;
                        tipeSel.dispatchEvent(new Event('change'));
                    } else {
                        applyFilters();
                    }
                });
            });

            // helper to sync pills to select value
            function syncPillsWithSelect(val){
                var p = document.querySelectorAll('.filter-pills .pill');
                p.forEach(function(x){ x.classList.toggle('active', x.getAttribute('data-val') === val); });
            }

            // initialize pill state
            if (tipeSel) syncPillsWithSelect(tipeSel.value);
        });

        function downloadReportAsPDF() {
            const content = document.getElementById('reportContent').innerHTML;
            const w = window.open('', '_blank');
            w.document.write(`
                <html>
                    <head>
                        <title>Laporan Keuangan</title>
                        <style>
                            body { font-family: Arial, sans-serif; padding: 16px; }
                            table { width: 100%; border-collapse: collapse; }
                            th, td { border: 1px solid #ccc; padding: 8px; font-size: 12px; }
                            th { background: var(--primary-blue); color: #fff; }
                        </style>
                    </head>
                    <body>${content}</body>
                </html>
            `);
            w.document.close();
            w.focus();
            w.print();
            w.close();
        }

        function openLogoutModal() {
            document.getElementById('logoutModal').classList.add('active');
        }
        function closeLogoutModal() {
            document.getElementById('logoutModal').classList.remove('active');
        }
        function confirmLogout() {
            const form = document.getElementById('logoutForm');
            if (!form) return;
            const token = form.querySelector('input[name=\"_token\"]').value;
            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                credentials: 'same-origin',
            }).finally(() => {
                window.location.href = '{{ url("/") }}';
            });
        }
    </script>
</body>
</html>

