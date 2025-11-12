<?php
namespace App\Exports;

use App\Call;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;
use Illuminate\Support\Facades\Auth;


class CallExports implements FromCollection, WithHeadings,WithMapping,WithEvents,ShouldAutoSize
{
    public $x;
    public $calls;

    public function __construct($x, $calls = null)
    {
        $this->x = $x;
        $this->calls = $calls;
    }

    public function collection()
    {
        if ($this->calls !== null) {
            return $this->calls;
        }
        $user = Auth::user();
        if ($user->hasAnyRole(['Admin'])) {
            $calls =  Call::with(['customer','callstatus:id,callStatus','relatedto:id,relatedTo','user:id,first_name'])->orderBy('created_at', 'desc')->get();
        } else {
            $calls =  Call::with(['customer','callstatus:id,callStatus','relatedto:id,relatedTo','user:id,first_name'])->where('created_by',$user->id)->orderBy('created_at', 'desc')->get();
        }

        return $calls;
    }
    public function map($calls): array
    {

        return [
            $this->x++,
            $calls->call_date,
            $calls->call_type,
            $calls->callstatus->callStatus,
            $calls->visit_type,

            $calls->subject,
            $calls->hours ?? '00'.':'.$calls->minute ?? '00',
            $calls->relatedto->relatedTo,
            $calls->pitched_product,

            $calls->discription,
            $calls->followup_date,
            $calls->customer->contact_PersonName,
            $calls->customer->type_of_customer,

            $calls->customer->mobile_no,
            $calls->customer->landline_no,

            $calls->customer->email_id,
            $calls->customer->company_name,
            $calls->customer->type_of_company,
            $calls->customer->department,
            $calls->customer->address_line1,
            $calls->created_at,
            $calls->user->first_name,
            $calls->updated_at,
            $calls->user->first_name,

            // $calls->test['no'],

        ];


    }
    public function headings(): array
    {
        return [
            '#',
            'Call Date',
            'Call Type',
            'Opportunities',
            'Visit Type',

            'Subject',
            'Duration',
            'Related to:',
            'Products to be Pitched',

            'Call description',
            'Follow Up date',
            'Contact person name',
            'Customer Type',

            'Contact No',
            'LandLine No',

            'Email',
            'Company Name',
            'Type of Company',
            'Department',
            'Company Address',
            'Created_at',
            'Created_by',
            'updated_at',
            'updated_by',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function(AfterSheet $event) {
                $cellRange = 'A1:W1'; // All headers
                // dd($cellRange);
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setSize(14);

            },
        ];
    }


}
