<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fintrack - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
    <style>
        :root{
            /* palet diambil dari mock dashboard */
            --nav-blue:#06497b;
            --nav-inner:#0a6db2;
            --accent:#1cc3ff;
            --card-blue:#0f82d1;
            --card-blue-dark:#0a64a8;
            --card-soft:#f5f9ff;
            --text-dark:#0b2b4a;
        }
        body{
            background: linear-gradient(140deg, #0b4f86 0%, #0a74b8 55%, #0e86d7 100%);
            min-height:100vh;
        }
        .bg-blue-custom{
            background: linear-gradient(90deg, var(--nav-blue), var(--nav-inner));
            border-bottom: 3px solid rgba(0,0,0,0.2);
            box-shadow: inset 0 -8px 0 rgba(0,0,0,0.08);
        }
        .nav-link{
            font-size: 1rem;
            transition: transform .2s ease, background-color .2s ease, color .2s ease;
            color:#fff;
            padding:10px 16px;
            border-radius:9999px;
        }
        .nav-link:hover{background:rgba(255,255,255,0.12);transform:translateY(-1px);}
        .nav-link.bg-blue-700,
        .nav-link.active{color:var(--accent);font-weight:800;background:rgba(255,255,255,0.14);}
        .bg-light-blue{background:transparent;}
        .mini-card{
            background: linear-gradient(135deg, var(--card-blue), var(--card-blue-dark));
            border-radius:16px;
            padding:14px 16px;
            color:#fff;
            box-shadow:0 10px 24px rgba(3,41,73,0.3);
        }
        .card-glass{
            background: linear-gradient(180deg, #ffffff, #f4f8ff);
            border:1px solid rgba(11,79,122,0.06);
            border-radius:18px;
            box-shadow:0 14px 32px rgba(3,32,63,0.12);
        }
        .card-header-text{color:var(--text-dark);}
        .muted{color:#6b7a90;}
    </style>
</head>
<body class="bg-light-blue">
    <!-- Top Navigation Bar -->
    <div class="bg-blue-custom text-white py-4">
        <div class="container mx-auto flex justify-between items-center px-4 lg:px-0">
            <div class="text-2xl font-bold">FINTRACK</div>
            <nav class="flex gap-4 items-center">
                <a href="{{ route('dashboard') }}" class="nav-link bg-blue-700">Home</a>
                <a href="{{ route('tabungan.index') }}" class="nav-link">Tabungan</a>
                <a href="{{ route('profil.index') }}" class="nav-link">Profil</a>
                <button type="button" onclick="dashboardLogout()" class="nav-link">Logout</button>
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto p-6">
        <!-- Top Row - Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-6">
            <!-- Jumlah Tabungan Card -->
            <div class="mini-card">
                <p class="text-sm text-white/80">Total Tabungan</p>
                <h3 class="text-2xl font-black">{{ $tabungansCount }} tabungan</h3>
                <div class="mt-3 h-16">
                    <canvas id="creditBalanceChart"></canvas>
                </div>
            </div>

            <!-- Spent this month Card -->
            <div class="mini-card">
                <p class="text-sm text-white/80">Pengeluaran</p>
                <h3 class="text-2xl font-black">Rp{{ number_format($expenseThisMonth, 0, ',', '.') }}</h3>
                <div class="mt-3 h-16">
                    <canvas id="spentChart"></canvas>
                </div>
            </div>

            <!-- Earnings Card -->
            <div class="mini-card">
                <p class="text-sm text-white/80">Pendapatan</p>
                <h3 class="text-2xl font-black">Rp{{ number_format($incomeThisMonth, 0, ',', '.') }}</h3>
                <div class="mt-3 h-16">
                    <canvas id="earningsChart"></canvas>
                </div>
            </div>

            <!-- Total Balance Card -->
            <div class="mini-card">
                <p class="text-sm text-white/80">Jumlah Saldo</p>
                <h3 class="text-2xl font-black">Rp{{ number_format($totalBalance, 0, ',', '.') }}</h3>
                <div class="mt-3 h-16">
                    <canvas id="totalBalanceChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Middle Row -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            <!-- Left Column - Friendlist -->
            <div class="lg:col-span-1 card-glass p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-semibold card-header-text">Your Teman</h3>
                    <span class="text-sm muted">{{ $friends->count() }} teman</span>
                </div>
                <div class="space-y-4">
                    @forelse($friends as $friend)
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full overflow-hidden bg-white/10 border border-white/20 flex items-center justify-center">
                                    @if($friend->foto_profil)
                                        <img src="{{ Storage::url($friend->foto_profil) }}" alt="{{ $friend->name }}" class="w-full h-full object-cover">
                                    @else
                                        <i class="fas fa-user text-blue-500"></i>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-medium card-header-text">{{ $friend->name }}</p>
                                    <p class="text-sm muted">{{ $friend->pivot->updated_at?->diffForHumans() }}</p>
                                </div>
                            </div>
                            <span class="text-sm text-green-500 font-semibold">{{ '@'.$friend->username }}</span>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm">Belum ada teman.</p>
                    @endforelse
                </div>
            </div>

            <!-- Right Column - Balance Chart -->
            <div class="lg:col-span-2 card-glass p-6">
                <div class="flex justify-between items-center mb-4">
                    <div>
                        <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">On track</span>
                        <h3 class="text-2xl font-bold mt-1 card-header-text">Grafik Saldo</h3>
                        <p class="muted">Per bulan (tahun berjalan)</p>
                    </div>
                    <div class="text-sm muted">Total saldo: Rp{{ number_format($totalBalance, 0, ',', '.') }}</div>
                </div>
                <div class="h-64">
                    <canvas id="balanceChart"></canvas>
                </div>
            </div>
        </div>

        <!-- New Row - Income & Expense Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <div class="card-glass p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-semibold card-header-text">Grafik Pendapatan</h3>
                    <span class="text-sm muted">Tahun berjalan</span>
                </div>
                <div class="h-56">
                    <canvas id="incomeMonthlyChart"></canvas>
                </div>
            </div>
            <div class="card-glass p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-semibold card-header-text">Grafik Pengeluaran</h3>
                    <span class="text-sm muted">Tahun berjalan</span>
                </div>
                <div class="h-56">
                    <canvas id="expenseMonthlyChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Bottom Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- (section removed per request) -->
        </div>
    </div>

    <form id="dashboardLogoutForm" method="POST" action="{{ url('/logout') }}" class="hidden">
        @csrf
    </form>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        function dashboardLogout() {
            const form = document.getElementById('dashboardLogoutForm');
            if (form) form.submit();
        }

        document.addEventListener('DOMContentLoaded', function() {
            const monthLabels = @json($monthLabels);
            const incomeSeries = @json($incomeSeries);
            const expenseSeries = @json($expenseSeries);
            const totalBalance = {{ (float) $totalBalance }};
            const incomeThisMonth = {{ (float) $incomeThisMonth }};
            const expenseThisMonth = {{ (float) $expenseThisMonth }};

            // helper untuk cek data kosong
            const hasIncome = incomeSeries.some(v => v > 0);
            const hasExpense = expenseSeries.some(v => v > 0);
            const hasMonthlyData = hasIncome || hasExpense;

        // mini charts for top cards
        function makeMiniChart(canvasId, data, color){
            const el = document.getElementById(canvasId);
            if(!el) return;
            const hasData = data.some(v => v !== null && v !== undefined);
            if(!hasData){
                el.parentElement.innerHTML = '<div class="h-full flex items-center justify-center text-white/70 text-xs">No data</div>';
                return;
            }
            new Chart(el, {
                type: 'line',
                data: {
                    labels: data.map((_,i)=>i+1),
                    datasets: [{
                        data,
                        borderColor: color,
                        backgroundColor: Chart.helpers.color(color).alpha(0.18).rgbString(),
                        fill: true,
                        borderWidth: 2,
                        tension: 0.4,
                        pointRadius: 0
                    }]
                },
                options: {
                    responsive:true,
                    maintainAspectRatio:false,
                    plugins:{legend:{display:false},tooltip:{enabled:false}},
                    scales:{
                        x:{display:false},
                        y:{display:false}
                    }
                }
            });
        }

            // mini charts data (fallback jika kosong)
            const fallback = [5,6,7,6,8,10,9,11,12,11,13,14];
            const creditData = hasIncome || hasExpense ? incomeSeries.map((v,i)=>((incomeSeries[i]||0)-(expenseSeries[i]||0))) : fallback;
            const spentData = hasExpense ? expenseSeries : fallback;
            const earnData = hasIncome ? incomeSeries : fallback.map(v=>v/1.3);
            const totalData = creditData.reduce((acc,v)=>{acc.sum=(acc.sum||0)+(v||0); acc.list.push(acc.sum); return acc;},{sum:0,list:[]}).list;

            makeMiniChart('creditBalanceChart', creditData, '#ffffff');
            makeMiniChart('spentChart', spentData, '#ffd166');
            makeMiniChart('earningsChart', earnData, '#06d6a0');
            makeMiniChart('totalBalanceChart', totalData, '#118ab2');

            // Balance Chart (Main) -> distribusi income vs expense per bulan
            const balanceCtx = document.getElementById('balanceChart');
            if (balanceCtx) {
                if (hasMonthlyData) {
                    new Chart(balanceCtx, {
                        type: 'bar',
                        data: {
                            labels: monthLabels,
                            datasets: [
                                { label: 'Income', data: incomeSeries, backgroundColor: '#10b981', borderRadius: 6 },
                                { label: 'Expense', data: expenseSeries, backgroundColor: '#ef4444', borderRadius: 6 }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { display: true }, tooltip: { enabled: true, mode: 'index', intersect: false } },
                            scales: {
                                x: { stacked: true, grid: { display: false }, ticks: { color: '#9ca3af' } },
                                y: { stacked: true, beginAtZero: true, grid: { color: '#f3f4f6' }, ticks: { color: '#9ca3af' } }
                            }
                        }
                    });
                } else {
                    balanceCtx.parentElement.innerHTML = '<div class="h-full flex items-center justify-center text-gray-500 text-sm">Belum ada transaksi untuk ditampilkan.</div>';
                }
            }

            // Credit Balance Mini Chart (Bottom) -> income vs expense per bulan
            const creditBalanceMiniCtx = document.getElementById('creditBalanceMiniChart');
            if (creditBalanceMiniCtx) {
                if (hasMonthlyData) {
                    new Chart(creditBalanceMiniCtx, {
                        type: 'line',
                        data: {
                            labels: monthLabels,
                            datasets: [
                                { label: 'Income', data: incomeSeries, borderColor: '#10b981', backgroundColor: 'rgba(16, 185, 129, 0.1)', borderWidth: 2, tension: 0.4, fill: true, pointRadius: 2 },
                                { label: 'Expense', data: expenseSeries, borderColor: '#ef4444', backgroundColor: 'rgba(239, 68, 68, 0.1)', borderWidth: 2, tension: 0.4, fill: true, pointRadius: 2 }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { display: true, labels: { color: '#6b7280', boxWidth: 10 } }, tooltip: { enabled: true } },
                            scales: { x: { grid: { display: false }, ticks: { color: '#9ca3af' } }, y: { grid: { color: '#f3f4f6' }, ticks: { color: '#9ca3af' }, beginAtZero: true } }
                        }
                    });
                } else {
                    creditBalanceMiniCtx.parentElement.innerHTML = '<div class="h-full flex items-center justify-center text-gray-500 text-sm">Belum ada data.</div>';
                }
            }

            // Income Monthly Chart
            const incomeMonthlyCtx = document.getElementById('incomeMonthlyChart');
            if (incomeMonthlyCtx) {
                if (hasIncome) {
                    new Chart(incomeMonthlyCtx, {
                        type: 'bar',
                        data: { labels: monthLabels, datasets: [{ label: 'Income', data: incomeSeries, backgroundColor: '#10b981', borderRadius: 4 }] },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { display: false }, tooltip: { enabled: true } },
                            scales: { x: { grid: { display: false }, ticks: { color: '#9ca3af' } }, y: { beginAtZero: true, grid: { color: '#f3f4f6' }, ticks: { color: '#9ca3af' } } }
                        }
                    });
                } else {
                    incomeMonthlyCtx.parentElement.innerHTML = '<div class="h-full flex items-center justify-center text-gray-500 text-sm">Belum ada pemasukan.</div>';
                }
            }

            // Expense Monthly Chart
            const expenseMonthlyCtx = document.getElementById('expenseMonthlyChart');
            if (expenseMonthlyCtx) {
                if (hasExpense) {
                    new Chart(expenseMonthlyCtx, {
                        type: 'bar',
                        data: { labels: monthLabels, datasets: [{ label: 'Expense', data: expenseSeries, backgroundColor: '#ef4444', borderRadius: 4 }] },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { display: false }, tooltip: { enabled: true } },
                            scales: { x: { grid: { display: false }, ticks: { color: '#9ca3af' } }, y: { beginAtZero: true, grid: { color: '#f3f4f6' }, ticks: { color: '#9ca3af' } } }
                        }
                    });
                } else {
                    expenseMonthlyCtx.parentElement.innerHTML = '<div class="h-full flex items-center justify-center text-gray-500 text-sm">Belum ada pengeluaran.</div>';
                }
            }

            // Total Spent Chart (Bar Chart) -> expenseSeries
            const totalSpentCtx = document.getElementById('totalSpentChart');
            if (totalSpentCtx) {
                if (hasExpense) {
                    new Chart(totalSpentCtx, {
                        type: 'bar',
                        data: {
                            labels: monthLabels,
                            datasets: [{
                                label: 'Spent',
                                data: expenseSeries,
                                backgroundColor: function(context) {
                                    const index = context.dataIndex;
                                    return index === (new Date().getMonth()) ? '#3b82f6' : '#e5e7eb';
                                },
                                borderWidth: 0,
                                borderRadius: 4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { display: false }, tooltip: { enabled: true } },
                            scales: {
                                x: { grid: { display: false }, ticks: { color: '#9ca3af', font: { size: 10 } } },
                                y: { grid: { color: '#f3f4f6' }, ticks: { color: '#9ca3af', font: { size: 10 } }, beginAtZero: true, display: true }
                            }
                        }
                    });
                } else {
                    totalSpentCtx.parentElement.innerHTML = '<div class="h-full flex items-center justify-center text-gray-500 text-sm">Belum ada pengeluaran.</div>';
                }
            }
        });
    </script>
</body>
</html>
