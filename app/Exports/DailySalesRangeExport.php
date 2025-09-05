<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class DailySalesRangeExport implements FromCollection, WithHeadings, WithEvents
{
    protected $details;
    protected $startDate;
    protected $endDate;

    public function __construct(Collection $details, $startDate, $endDate)
    {
        $this->details = $details;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        // Group by product_name and sum sold, discount, profit
        $grouped = $this->details->groupBy('product_name')->map(function ($items, $productName) {
            return [
                'Product' => $productName,
                'Quantity Sold' => $items->sum('sold'),
                'Total Discount' => $items->sum('discount'),
                'Total Profit' => $items->sum('profit'),
            ];
        });

        // Add overall TOTAL row
        $grouped->push([
            'Product' => 'TOTAL',
            'Quantity Sold' => $grouped->sum('Quantity Sold'),
            'Total Discount' => $grouped->sum('Total Discount'),
            'Total Profit' => $grouped->sum('Total Profit'),
        ]);

        return collect($grouped->values());
    }

    public function headings(): array
    {
        return ['Product', 'Quantity Sold', 'Total Discount', 'Total Profit'];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Header row styling
                $sheet->getStyle('A1:D1')->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                               'startColor' => ['rgb' => '4CAF50']], // green header
                ]);

                // TOTAL row styling
                $lastRow = $sheet->getHighestRow();
                $sheet->getStyle("A{$lastRow}:D{$lastRow}")->applyFromArray([
                    'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                               'startColor' => ['rgb' => 'C6EFCE']], // light green
                    'font' => ['bold' => true, 'color' => ['rgb' => '006100']], // dark green text
                ]);
            },
        ];
    }
}
