<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\DebtPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DebtController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');

        $debts = Transaction::where('metode_pembayaran', 'hutang')
            ->when($search, function ($q) use ($search) {
                $q->where('nama_pelanggan', 'like', "%{$search}%")
                  ->orWhere('kode_transaksi', 'like', "%{$search}%");
            })
            ->when($status, fn($q) => $q->where('status_hutang', $status))
            ->orderByRaw("CASE WHEN status_hutang = 'belum_lunas' THEN 0 ELSE 1 END")
            ->orderBy('tanggal', 'desc')
            ->paginate(15);

        $totalPiutang = Transaction::where('metode_pembayaran', 'hutang')
            ->where('status_hutang', 'belum_lunas')
            ->sum('sisa_hutang');

        $jatuhTempoCount = Transaction::where('metode_pembayaran', 'hutang')
            ->where('status_hutang', 'belum_lunas')
            ->count();

        $pelunasanHariIni = DebtPayment::whereDate('tanggal', today())->sum('jumlah_bayar');
        $pelunasanHariIniCount = DebtPayment::whereDate('tanggal', today())->count();

        return view('debts.index', compact('debts', 'totalPiutang', 'jatuhTempoCount', 'pelunasanHariIni', 'pelunasanHariIniCount', 'search', 'status'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load('items', 'debtPayments', 'user');
        return view('debts.show', compact('transaction'));
    }

    public function pay(Request $request, Transaction $transaction)
    {
        $request->validate([
            'jumlah_bayar' => 'required|numeric|min:1|max:' . $transaction->sisa_hutang,
            'keterangan' => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            DebtPayment::create([
                'transaction_id' => $transaction->id,
                'jumlah_bayar' => $request->jumlah_bayar,
                'tanggal' => now(),
                'keterangan' => $request->keterangan,
            ]);

            $newSisa = $transaction->sisa_hutang - $request->jumlah_bayar;
            $transaction->update([
                'sisa_hutang' => $newSisa,
                'bayar' => $transaction->bayar + $request->jumlah_bayar,
                'status_hutang' => $newSisa <= 0 ? 'lunas' : 'belum_lunas',
            ]);

            DB::commit();
            return back()->with('success', 'Pembayaran hutang berhasil dicatat.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }
}
