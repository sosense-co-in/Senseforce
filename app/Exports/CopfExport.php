<?php

namespace App\Exports;

use App\COPF;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;
use Illuminate\Support\Facades\Auth;

class CopfExport implements FromCollection, WithHeadings,WithMapping,WithEvents,ShouldAutoSize
{
    public $x;
    public function __construct($x)
    {
        $this->x = $x;
    }
    public function collection()
    {
        $user = Auth::user();
        if($user->hasAnyRole(['Admin'])){
            $copfs = COPF::with(['account','opportunity','owner'])->orderBy('created_at', 'desc')->get();
        }else{
            $copfs = COPF::where('created_by',$user->id)->with(['account','opportunity','owner'])->orderBy('created_at', 'desc')->get();
        }

        return $copfs;
    }
    public function map($copfs): array
    {

        return [
            $this->x++,
            $copfs->copf_no,
            $copfs->date,
            $copfs->po_no,
            $copfs->po_date,
            $copfs->po_file,
            $copfs->account->name,
            $copfs->account->ship_addr.', '.$copfs->account->ship_city.', '.$copfs->account->ship_state.', '.$copfs->account->ship_zip,
            $copfs->account->bill_addr.', '.$copfs->account->bill_city.', '.$copfs->account->bill_state.', '.$copfs->account->bill_zip,
            $copfs->opportunity->name,
            $copfs->contact_name,
            $copfs->telephone,
            $copfs->fax_no,
            $copfs->email,
            $copfs->gst_no,
            $copfs->vat_no,
            $copfs->items->sum('qty'),
            $copfs->items->sum('amount'),
            $copfs->delivery_date,
            $copfs->taxes_gst,
            $copfs->applicable_gst,
            $copfs->freight,
            $copfs->other,
            $copfs->payment_terms,
            $copfs->copf_type,
            $copfs->period,
            $copfs->start_date,
            $copfs->end_date,
            $copfs->remarks,
            $copfs->status,
            $copfs->acc_nett_proc_cost,
            $copfs->acc_applicable_tax,
            $copfs->acc_freight,
            $copfs->acc_install_charge,
            $copfs->acc_credit_share,
            $copfs->acc_order_value,
            $copfs->acc_cont_value,
            'Mr. Ravi',
            'Mr. Priyaranjan Mohapatra',
            $copfs->owner['first_name'],
            $copfs->created_at


        ];


    }
    public function headings(): array
    {
        return [
            '#',
            'Copf No',
            'Copf Date',
            'PO No',
            'PO Date',
            'PO File',
            'Account',
            'Shipping Address',
            'Billing Address',
            'Opportunity',
            'Contact Person Name',
            'Telephone/Mobile',
            'Fax No',
            'Email',
            'GST No',
            'VAT No',
            'Total Items',
            'Total Price',
            'Delivery Date',
            'Applicable GST',
            'Taxable GST',
            'Frieght',
            'Other',
            'Payment Terms',
            'COPF Type',
            'Period',
            'Start Date',
            'End Date',
            'Remarks',
            'Status',
            'Nett Procurement Cost',
            'Applicable Tax',
            'Accountant Freight',
            'Installation Charges',
            'Credit Share',
            'Order Value',
            'Contribution Value',
            'Accountant Name',
            'Approved By',
            'Created By',
            'Created On',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function(AfterSheet $event) {
                $cellRange = 'A1:AO1'; // All headers
                // dd($cellRange);
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setSize(14);

            },
        ];
    }


}
