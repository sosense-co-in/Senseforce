<?php

namespace App\Exports;

use App\TourBill;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TourBillsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $startDate;
    protected $endDate;
    private $rowNumber = 1;

    public function __construct($startDate = null, $endDate = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        $query = TourBill::query()->with('user')->orderBy('created_at', 'desc');

        if ($this->startDate && $this->endDate) {
            $query->whereBetween('date', [$this->startDate, $this->endDate]);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Sr.No',
            'Submission Date',
            "Engineer's Name",
            'Tour From Date',
            'Tour To Date',
            'Locations',
            'Company',
            'Purpose',
            'Total Amount (₹)',
            'Advance (₹)',
            'Balance (₹)',
            'Status'
        ];
    }

    public function map($bill): array
    {
        $status = '';
        if ($bill->balance > 0) {
            $status = 'To Return';
        } elseif ($bill->balance < 0) {
            $status = 'To Receive';
        } else {
            if ($bill->status === 'Paid') {
                $status = 'Paid';
            } elseif ($bill->status === 'Recheck') {
                $status = 'Recheck';
            } elseif ($bill->status === 'Pay-Pending') {
                $status = 'Pay-Pending';
            } else {
                $status = 'Settled';
            }
        }

        return [
            $this->rowNumber++,
            date('d-m-Y', strtotime($bill->date)),
            $bill->user ? $bill->user->first_name . ' ' . $bill->user->last_name : 'N/A',
            date('d-m-Y', strtotime($bill->tour_from_date)),
            date('d-m-Y', strtotime($bill->tour_to_date)),
            $bill->tour_location . ', ' . $bill->tour_city,
            $bill->company,
            $bill->purpose,
            number_format($bill->subtotal_total, 2),
            number_format($bill->advance, 2),
            number_format(abs($bill->balance), 2),
            $status
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'color' => ['argb' => 'FFD9D9D9']
                ]
            ],
            'I' => ['numberFormat' => ['formatCode' => '₹#,##0.00']],
            'J' => ['numberFormat' => ['formatCode' => '₹#,##0.00']],
            'K' => ['numberFormat' => ['formatCode' => '₹#,##0.00']],
        ];
    }
}
