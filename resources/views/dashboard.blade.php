@extends('layouts.app')

@section('title', 'Dashboard - Mofu Cafe')

@section('content')

<style>
    /* ====== DASHBOARD STYLING ====== */
    body {
        background-color: #f8f9fc;
        font-family: 'Poppins', sans-serif;
    }

    /* Sambutan */
    h5.fw-bold {
        color: #1e293b;
    }

     /* KPI CARD */
    .card.kpi-card {
        border-radius: 16px;
        background-color: #ffffff !important;
        transition: all 0.3s ease;
    }

    .card.kpi-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 18px rgba(0, 0, 0, 0.1);
        background: linear-gradient(135deg, #b87352, #d18863) !important;
    }

    /* Icon KPI → kotak rounded */
    .icon-circle {
        width: 48px;
        height: 48px;
        border-radius: 12px; /* dari bulat ke kotak */
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }

    /* Text & icon berubah putih saat hover */
    .card.kpi-card:hover .card-title,
    .card.kpi-card:hover .card-subtitle {
        color: #ffffff !important;
    }

    .card.kpi-card:hover .icon-circle {
        background-color: rgba(255, 255, 255, 0.25) !important;
        color: #ffffff !important;
    }

    /* Content card */
    .content-card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
    }


    /* Grafik */
    .chart-container {
        position: relative;
        height: 280px;
        max-height: 280px;
    }

    /* List Aktivitas */
    .list-group-item {
        border: none;
        border-bottom: 1px solid #f1f5f9;
        padding: 12px 0;
    }

    .list-group-item:last-child {
        border-bottom: none;
    }

    .fw-semibold {
        color: #1e293b;
    }

    .badge {
        font-size: 0.9rem;
        padding: 0.5em 0.8em;
    }

    /* Warna badge lembut */
    .bg-success-subtle {
        background-color: #d1fae5 !important;
    }

    .text-success-emphasis {
        color: #065f46 !important;
    }

    /* Responsif */
    @media (max-width: 768px) {
        .icon-circle {
            width: 45px;
            height: 45px;
            font-size: 20px;
        }
    }

    .activity-card {
    border: none;
    border-radius: 20px;
    margin-top: 24px;
    padding-top: 0;
    background-color: #fff;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
}

.activity-amount {
    background-color: #f3f4f6;
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 0.85rem;
    font-weight: 600;
    color: #374151;
    white-space: nowrap;
}  
</style>

{{-- Header Sambutan --}}
<div class="content-card">
    <h5 class="fw-bold">Dashboard</h5>
    <p class="text-muted">Berikut adalah ringkasan aktivitas di Mofu Cafe hari ini.</p>


{{-- KPI Cards --}}
<div class="row">
    <div class="col-md-6 col-lg-3 mb-4">
        <a href="{{ route('transaksi.index') }}" class="text-decoration-none">
            <div class="card kpi-card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="icon-circle bg-success text-white">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                    <div>
                        <h6 class="card-subtitle mb-1 text-muted">Pendapatan Hari Ini</h6>
                        <h4 class="card-title mb-0 text-dark">
                            Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}
                        </h4>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6 col-lg-3 mb-4">
        <a href="{{ route('transaksi.index') }}" class="text-decoration-none">
            <div class="card kpi-card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="icon-circle bg-primary text-white">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <div>
                        <h6 class="card-subtitle mb-1 text-muted">Transaksi Hari Ini</h6>
                        <h4 class="card-title mb-0 text-dark">
                            {{ $jumlahTransaksiHariIni }} Transaksi
                        </h4>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6 col-lg-3 mb-4">
        <a href="{{ route('products.index') }}" class="text-decoration-none">
            <div class="card kpi-card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="icon-circle bg-warning text-white">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div>
                        <h6 class="card-subtitle mb-1 text-muted">Total Produk</h6>
                        <h4 class="card-title mb-0 text-dark">
                            {{ $totalProduk }} Jenis
                        </h4>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6 col-lg-3 mb-4">
        <a href="{{ route('suppliers.index') }}" class="text-decoration-none">
            <div class="card kpi-card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="icon-circle bg-danger text-white">
                        <i class="bi bi-truck"></i>
                    </div>
                    <div>
                        <h6 class="card-subtitle mb-1 text-muted">Total Supplier</h6>
                        <h4 class="card-title mb-0 text-dark">
                            {{ $totalSupplier }} Supplier
                        </h4>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

{{-- CHART & ACTIVITY --}}
<div class="row g-4 align-items-stretch">
    <div class="col-lg-8">
        <div class="card content-card bg-white h-100">
            <h6 class="fw-bold mb-3">Pendapatan 7 Hari Terakhir</h6>
            <div class="chart-container">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4 mt-lg-4">
    <div class="card activity-card bg-white h-100">
        <div class="card-body">
            <h6 class="fw-bold mb-4">Aktivitas Terbaru</h6>

            <ul class="list-unstyled">
                @forelse($aktivitasTerbaru as $aktivitas)
                    <li class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <div class="fw-semibold">
                                Transaksi #{{ $aktivitas->id }}
                            </div>
                            <small class="text-muted">
                                {{ count($aktivitas->details) }} item oleh {{ $aktivitas->nama_kasir }}
                            </small>
                        </div>

                        <span class="activity-amount">
                            Rp {{ number_format($aktivitas->total_harga, 0, ',', '.') }}
                        </span>
                    </li>
                @empty
                    <li class="text-muted">Tidak ada aktivitas terbaru.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('salesChart');
    if (!canvas) {
        console.error('Canvas salesChart tidak ditemukan');
        return;
    }

    const labels = @json($chartLabels ?? []);
    const data   = @json($chartData ?? []);

    if (labels.length === 0 || data.length === 0) {
        console.warn('Data chart kosong');
        return;
    }

    new Chart(canvas.getContext('2d'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Pendapatan',
                data: data,
                backgroundColor: 'rgba(75, 192, 192, 0.6)',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: value => 'Rp ' + value.toLocaleString('id-ID')
                    }
                }
            }
        }
    });
});
</script>
@endsection
