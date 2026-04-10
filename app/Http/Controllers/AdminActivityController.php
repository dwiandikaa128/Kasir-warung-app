<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use App\Exports\AdminActivityExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class AdminActivityController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $adminId = $request->get('admin_id');

        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        // Get all admins with transactions
        $admins = User::orderBy('name')->get();

        // Per-admin summary for the period
        $adminSummaryQuery = Transaction::select(
                'user_id',
                DB::raw('COUNT(*) as jumlah_transaksi'),
                DB::raw('SUM(total) as total_penjualan'),
                DB::raw("SUM(CASE WHEN metode_pembayaran = 'tunai' THEN total ELSE 0 END) as total_tunai"),
                DB::raw("SUM(CASE WHEN metode_pembayaran = 'hutang' THEN total ELSE 0 END) as total_hutang")
            )
            ->whereBetween('tanggal', [$start, $end]);

        if ($adminId) {
            $adminSummaryQuery->where('user_id', $adminId);
        }

        $adminSummary = $adminSummaryQuery
            ->groupBy('user_id')
            ->get()
            ->map(function ($item) {
                $item->user = User::find($item->user_id);
                return $item;
            });

        // Daily breakdown per admin
        $dailyQuery = Transaction::select(
                'user_id',
                DB::raw('DATE(tanggal) as tanggal_aktivitas'),
                DB::raw('COUNT(*) as jumlah_transaksi'),
                DB::raw('SUM(total) as total_penjualan'),
                DB::raw("SUM(CASE WHEN metode_pembayaran = 'tunai' THEN total ELSE 0 END) as total_tunai"),
                DB::raw("SUM(CASE WHEN metode_pembayaran = 'hutang' THEN total ELSE 0 END) as total_hutang")
            )
            ->whereBetween('tanggal', [$start, $end]);

        if ($adminId) {
            $dailyQuery->where('user_id', $adminId);
        }

        $dailyActivities = $dailyQuery
            ->groupBy('user_id', DB::raw('DATE(tanggal)'))
            ->orderBy('tanggal_aktivitas', 'desc')
            ->orderBy('user_id')
            ->get()
            ->map(function ($item) {
                $item->user = User::find($item->user_id);
                $item->tanggal_label = Carbon::parse($item->tanggal_aktivitas)->translatedFormat('d F Y');
                return $item;
            });

        // Today's quick stats
        $todayStart = now()->startOfDay();
        $todayEnd = now()->endOfDay();

        $todayStats = Transaction::select(
                DB::raw('COUNT(*) as jumlah_transaksi'),
                DB::raw('SUM(total) as total_penjualan'),
                DB::raw('COUNT(DISTINCT user_id) as admin_aktif')
            )
            ->whereBetween('tanggal', [$todayStart, $todayEnd])
            ->first();

        // Top admin today
        $topAdminToday = Transaction::select(
                'user_id',
                DB::raw('COUNT(*) as jumlah_transaksi'),
                DB::raw('SUM(total) as total_penjualan')
            )
            ->whereBetween('tanggal', [$todayStart, $todayEnd])
            ->groupBy('user_id')
            ->orderByDesc('total_penjualan')
            ->first();

        if ($topAdminToday) {
            $topAdminToday->user = User::find($topAdminToday->user_id);
        }

        // Grand totals for the period
        $grandTotal = [
            'jumlah_transaksi' => $adminSummary->sum('jumlah_transaksi'),
            'total_penjualan' => $adminSummary->sum('total_penjualan'),
            'total_tunai' => $adminSummary->sum('total_tunai'),
            'total_hutang' => $adminSummary->sum('total_hutang'),
        ];

        return view('admin-activity.index', compact(
            'admins',
            'adminSummary',
            'dailyActivities',
            'todayStats',
            'topAdminToday',
            'grandTotal',
            'startDate',
            'endDate',
            'adminId'
        ));
    }

    public function exportExcel(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $adminId = $request->get('admin_id');

        $filename = 'aktivitas-admin-' . $startDate . '-sd-' . $endDate . '.xlsx';

        return Excel::download(
            new AdminActivityExport($startDate, $endDate, $adminId),
            $filename
        );
    }
}
