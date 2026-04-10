<?php

namespace App\Exports;

use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ReportExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithEvents, WithTitle
{
    protected string $period;
    protected string $date;
    protected Carbon $startDate;
    protected Carbon $endDate;
    protected string $periodLabel;

    public function __construct(string $period, string $date)
    {
        $this->period = $period;
        $this->date = $date;

        $carbonDate = Carbon::parse($date);

        switch ($period) {
            case 'daily':
                $this->startDate = $carbonDate->copy()->startOfDay();
                $this->endDate = $carbonDate->copy()->endOfDay();
                $this->periodLabel = $carbonDate->translatedFormat('d F Y');
                break;
            case 'weekly':
                $this->startDate = $carbonDate->copy()->startOfWeek();
                $this->endDate = $carbonDate->copy()->endOfWeek();
                $this->periodLabel = $this->startDate->translatedFormat('d M') . ' - ' . $this->endDate->translatedFormat('d M Y');
                break;
            case 'monthly':
            default:
                $this->startDate = $carbonDate->copy()->startOfMonth();
                $this->endDate = $carbonDate->copy()->endOfMonth();
                $this->periodLabel = $carbonDate->translatedFormat('F Y');
                break;
        }
    }

    public function title(): string
    {
        return 'Laporan Penjualan';
    }

    public function collection()
    {
        $transactions = Transaction::with('user')
            ->whereBetween('tanggal', [$this->startDate, $this->endDate])
            ->orderBy('tanggal', 'desc')
            ->get();

        $rows = collect();
        $no = 1;

        foreach ($transactions as $trx) {
            $rows->push([
                'no' => $no++,
                'tanggal' => $trx->tanggal->format('d/m/Y H:i'),
                'kode_transaksi' => $trx->kode_transaksi,
                'kasir' => $trx->user->name ?? 'Unknown',
                'pelanggan' => $trx->nama_pelanggan ?? 'Umum',
                'metode' => $trx->metode_pembayaran === 'tunai' ? 'Tunai' : 'Hutang',
                'total' => $trx->total,
                'bayar' => $trx->bayar,
                'kembalian' => $trx->kembalian,
                'status' => $trx->metode_pembayaran === 'tunai' ? 'Lunas' : ($trx->status_hutang === 'lunas' ? 'Lunas' : 'Belum Lunas'),
            ]);
        }

        // Summary row
        if ($rows->isNotEmpty()) {
            $rows->push([
                'no' => '',
                'tanggal' => '',
                'kode_transaksi' => '',
                'kasir' => '',
                'pelanggan' => '',
                'metode' => 'TOTAL',
                'total' => $rows->sum('total'),
                'bayar' => $rows->sum('bayar'),
                'kembalian' => $rows->sum('kembalian'),
                'status' => '',
            ]);
        }

        return $rows;
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Kode Transaksi',
            'Kasir',
            'Pelanggan',
            'Metode',
            'Total (Rp)',
            'Bayar (Rp)',
            'Kembalian (Rp)',
            'Status',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 18,
            'C' => 22,
            'D' => 18,
            'E' => 18,
            'F' => 10,
            'G' => 18,
            'H' => 18,
            'I' => 18,
            'J' => 14,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0057CD']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastRow = $sheet->getHighestRow();
                $lastCol = 'J';

                // All cells border
                $sheet->getStyle("A1:{$lastCol}{$lastRow}")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'D1D5DB'],
                        ],
                    ],
                ]);

                // Header row height
                $sheet->getRowDimension(1)->setRowHeight(30);

                // Number format for currency columns
                $sheet->getStyle("G2:I{$lastRow}")
                    ->getNumberFormat()
                    ->setFormatCode('#,##0');

                // Center align
                $sheet->getStyle("A2:A{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("F2:F{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("J2:J{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Right align currency
                $sheet->getStyle("G2:I{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                // Bold summary row
                if ($lastRow > 1) {
                    $sheet->getStyle("A{$lastRow}:{$lastCol}{$lastRow}")->applyFromArray([
                        'font' => ['bold' => true, 'size' => 11],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EFF6FF']],
                    ]);
                }
            },
        ];
    }
}
