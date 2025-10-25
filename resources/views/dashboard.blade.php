<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penjualan Mobil - BI Style</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    @vite('resources/css/dashboard.css')
</head>
<body>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <i class="bi bi-bar-chart-line"></i> Dashboard Mobil
        </div>
        <ul class="sidebar-menu">
            <li><a href="#" class="active"><i class="bi bi-house-door"></i> Dashboard</a></li>
            <li><a href="#"><i class="bi bi-table"></i> Sales Data</a></li>
            <li><a href="#"><i class="bi bi-file-earmark-bar-graph"></i> Reports</a></li>
            <li><a href="#"><i class="bi bi-gear"></i> Settings</a></li>
        </ul>
        <div class="sidebar-footer">
            <a href="mailto:contact@example.com">Contact Us</a> | <span>v1.0</span>
        </div>
    </div>

    <button id="toggleBtn" class="toggle-btn"><i class="bi bi-list"></i></button>

    <div class="main-content" id="mainContent">
        <div class="header d-flex justify-content-between align-items-center">
    <div>
        <h1>Dashboard Penjualan Mobil</h1>
        <p><strong>Selamat datang, {{ $user->name }}!</strong></p>
        <p>Data Terakhir Update: {{ now()->format('d M Y, H:i') }} | Powered by Laravel BI</p>
    </div>
    <div>
        <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="btn btn-danger">
        <i class="bi bi-box-arrow-right"></i> Logout
    </button>
</form>

    </div>
</div>


        <!-- Statistik -->
        <h2 class="section-title mt-4 mb-3">Statistik Penjualan</h2>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <i class="bi bi-cash-coin stat-icon"></i>
                        <div class="stat-value">Rp {{ number_format($totalSales, 0, ',', '.') }}</div>
                        <div class="stat-label">Total Penjualan</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <i class="bi bi-receipt stat-icon"></i>
                        <div class="stat-value">{{ $totalTransactions }}</div>
                        <div class="stat-label">Jumlah Transaksi</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <i class="bi bi-graph-up stat-icon"></i>
                        <div class="stat-value">Rp {{ number_format($averageSale, 0, ',', '.') }}</div>
                        <div class="stat-label">Rata-rata Penjualan</div>
                    </div>
                </div>
            </div>
        </div>

        <h2 class="section-title mt-5 mb-3">Grafik Penjualan</h2>
        <div class="row g-4">
            <div class="col-lg-6 col-md-12">
                <div class="card">
                    <div class="card-header">Total Penjualan per Hari</div>
                    <div class="card-body chart-container">
                        <canvas id="salesPerDayChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-md-12">
                <div class="card">
                    <div class="card-header">Total Penjualan per Brand</div>
                    <div class="card-body chart-container">
                        <canvas id="salesPerBrandChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-2">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">Total Penjualan per Cabang</div>
                    <div class="card-body chart-container">
                        <canvas id="salesPerBranchChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const chartData = {
            salesPerDay: @json($salesPerDay),
            salesPerBrand: @json($salesPerBrand),
            salesPerBranch: @json($salesPerBranch)
        };
    </script>
    @vite('resources/js/dashboard.js')
</body>
</html>
