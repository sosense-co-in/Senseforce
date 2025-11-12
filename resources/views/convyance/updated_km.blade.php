<div class="modal-content">
    <div class="modal-header bg-primary">
        <h5 class="modal-title text-white">Verify Conveyance - {{ $conveyance->user->first_name }} {{ $conveyance->user->last_name }}</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <form id="updateKmForm" action="{{ route('conveyance.update.km', $conveyance->id) }}" method="POST">
        @csrf
        <div class="modal-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label>Date</label>
                        <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($conveyance->date)->format('d-m-Y') }}" readonly>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>From Location</label>
                        <input type="text" class="form-control" value="{{ $conveyance->from_locations }}" readonly>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>To Location</label>
                        <input type="text" class="form-control" value="{{ $conveyance->to_locations }}" readonly>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Distance (KM)</label>
                        <input type="text" class="form-control" value="{{ $conveyance->km != 0 ? $conveyance->km : $conveyance->opt_km }}" readonly>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Current Status</label>
                        <input type="text" class="form-control" value="{{ $conveyance->updated_km ? 'Verified' : 'Pending Verification' }}" readonly>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="form-group">
                        <label for="verification_action">Verification Action</label>
                        <select class="form-control" id="verification_action" name="verification_action" required>
                            <option value="">Select Verification Action</option>
                            <option value="Verified">Verified</option>
                            <option value="KM Not Verified">KM Not Verified</option>
                            <option value="Other">Other</option>
                            <option value="Checked">Checked</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="form-group">
                        <label for="remarks">Remarks</label>
                        <textarea class="form-control" id="remarks" name="remarks" rows="2" placeholder="Enter remarks" required></textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Verify & Save</button>
        </div>
    </form>
</div>

<script>
$(document).ready(function() {
    // Set remarks and status based on verification action
    $('#verification_action').change(function() {
        const action = $(this).val();
        const remarksField = $('#remarks');

        if (action === 'Verified') {
            remarksField.val('Verified').prop('readonly', true);
        } else if (action === 'KM Not Verified') {
            remarksField.val('KM Not Verified').prop('readonly', true);
        } else if (action === 'Checked') {
            remarksField.val('Checked').prop('readonly', true);
        } else {
            remarksField.val('').prop('readonly', false);
        }
    });

    // Initialize remarks field based on current selection
    $('#verification_action').trigger('change');

    // Form submission handling
    $('#updateKmForm').submit(function(e) {
        e.preventDefault();

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    $('#verifyKmModal').modal('hide');
                    location.reload();
                }
            },
            error: function(xhr) {
                alert('Error: ' + xhr.responseJSON.message);
            }
        });
    });
});
</script>
