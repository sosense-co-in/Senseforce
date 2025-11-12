<?php

namespace App\Http\Controllers;
use App\User;
use App\Conveyance;
use App\ConveyanceLocation;

use App\Employee;
use App\Exports\ConveyanceExport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Maatwebsite\Excel\Facades\Excel;

class ConveyanceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $users = Cache::remember('conveyance_users', now()->addHours(12), function () {
            return User::all();
        });

        $quotations = Conveyance::with(['user', 'conveyance_locs'])
            ->select('id', 'date', 'from_locations', 'to_locations', 'company_name', 'km', 'opt_km', 'approx_starting_time', 'approx_ending_time', 'duration', 'total', 'verification_remarks', 'status', 'created_by')
            ->when(Auth::user()->hasAnyRole(['Admin', 'Manager']), function ($query) {
                return $query->orderBy('date', 'DESC');
            }, function ($query) {
                return $query->where('created_by', Auth::user()->id)->orderBy('date', 'DESC');
            })
            ->paginate(25);

        return view('convyance.index', compact('quotations', 'users'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function create()
    {
        return view('convyance.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'from_location' => 'required|array',
            'to_location' => 'required|array',
            'company_name' => 'required|array',
            'opening_reading' => 'nullable|numeric',
            'closing_reading' => 'nullable|numeric',
            'opt_km' => 'nullable|numeric',
        ]);

        // dd($request->all());

        if ($request->opening_reading && $request->opt_km) {
            return response()->json(['message' => 'You can not select Both Distance'], 400);
        } else {
            $conveyance = new Conveyance();
            $conveyance->date = $request->date;
            $conveyance->company_name = implode(', ', $request->company_name); // Convert array to string
            $conveyance->opening_reading = $request->opening_reading;
            $conveyance->closing_reading = $request->closing_reading;
            $conveyance->approx_starting_time = $request->approx_starting_time;
            $conveyance->approx_ending_time = $request->approx_ending_time;
            $conveyance->duration = $request->duration;
            $conveyance->remark = $request->remark;
            if ($request->opt_km == null) {
                $conveyance->opt_km = 0;
                $conveyance->save();
            } else {
                $conveyance->opt_km = $request->opt_km;
                $conveyance->save();
            }

            $conveyance->km = $request->closing_reading - $request->opening_reading;
            if ($conveyance->km != 0) {
                $conveyance->total = $conveyance->km * 3.6;
                $conveyance->save();
            } else {
                $conveyance->total = $conveyance->opt_km * 3.6;
                $conveyance->save();
            }
            $conveyance->created_by = Auth::user()->id;

            $conveyance->save();

            if ($request->has('from_location')) {
                for ($i = 0; $i < count($request->from_location); $i++) {
                    $multiple_loc = new ConveyanceLocation();
                    $multiple_loc->from_location = $request->from_location[$i];
                    $multiple_loc->to_location = $request->to_location[$i];
                    $multiple_loc->company_name = $request->company_name[$i];
                    $multiple_loc->purpose = $request->purpose[$i];
                    $multiple_loc->route = $request->route[$i];
                    $multiple_loc->conveyance_id = $conveyance->id;
                    $multiple_loc->created_by = Auth::user()->id;
                    $multiple_loc->save();
                }
            }
            return redirect()->route('conveyance.index')->with('msg', 'New Conveyance has been Created...!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Conveyance  $conveyance
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function show(Conveyance $conveyance, $id)
    {
        $conveyance = Conveyance::with('employee', 'conveyance_locs')->find($id);
        $conBike = $conveyance->convyence_price_bike;
        $ammount = $conveyance->km * $conveyance->convyence_price_bike;
        $manual_ammount = $conveyance->opt_km * $conveyance->convyence_price_bike;
        return view('convyance.show', compact('conveyance', 'ammount', 'manual_ammount'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Conveyance  $conveyance
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */

    public function filter(Request $request)
    {
        $fromDate = $request->filter_from_date ? Carbon::parse($request->filter_from_date)->format('Y-m-d') : null;
        $toDate = $request->to_date ? Carbon::parse($request->to_date)->format('Y-m-d') : null;

        $query = Conveyance::query();

        if ($request->filter_by_emp && $request->filter_by_emp != 'all') {
            $query->where('created_by', $request->filter_by_emp);
        }

        if ($fromDate && $toDate) {
            $query->whereBetween('date', [$fromDate, $toDate]);
        }

        $quotations = $query->orderBy('date', 'DESC')->get();

        return response()->view('convyance.partials.filter_results', compact('quotations'));
    }

    public function filterByEmp(Request $request)
    {
        // dd($request->all());
        if ($request->filter_by == 'all') {
            $quotations = Conveyance::orderBy('date', 'ASC')->get();
            $meter_km = Conveyance::orderBy('date', 'ASC')->sum('km');
            $manual_km = Conveyance::orderBy('date', 'ASC')->sum('opt_km');
        }

        if ($request->filter_by != 'all') {
            $quotations = Conveyance::where('created_by', $request->filter_by)->orderBy('date', 'ASC')->get();
            $meter_km = Conveyance::where('created_by', $request->filter_by)->sum('km');
            $manual_km = Conveyance::where('created_by', $request->filter_by)->sum('opt_km');
        }

        return view('convyance.filter', compact('quotations', 'meter_km', 'manual_km'));
    }

    public function status($id)
    {
        $con_status = Conveyance::find($id);
        if ($con_status->status == 0) {
            $con_status->status = 1;
            $con_status->save();
        } else {
            $con_status->status = 0;
            $con_status->save();
        }

        return back()->with('msg', 'Status Change Succesfully');
    }

    public function edit($id)
    {
        $conveyance = Conveyance::with('conveyance_locs')->findOrFail($id);

        // If locations exist in the related table, use those
        if ($conveyance->conveyance_locs->isNotEmpty()) {
            $conveyance->from_locations = $conveyance->conveyance_locs->first()->from_location;
            $conveyance->to_locations = $conveyance->conveyance_locs->first()->to_location;
        }

        return view('convyance.edit', compact('conveyance'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Conveyance  $conveyance
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'date' => 'required',
            'from_location' => 'required',
            'to_location' => 'required',
            'company_name' => 'required',
        ]);

        $conveyance = Conveyance::findOrFail($id);

        // Update main conveyance fields
        $conveyance->update([
            'date' => $request->date,
            'from_locations' => $request->from_location,
            'to_locations' => $request->to_location,
            'second_from_location' => $request->second_from_location,
            'second_to_location' => $request->second_to_location,
            'company_name' => $request->company_name,
            'opening_reading' => $request->opening_reading,
            'closing_reading' => $request->closing_reading,
            'approx_starting_time' => $request->approx_starting_time,
            'approx_ending_time' => $request->approx_ending_time,
            'duration' => $request->duration,
            'remark' => $request->remark,
            'opt_km' => $request->opt_km ?? 0,
            'route' => $request->route,
            'purpose' => $request->purpose,
            'km' => $request->closing_reading - $request->opening_reading,
            'total' => ($request->closing_reading - $request->opening_reading) * 3.6
        ]);

        return redirect()->route('conveyance.index')->with('msg', 'Conveyance has been Updated!');
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Conveyance  $conveyance
     * @return \Illuminate\Http\Response
     */
    public function destroy($id): \Illuminate\Http\RedirectResponse
    {
        $conveyance = Conveyance::find($id);
        $conveyance->delete();
        return back()->with('msg', 'Conveyance Deleted Succesfully');
    }
    public function export(Request $request)
    {
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        $monthYear = Carbon::parse($fromDate)->format('F_Y'); // Format as "Month_Year" (e.g., January_2025)

        return Excel::download(new ConveyanceExport($fromDate, $toDate), "{$monthYear}_Conveyance.xlsx");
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

        $createdBy = $filterByEmp ? optional(User::find($filterByEmp))->first_name . '_' . optional(User::find($filterByEmp))->last_name : 'Filtered';

        $monthYear = $fromDate ? Carbon::parse($fromDate)->format('F_Y') : 'All_Time';

        return Excel::download(new ConveyanceExport($fromDate, $toDate, $filterByEmp), "{$createdBy}_{$monthYear}Conveyance.xlsx");
    }

    public function editkm($id)
    {
        $conveyance = Conveyance::find($id);
        return view('convyance.updated_km', compact('conveyance'));
    }

    public function updatekm(Request $request, $id)
    {
        $request->validate([
            'verification_action' => 'required|string',
            'remarks' => 'required|string',
        ]);

        $conveyance = Conveyance::findOrFail($id);

        if ($request->verification_action === 'Verified') {
            $conveyance->verification_remarks = 'Verified';
            $conveyance->status = 1; // Paid
        } elseif ($request->verification_action === 'KM Not Verified') {
            $conveyance->verification_remarks = 'KM Not Verified';
            $conveyance->status = 2; // On Hold
        } elseif ($request->verification_action === 'Checked') {
            $conveyance->verification_remarks = 'Checked';
            $conveyance->status = 3; // Pay Pending
        } else {
            $conveyance->verification_remarks = $request->remarks;
            $conveyance->status = 4; // Rejected
        }

        $conveyance->verified_by = Auth::id();
        $conveyance->verified_at = now();
        $conveyance->save();

        return response()->json([
            'success' => true,
            'status' => $conveyance->status,
            'remarks' => $conveyance->verification_remarks,
        ]);
    }

    public function verifyKmMultiple(Request $request)
    {
        $ids = $request->input('ids');
        $verificationAction = $request->input('verification_action');
        $remarks = $request->input('remarks');

        if (!$ids || !is_array($ids)) {
            return response()->json(['success' => false, 'message' => 'No IDs provided.'], 400);
        }

        if (!$verificationAction || !$remarks) {
            return response()->json(['success' => false, 'message' => 'Verification action and remarks are required.'], 400);
        }

        foreach ($ids as $id) {
            $conveyance = Conveyance::find($id);
            if ($conveyance) {
                if ($verificationAction === 'Verified') {
                    $conveyance->verification_remarks = 'Verified';
                    $conveyance->status = 1; // Paid
                } elseif ($verificationAction === 'KM Not Verified') {
                    $conveyance->verification_remarks = 'KM Not Verified';
                    $conveyance->status = 2; // On Hold
                } elseif ($verificationAction === 'Checked') {
                    $conveyance->verification_remarks = 'Checked';
                    $conveyance->status = 3; // Pay Pending
                } else {
                    $conveyance->verification_remarks = $remarks;
                    $conveyance->status = 4; // Rejected
                }

                $conveyance->verified_by = Auth::id();
                $conveyance->verified_at = now();
                $conveyance->save();
            }
        }

        return response()->json(['success' => true, 'message' => 'Verification updated successfully.']);
    }

    public function deleteMultiple(Request $request)
    {
        $ids = $request->input('ids');
        if (!$ids || !is_array($ids)) {
            return response()->json(['success' => false, 'message' => 'No IDs provided.'], 400);
        }

        Conveyance::whereIn('id', $ids)->delete();

        return response()->json(['success' => true, 'message' => 'Selected records deleted successfully.']);
    }

    public function checkAttempts(Request $request)
    {
        try {
            $id = $request->input('id');
            $maxAttempts = 3;

            if (!$id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid request. No ID provided.'
                ], 400);
            }

            // Retrieve attempts from session or initialize
            $attempts = session()->get("conveyance_attempts.$id", 0);

            if ($attempts >= $maxAttempts) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please contact Suchi Mam to edit your Conveyance. You can not edit this row again!'
                ]);
            }

            // Increment attempts and save to session
            session()->put("conveyance_attempts.$id", $attempts + 1);

            return response()->json([
                'success' => true,
                'redirect_url' => route('conveyance.edit', $id)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred. Please try again later.'
            ], 500);
        }
    }
}
