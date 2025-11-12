<!-- resources/views/tour-bill/filter.blade.php -->

<form action="{{ route('tour-bill.filter') }}" method="GET" class="mb-6 bg-white p-6 rounded shadow">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <!-- Employee Filter -->
        <div>
            <label for="employee_id" class="block text-sm font-medium text-gray-700">Employee</label>
            <select name="employee_id" id="employee_id" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                <option value="">All</option>
                @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                        {{ $employee->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Tour Type -->
        <div>
            <label for="tour_type" class="block text-sm font-medium text-gray-700">Tour Type</label>
            <select name="tour_type" id="tour_type" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                <option value="">All</option>
                <option value="Local" {{ request('tour_type') == 'Local' ? 'selected' : '' }}>Local</option>
                <option value="Outstation" {{ request('tour_type') == 'Outstation' ? 'selected' : '' }}>Outstation</option>
            </select>
        </div>

        <!-- Status -->
        <div>
            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
            <select name="status" id="status" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                <option value="">All</option>
                <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Checked" {{ request('status') == 'Checked' ? 'selected' : '' }}>Checked</option>
                <option value="Verified" {{ request('status') == 'Verified' ? 'selected' : '' }}>Verified</option>
                <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
        </div>

        <!-- Date From -->
        <div>
            <label for="from_date" class="block text-sm font-medium text-gray-700">From Date</label>
            <input type="date" name="from_date" id="from_date" value="{{ request('from_date') }}"
                   class="mt-1 block w-full rounded border-gray-300 shadow-sm">
        </div>

        <!-- Date To -->
        <div>
            <label for="to_date" class="block text-sm font-medium text-gray-700">To Date</label>
            <input type="date" name="to_date" id="to_date" value="{{ request('to_date') }}"
                   class="mt-1 block w-full rounded border-gray-300 shadow-sm">
        </div>

        <!-- Submit -->
        <div class="flex items-end">
            <button type="submit" class="w-full inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded text-white bg-blue-600 hover:bg-blue-700">
                Filter
            </button>
        </div>
    </div>
</form>
