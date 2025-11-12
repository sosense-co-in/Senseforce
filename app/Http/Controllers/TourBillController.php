<?php

namespace App\Http\Controllers;

use App\TourBill;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PDF;
use App\Exports\TourBillExport;
use App\Exports\TourBillsExport;
use Maatwebsite\Excel\Facades\Excel;

class TourBillController extends Controller
{
    public function index(Request $request)
    {
        $query = TourBill::query()->orderBy('created_at', 'desc');

        // Apply role-based access control
        if (!auth()->user()->hasRole('Admin|HR')) {
            $query->where('created_by', auth()->id());
        }

        // Search functionality
        $userBills = TourBill::createdBy(auth()->id())->get();
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('tour_location', 'like', "%$search%")
                    ->orWhere('tour_city', 'like', "%$search%")
                    ->orWhere('tour_state', 'like', "%$search%")
                    ->orWhere('purpose', 'like', "%$search%");
            });
        }

        // Employee filter
        if ($request->filled('employee_id')) {
            $query->where('created_by', $request->employee_id);
        }

        // Date range filter
        if ($request->filled('date_from') && $request->filled('date_to')) {
            $query->whereBetween('date', [
                $request->date_from,
                $request->date_to
            ]);
        }



        $tourBills = $query->paginate(10);

        return view('tour-bill.index', compact('tourBills'));
    }
    public function create()
    {


        return view('tour-bill.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'include_people' => 'nullable|boolean',
            'people_names' => 'nullable|array',
            'people_names.*' => 'nullable|string',
            'tour_state' => 'required|string',
            'tour_city' => 'required|string',
            'tour_location' => 'required|string',
            'company' => 'required|string',
            'tour_from_date' => 'required|date',
            'tour_to_date' => 'required|date|after_or_equal:tour_from_date',
            'purpose' => 'required|string',
            'rows' => 'required|array',
            'rows.*.date' => 'required|date',
            'rows.*.description' => 'required|string',
            'rows.*.ticket' => 'nullable|numeric|min:0',
            'rows.*.conveyance' => 'nullable|numeric|min:0',
            'rows.*.food' => 'nullable|numeric|min:0',
            'rows.*.misc' => 'nullable|numeric|min:0',
            'advance' => 'nullable|numeric|min:0',
            'advance_date' => 'nullable|date',
            // 'signature' => 'nullable|string',
            // 'approved_by' => 'nullable|string',
        ]);

        // Process expense rows and calculate totals
        $expenseDetails = [];
        $subtotals = [
            'ticket' => 0,
            'conveyance' => 0,
            'food' => 0,
            'misc' => 0,
            'total' => 0,
        ];

        foreach ($validated['rows'] as $row) {
            // Calculate row total
            $rowTotal = ($row['ticket'] ?? 0) + ($row['conveyance'] ?? 0) +
                ($row['food'] ?? 0) + ($row['misc'] ?? 0);

            // Add to expense details with calculated total
            $expenseDetails[] = [
                'date' => $row['date'],
                'description' => $row['description'],
                'ticket' => $row['ticket'] ?? 0,
                'conveyance' => $row['conveyance'] ?? 0,
                'food' => $row['food'] ?? 0,
                'misc' => $row['misc'] ?? 0,
                'total' => $rowTotal
            ];

            // Update subtotals
            $subtotals['ticket'] += $row['ticket'] ?? 0;
            $subtotals['conveyance'] += $row['conveyance'] ?? 0;
            $subtotals['food'] += $row['food'] ?? 0;
            $subtotals['misc'] += $row['misc'] ?? 0;
            $subtotals['total'] += $rowTotal;
        }

        // Calculate balance
        $advance = $validated['advance'] ?? 0;
        $balance = $advance - $subtotals['total'];

        // Handle signature based on approver
        // $signature = $validated['signature'] ?? null;
        // if ($validated['approved_by'] === 'HR') {
        //     // $hrUser = User::whereHas('roles', fn($q) -> $q->where('name', 'HR'))->first();
        //     $signature = $hrUser->name ?? 'HR Department';
        // } elseif ($validated['approved_by'] === 'CEO') {
        //     // $adminUser = User::whereHas('roles', fn($q) => $q->where('name', 'Admin'))->first();
        //     $signature = $adminUser->name ?? 'CEO Office';
        // }

        // Create the tour bill
        $tourBill = TourBill::create([
            'created_by' => auth()->id(),
            'date' => $validated['date'],
            'include_people' => $validated['include_people'] ?? false,
            // 'people_names' => $validated['include_people'] ? $validated['people_names'] : null,
            'tour_state' => $validated['tour_state'],
            'tour_city' => $validated['tour_city'],
            'tour_location' => $validated['tour_location'],
            'company' => $validated['company'],
            'tour_from_date' => $validated['tour_from_date'],
            'tour_to_date' => $validated['tour_to_date'],
            'purpose' => $validated['purpose'],
            'expense_details' => $expenseDetails,
            'subtotal_ticket' => $subtotals['ticket'],
            'subtotal_conveyance' => $subtotals['conveyance'],
            'subtotal_food' => $subtotals['food'],
            'subtotal_misc' => $subtotals['misc'],
            'subtotal_total' => $subtotals['total'],
            'advance' => $advance,
            'advance_date' => $validated['advance_date'] ?? null,
            'balance' => $balance,
            // 'signature' => $signature,
            // 'approved_by' => $validated['approved_by'] ?? null,
            'status' => 'pending'
        ]);

        // Verify data was stored correctly
        if (!$tourBill) {
            return back()->with('error', 'Failed to create tour bill');
        }

        return redirect()->route('tour-bill.index')->with('msg', 'Tour bill created successfully');
    }
    public function show(TourBill $tourBill)
{
    // Load the user who created the tour bill
    $tourBill->load('user', 'verifier');

    // Ensure we're using the correct field name (rows or expense_details)
    if ($tourBill->rows) {
        if (is_array($tourBill->rows)) {
            $tourBill->expense_details = $tourBill->rows;
        } else {
            $tourBill->expense_details = json_decode($tourBill->rows, true);
        }
    }

    // Calculate total days
    $tourBill->total_days = $tourBill->tour_from_date->diffInDays($tourBill->tour_to_date) + 1;

    // Prepare verification information
    $tourBill->verification_info = [
        'status' => $tourBill->verification_status ?? 'pending',
        'is_verified' => $tourBill->verification_status === 'settled',
        'verified_by' => $tourBill->verifier ?
            $tourBill->verifier->first_name . ' ' . $tourBill->verifier->last_name :
            'N/A',
        'verified_at' => $tourBill->verified_at ?
            $tourBill->verified_at->format('d-M-Y H:i') :
            'N/A',
        'remarks' => $tourBill->remarks ?? 'N/A'
    ];

    return view('tour-bill.show', compact('tourBill'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TourBill $tourBill)
    {
        $hrUser = User::whereHas('roles', function ($q) {
            $q->where('name', 'HR');
        })->first();

        $adminUser = User::whereHas('roles', function ($q) {
            $q->where('name', 'Admin');
        })->first();

        return view('tour-bill.edit', [
            'tourBill' => $tourBill,
            'hrUser' => $hrUser,
            'adminUser' => $adminUser
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TourBill $tourBill)
    {
        // Check authorization
        // $this->authorize('update', $tourBill);

        $validated = $request->validate([
            'date' => 'required|date',
            'include_people' => 'nullable|boolean',
            'people_names' => 'nullable|array',
            'people_names.*' => 'nullable|string',
            'tour_state' => 'required|string',
            'tour_city' => 'required|string',
            'tour_location' => 'required|string',
            'company' => 'required|string',
            'tour_from_date' => 'required|date',
            'tour_to_date' => 'required|date|after_or_equal:tour_from_date',
            'purpose' => 'required|string',
            'other_purpose' => 'nullable|string',
            'expense_details' => 'required|array',
            'expense_details.*.date' => 'required|date',
            'expense_details.*.description' => 'required|string',
            'expense_details.*.ticket' => 'nullable|numeric|min:0',
            'expense_details.*.conveyance' => 'nullable|numeric|min:0',
            'expense_details.*.food' => 'nullable|numeric|min:0',
            'expense_details.*.misc' => 'nullable|numeric|min:0',
            'advance' => 'nullable|numeric|min:0',
            'advance_date' => 'nullable|date',
            // 'approved_by' => 'nullable|string',
            // 'signature' => 'nullable|string',
            // 'status' => 'sometimes|in:pending,approved,rejected',
            // 'remarks' => 'nullable|string',
        ]);

        // Process expense details and calculate totals
        $subtotals = [
            'ticket' => 0,
            'conveyance' => 0,
            'food' => 0,
            'misc' => 0,
            'total' => 0,
        ];

        // Calculate totals for each expense row
        foreach ($validated['expense_details'] as &$expense) {
            $expense['total'] = ($expense['ticket'] ?? 0) +
                ($expense['conveyance'] ?? 0) +
                ($expense['food'] ?? 0) +
                ($expense['misc'] ?? 0);

            $subtotals['ticket'] += $expense['ticket'] ?? 0;
            $subtotals['conveyance'] += $expense['conveyance'] ?? 0;
            $subtotals['food'] += $expense['food'] ?? 0;
            $subtotals['misc'] += $expense['misc'] ?? 0;
            $subtotals['total'] += $expense['total'];
        }

        // Handle purpose field
        if ($validated['purpose'] === 'Other Services' && isset($validated['other_purpose'])) {
            $validated['purpose'] = $validated['other_purpose'];
        }

        // // Handle signature based on approver
        // $signature = $validated['signature'] ?? null;
        // if ($validated['approved_by'] === 'HR') {
        //     // $hrUser = User::whereHas('roles', fn($q) => $q->where('name', 'HR'))->first();
        //     $signature = $hrUser->name ?? 'HR Department';
        // } elseif ($validated['approved_by'] === 'CEO') {
        //     // $adminUser = User::whereHas('roles', fn($q) => $q->where('name', 'Admin'))->first();
        //     $signature = $adminUser->name ?? 'CEO Office';
        // }

        // Prepare data for update
        $updateData = [
            'date' => $validated['date'],
            'include_people' => $validated['include_people'] ?? false,
            'people_names' => 'nullable|array',
            'tour_state' => $validated['tour_state'],
            'tour_city' => $validated['tour_city'],
            'tour_location' => $validated['tour_location'],
            'company' => $validated['company'],
            'tour_from_date' => $validated['tour_from_date'],
            'tour_to_date' => $validated['tour_to_date'],
            'purpose' => $validated['purpose'],
            'expense_details' => $validated['expense_details'],
            'subtotal_ticket' => $subtotals['ticket'],
            'subtotal_conveyance' => $subtotals['conveyance'],
            'subtotal_food' => $subtotals['food'],
            'subtotal_misc' => $subtotals['misc'],
            'subtotal_total' => $subtotals['total'],
            'advance' => $validated['advance'] ?? 0,
            'advance_date' => $validated['advance_date'] ?? null,
            'balance' => ($validated['advance'] ?? 0) - $subtotals['total'],
            // 'approved_by' => $validated['approved_by'] ?? null,
            // 'signature' => $signature,
        ];

        // Update status if provided
        if (isset($validated['status'])) {
            $updateData['status'] = $validated['status'];
        }

        // Update remarks if provided
        if (isset($validated['remarks'])) {
            $updateData['remarks'] = $validated['remarks'];
        }

        // Update the tour bill
        $tourBill->update($updateData);

        return redirect()->route('tour-bill.show', $tourBill->id)
            ->with('msg', 'Tour bill updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TourBill $tourBill)
    {
        $tourBill->delete();
        return redirect()->route('tour-bill.index')->with('msg', 'Tour bill deleted successfully');
    }

    /**
     * Export tour bills to Excel
     */
    public function export(Request $request)
    {
        $request->validate([
            'export_type' => 'required|in:all,date_range',
            'start_date' => 'required_if:export_type,date_range|date|nullable',
            'end_date' => 'required_if:export_type,date_range|date|nullable|after_or_equal:start_date',
            'file_type' => 'required|in:xlsx,csv',
        ]);

        $exportType = $request->input('export_type');
        $fileType = $request->input('file_type');
        $fileName = 'tour_bills_' . date('Ymd_His') . '.' . $fileType;

        if ($exportType === 'date_range') {
            return Excel::download(new TourBillsExport(
                $request->input('start_date'),
                $request->input('end_date')
            ), $fileName, \Maatwebsite\Excel\Excel::XLSX, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]);
        }

        return Excel::download(new TourBillsExport(), $fileName, \Maatwebsite\Excel\Excel::XLSX, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * Download the tour bill as PDF
     */
    public function download($id)
{
    $tourBill = TourBill::findOrFail($id);
    $user = $tourBill->user ?? auth()->user();

    // Get verifier information
    $verifierName = 'HR Department';
    $verifier = null;
    if ($tourBill->verification_status && $tourBill->verified_by) {
        $verifier = User::find($tourBill->verified_by);
        if ($verifier) {
            $verifierName = $verifier->first_name . ' ' . $verifier->last_name;
        }
    }

    // Prepare the data for PDF
    $data = [
        'employee' => (object)[
            'first_name' => $user->first_name,
            'last_name' => $user->last_name,
            'designation' => $user->designation ?? 'Employee',
            'department' => $user->department ?? 'N/A',
            'code' => $user->employee_code ?? 'N/A',
            'mobile' => $user->mobile ?? 'N/A'
        ],
        'tour' => (object)[
            'id' => $tourBill->id,
            'date' => $tourBill->date,
            'company' => $tourBill->company,
            'location' => $tourBill->tour_location . ', ' . $tourBill->tour_city . ', ' . $tourBill->tour_state,
            'from_date' => $tourBill->tour_from_date,
            'to_date' => $tourBill->tour_to_date,
            'purpose' => $tourBill->purpose,
            'other_purpose' => $tourBill->other_purpose ?? null,
            'entries' => $tourBill->rows ?? $tourBill->expense_details ?? [],
            'total_amount' => $tourBill->subtotal_total,
            'advance' => $tourBill->advance,
            'advance_date' => $tourBill->advance_date,
            'balance' => $tourBill->balance,
            'verification_status' => $tourBill->verification_status,
            'verifier_name' => $verifierName,
            'verified_at' => $tourBill->verified_at,
            'signature' => $tourBill->signature ?? null,
            'status' => $tourBill->status,
            'people_names' => $tourBill->people_names ?? []
        ]
    ];

    // Generate PDF with options
    $pdf = PDF::loadView('tour-bill.pdf', $data, [
        'paper' => 'A4',
        'orientation' => 'portrait',
        'dpi' => 150,
        'defaultFont' => 'DejaVu Sans',
        'isHtml5ParserEnabled' => true,
        'isRemoteEnabled' => true
    ]);

    // Set filename with timestamp
    $filename = 'tour-bill-' . $tourBill->id . '-' . now()->format('YmdHis') . '.pdf';

    return $pdf->stream($filename, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="' . $filename . '"'
    ]);
}

    /**
     * Verify a tour bill
     */
    public function verify(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:settled,in_process,not_valid',
        ]);

        $tourBill = TourBill::findOrFail($id);

        $tourBill->update([
            'verification_status' => $request->input('status'),
            'verified_at' => now(),
            'verified_by' => auth()->id()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tour bill verification status updated successfully'
        ]);
    }
}
