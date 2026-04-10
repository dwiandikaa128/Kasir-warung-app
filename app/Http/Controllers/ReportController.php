<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Setting;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Exports\ReportExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'monthly');
        $date = $request->get('date', now()->format('Y-m-d'));

        $data = $this->getReportData($period, $date);

        return view('reports.index', array_merge($data, ['period' => $period, 'date' => $date]));
    }

    private function getReportData(string $period, string $date): array
    {
        $carbonDate = Carbon::parse($date);

        switch ($period) {
            case 'daily':
                $startDate = $carbonDate->copy()->startOfDay();
                $endDate = $carbonDate->copy()->endOfDay();
                $periodLabel = $carbonDate->translatedFormat('d F Y');
                break;
            case 'weekly':
                $startDate = $carbonDate->copy()->startOfWeek();
                $endDate = $carbonDate->copy()->endOfWeek();
                $periodLabel = $startDate->translatedFormat('d M') . ' - ' . $endDate->translatedFormat('d M Y');
                break;
            case 'monthly':
            default:
                $startDate = $carbonDate->copy()->startOfMonth();
                $endDate = $carbonDate->copy()->endOfMonth();
                $periodLabel = $carbonDate->translatedFormat('F Y');
                break;
        }

        $transactions = Transaction::whereBetween('tanggal', [$startDate, $endDate]);

        $totalPendapatan = (clone $transactions)->sum('total');
        $jumlahTransaksi = (clone $transactions)->count();
        $totalHutang = (clone $transactions)->where('metode_pembayaran', 'hutang')
            ->where('status_hutang', 'belum_lunas')
            ->sum('sisa_hutang');

        // Produk terlaris
        $produkTerlaris = TransactionItem::select('nama_barang', DB::raw('SUM(jumlah) as total_qty'), DB::raw('SUM(subtotal) as total_revenue'))
            ->whereHas('transaction', fn($q) => $q->whereBetween('tanggal', [$startDate, $endDate]))
            ->groupBy('nama_barang')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        // Daily chart data (for bar chart)
        $dailyData = Transaction::select(
                DB::raw('DATE(tanggal) as tgl'),
                DB::raw('SUM(total) as revenue'),
                DB::raw('COUNT(*) as trx_count')
            )
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->groupBy(DB::raw('DATE(tanggal)'))
            ->orderBy('tgl')
            ->get();

        // Recent transactions
        $recentTransactions = Transaction::with('user')
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->orderBy('tanggal', 'desc')
            ->limit(20)
            ->get();

        return compact(
            'totalPendapatan',
            'jumlahTransaksi',
            'totalHutang',
            'produkTerlaris',
            'dailyData',
            'recentTransactions',
            'periodLabel',
            'startDate',
            'endDate'
        );
    }

    public function exportPdf(Request $request)
    {
        $period = $request->get('period', 'monthly');
        $date = $request->get('date', now()->format('Y-m-d'));

        $data = $this->getReportData($period, $date);

        $settings = [
            'nama_toko' => Setting::get('nama_toko', 'Precision Merchant'),
            'alamat_toko' => Setting::get('alamat_toko', 'Jl. Contoh No. 1'),
        ];

        $pdf = Pdf::loadView('reports.pdf', array_merge($data, $settings, ['period' => $period]))
            ->setPaper('a4', 'landscape');

        return $pdf->download("laporan-{$period}-{$date}.pdf");
    }

    public function exportExcel(Request $request)
    {
        $period = $request->get('period', 'monthly');
        $date = $request->get('date', now()->format('Y-m-d'));

        $filename = "laporan-{$period}-{$date}.xlsx";

        return Excel::download(new ReportExport($period, $date), $filename);
    }
}
