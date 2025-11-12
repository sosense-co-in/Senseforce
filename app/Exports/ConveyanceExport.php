<?php

namespace App\Exports;

use App\Conveyance;
use DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\User;
use Maatwebsite\Excel\Facades\Excel;

class ConveyanceExport implements FromCollection, WithHeadings,WithMapping,WithEvents,WithColumnFormatting
{
    protected $fromDate;
    protected $toDate;
    protected $filterByEmp;

    public function __construct($fromDate = null, $toDate = null, $filterByEmp = null)
    {
        $this->fromDate = $fromDate;
        $this->toDate = $toDate;
        $this->filterByEmp = $filterByEmp;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $user = Auth::user();
        $query = Conveyance::with('user', 'conveyance_locs')->orderBy('date', 'ASC');

        if ($this->fromDate && $this->toDate) {
            $query->whereBetween('date', [$this->fromDate, $this->toDate]);
        }

        if ($this->filterByEmp && $this->filterByEmp != 'all') {
            $query->where('created_by', $this->filterByEmp);
        }

        if (!$user->hasRole('Admin')) {
            $query->where('created_by', $user->id);
        }

        return $query->get();
    }

    public function map($conveyance): array
    {
        $st = date("H:i:s", strtotime($conveyance->approx_starting_time));
        $end = date("H:i:s", strtotime($conveyance->approx_ending_time));
        $startTime = \Carbon\Carbon::parse($st);
        $endTime = \Carbon\Carbon::parse($end);
        $totalDuration = $endTime->diffInHours($startTime);
        $total = ceil($conveyance->km * 3.60);
        $date = \Carbon\Carbon::parse($conveyance->date)->format('d-m-Y');

        $status = '';
        switch ($conveyance->status) {
            case 1:
                $status = 'Paid ✅';
                break;
            case 2:
                $status = 'On Hold ⏸️';
                break;
            case 3:
                $status = 'Pay Pending ⏳';
                break;
            case 4:
                $status = 'Rejected ❌';
                break;
            default:
                $status = 'Pending ⏺️';
                break;
        }

        return [
            $conveyance->id, // Sr. No.
            $conveyance->user->first_name . ' ' . $conveyance->user->last_name, // Created By
            $date, // Date
            $conveyance->from_locations, // From
            $conveyance->to_locations, // To
            $conveyance->company_name, // Company
            $conveyance->purpose, // Purpose
            ($conveyance->km ?: $conveyance->opt_km) . ' KM / ' . $totalDuration . ' HRS', // Dist./Time
            number_format($conveyance->total, 2), // Total
            $conveyance->remark, // Remarks
            $status, // Status
        ];
    }

    public function headings(): array
    {
        return [
            'Sr. No.',
            'Created By',
            'Date',
            'From',
            'To',
            'Company',
            'Purpose',
            'Dist./Time',
            'Total',
            'Remarks',
            'Status',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function(AfterSheet $event) {
                $event->sheet->getDelegate()->getStyle('A1:K1')
                        ->getFill()
                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()
                        ->setARGB('DD4B39');
            },
        ];
    }

    public function columnFormats(): array
    {
        return [
            // 'A' => NumberFormat::FORMAT_DATE_DDMMYYYY
        ];
    }

    public function exportFiltered(Request $request)
    {
        $fromDate = $request->input('from_date') ? Carbon::parse($request->input('from_date'))->format('Y-m-d') : null;
        $toDate = $request->input('to_date') ? Carbon::parse($request->input('to_date'))->format('Y-m-d') : null;
        $filterByEmp = $request->input('filter_by_emp');

        $query = Conveyance::query();

        if ($filterByEmp && $filterByEmp != 'all') {
            $query->where('created_by', $filterByEmp);
        }

        if ($fromDate && $toDate) {
            $query->whereBetween('date', [$fromDate, $toDate]);
        }

        $filteredData = $query->orderBy('date', 'DESC')->get();

        $createdBy = $filterByEmp ? User::find($filterByEmp)->first_name : 'Filtered';

        return Excel::download(new ConveyanceExport($fromDate, $toDate, $filterByEmp), "{$createdBy}_Conveyance.xlsx");
    }
}
