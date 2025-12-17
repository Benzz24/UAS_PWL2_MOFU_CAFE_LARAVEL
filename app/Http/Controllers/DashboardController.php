<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Member;
use App\Models\Promo;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman utama dashboard
     */
    public function index(): View
    {
        // ===============================
        // 1. KPI / Summary Cards
        // ===============================

        $pendapatanHariIni = Transaction::whereDate('created_at', today())
            ->sum('total_price');

        $jumlahTransaksiHariIni = Transaction::whereDate('created_at', today())
            ->count();

        $totalMenu = Menu::count();
        $totalMember = Member::count();
        $totalKategori = Category::count();
        $totalPromo = Promo::count();

        // ===============================
        // 2. Grafik Transaksi 7 Hari Terakhir
        // ===============================

        $salesData = Transaction::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_price) as total')
            )
            ->where('created_at', '>=', now()->subDays(6))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Inisialisasi tanggal (biar ga bolong)
        $chartLabels = [];
        $chartData = [];

        for ($i = 6; $i >= 0; $i--) {
            $dateKey = now()->subDays($i)->format('Y-m-d');
            $chartLabels[] = now()->subDays($i)->format('d M');
            $chartData[$dateKey] = 0;
        }

        foreach ($salesData as $item) {
            $chartData[$item->date] = $item->total;
        }

        $chartData = array_values($chartData);

        // ===============================
        // 3. Transaksi Terbaru
        // ===============================

        $transaksiTerbaru = Transaction::with(['member'])
            ->latest()
            ->take(5)
            ->get();

        // ===============================
        // 4. Kirim ke View Dashboard
        // ===============================

        return view('dashboard', compact(
            'pendapatanHariIni',
            'jumlahTransaksiHariIni',
            'totalMenu',
            'totalMember',
            'totalKategori',
            'totalPromo',
            'chartLabels',
            'chartData',
            'transaksiTerbaru'
        ));
    }
}
