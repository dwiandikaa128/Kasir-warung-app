<?php

namespace App\Exports;

use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class AdminActivityExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithEvents, WithTitle
{
    protected string $startDate;
    protected string $endDate;
    protected ?int $adminId;

    public function __construct(string $startDate, string $endDate, ?int $adminId = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->adminId = $adminId;
    }

    public function title(): string
    {
        return 'Aktivitas Admin';
    }

    public function collection()
    {
        $query = Transaction::select(
                'user_id',
                DB::raw('DATE(tanggal) as tanggal_aktivitas'),
                DB::raw('COUNT(*) as jumlah_transaksi'),
                DB::raw('SUM(total) as total_penjualan'),
                DB::raw("SUM(CASE WHEN metode_pembayaran = 'tunai' THEN total ELSE 0 END) as total_tunai"),
                DB::raw("SUM(CASE WHEN metode_pembayaran = 'hutang' THEN total ELSE 0 END) as total_hutang")
            )
            ->whereBetween('tanggal', [
                Carbon::parse($this->startDate)->startOfDay(),
                Carbon::parse($this->endDate)->endOfDay()
            ]);

        if ($this->adminId) {
            $query->where('user_id', $this->adminId);
        }

        $results = $query->groupBy('user_id', DB::raw('DATE(tanggal)'))
            ->orderBy('tanggal_aktivitas', 'desc')
            ->orderBy('user_id')
            ->get();

        $rows = collect();
        $no = 1;

        foreach ($results as $row) {
            $user = User::find($row->user_id);
            $rows->push([
                'no' => $no++,
                'tanggal' => Carbon::parse($row->tanggal_aktivitas)->format('d/m/Y'),
                'admin' => $user ? $user->name : 'Unknown',
                'jumlah_transaksi' => $row->jumlah_transaksi,
                'total_penjualan' => $row->total_penjualan,
                'total_tunai' => $row->total_tunai,
                'total_hutang' => $row->total_hutang,
            ]);
        }

        // Add summary row
        if ($rows->isNotEmpty()) {
            $rows->push([
                'no' => '',
                'tanggal' => '',
                'admin' => 'TOTAL',
                'jumlah_transaksi' => $rows->sum('jumlah_transaksi'),
                'total_penjualan' => $rows->sum('total_penjualan'),
                'total_tunai' => $rows->sum('total_tunai'),
                'total_hutang' => $rows->sum('total_hutang'),
            ]);
        }

        return $rows;
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Admin',
            'Jumlah Transaksi',
            'Total Penjualan (Rp)',
            'Total Tunai (Rp)',
            'Total Hutang (Rp)',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 14,
            'C' => 22,
            'D' => 18,
            'E' => 22,
            'F' => 20,
            'G' => 20,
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
                $lastCol = 'G';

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
                $sheet->getStyle("E2:{$lastCol}{$lastRow}")
                    ->getNumberFormat()
                    ->setFormatCode('#,##0');

                // Center align specific columns
                $sheet->getStyle("A2:A{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("B2:B{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("D2:D{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Right align currency columns
                $sheet->getStyle("E2:G{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                // Bold the last (summary) row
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
