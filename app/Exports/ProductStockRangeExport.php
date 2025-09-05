<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\BeforeExport;
use Maatwebsite\Excel\Events\AfterSheet;

class ProductStockRangeExport implements FromCollection, WithHeadings, WithEvents
{
    protected $product;
    protected $transactions;
    protected $startDate;
    protected $endDate;

    public function __construct($product, Collection $transactions, $startDate, $endDate)
    {
        $this->product = $product;
        $this->transactions = $transactions;
        $this->startDate = $startDate->format('d M Y');
        $this->endDate = $endDate->format('d M Y');
    }

    public function collection()
    {
        $stockIn = $this->transactions->where('type', 'in')->values();
        $stockOut = $this->transactions->where('type', 'out')->values();

        $collection = collect();

        // -------------------
        // Stock In
        // -------------------
        $collection->push(['STOCK IN', '', '']);
        $totalInQty = 0;
        $totalInCost = 0;

        foreach ($stockIn as $t) {
            $collection->push([
                'Date / Summary' => $t->created_at->format('d M Y'),
                'Quantity'       => $t->quantity,
                'Price/Cost'     => $t->unit_cost,
            ]);
            $totalInQty += $t->quantity;
            $totalInCost += $t->unit_cost; // sum column values
        }

        $collection->push([
            'Date / Summary' => 'Total Stock In',
            'Quantity'       => $totalInQty,
            'Price/Cost'     => $totalInCost,
        ]);

        $collection->push([]); // empty row

        // -------------------
        // Stock Out
        // -------------------
        $collection->push(['STOCK OUT', '', '']);
        $totalOutQty = 0;
        $totalOutPrice = 0;

        foreach ($stockOut as $t) {
            $collection->push([
                'Date / Summary' => $t->created_at->format('d M Y'),
                'Quantity'       => $t->quantity,
                'Price/Cost'     => $t->unit_price,
            ]);
            $totalOutQty += $t->quantity;
            $totalOutPrice += $t->unit_price; // sum column values
        }

        $collection->push([
            'Date / Summary' => 'Total Stock Out',
            'Quantity'       => $totalOutQty,
            'Price/Cost'     => $totalOutPrice,
        ]);

        return $collection;
    }

    public function headings(): array
    {
        return ['Date / Summary', 'Quantity', 'Price/Cost'];
    }

    public function registerEvents(): array
    {
        return [
            BeforeExport::class => function (BeforeExport $event) {
                $event->writer->getProperties()
                    ->setTitle("Stock Report: {$this->product->name} ({$this->startDate} to {$this->endDate})");
            },
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();

                // Iterate rows to color Stock In and Stock Out
                for ($row = 2; $row <= $highestRow; $row++) {
                    $cellValue = $sheet->getCell("A$row")->getValue();

                    if ($cellValue === 'STOCK IN') {
                        $sheet->getStyle("A$row:C$row")->getFill()
                            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setRGB('C6EFCE'); // light green
                    } elseif ($cellValue === 'STOCK OUT') {
                        $sheet->getStyle("A$row:C$row")->getFill()
                            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setRGB('FFC7CE'); // light red
                    } elseif (str_contains($cellValue, 'Total')) {
                        $sheet->getStyle("A$row:C$row")->getFill()
                            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setRGB('BDD7EE'); // light blue
                    }
                }
            },
        ];
    }
}
