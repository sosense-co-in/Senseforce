<?php

namespace App\Imports;

use App\NewCall;
use App\Contact;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class CallImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Find contact by name or create dummy if needed
        $contact = Contact::where('first_name', $row['contact_person_name'] ?? '')->first();

        return new NewCall([
            'subject'        => $row['subject'] ?? '',
            'status'         => $row['opportunities'] ?? '',
            'new_callable_id'=> $contact ? $contact->id : null,
            'new_callable_type' => $contact ? 'App\Contact' : null,
            'type'           => $row['call_type'] ?? '',
            'duration'       => $row['duration'] ?? '',
            'description'    => $row['call_description'] ?? '',
            'created_by'     => Auth::id(),
        ]);
    }
}
