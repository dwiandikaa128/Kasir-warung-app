<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'kode_transaksi',
        'total',
        'bayar',
        'kembalian',
        'metode_pembayaran',
        'nama_pelanggan',
        'kontak_pelanggan',
        'status_hutang',
        'sisa_hutang',
        'tanggal',
        'user_id',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
        'total' => 'decimal:2',
        'bayar' => 'decimal:2',
        'kembalian' => 'decimal:2',
        'sisa_hutang' => 'decimal:2',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }

    public function debtPayments(): HasMany
    {
        return $this->hasMany(DebtPayment::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isLunas(): bool
    {
        return $this->status_hutang === 'lunas' || $this->metode_pembayaran === 'tunai';
    }

    public static function generateKode(): string
    {
        $today = now()->format('Ymd');
        $lastTransaction = self::where('kode_transaksi', 'like', "TRX-{$today}-%")
            ->orderBy('kode_transaksi', 'desc')
            ->first();

        if ($lastTransaction) {
            $lastNumber = (int) substr($lastTransaction->kode_transaksi, -3);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return "TRX-{$today}-" . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }
}
