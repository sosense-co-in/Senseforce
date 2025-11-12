<div id="add-oppt-form" class="modal fade" data-backdrop="static" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg "  role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Create New Opportunity</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="#" id="oppt-form">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="oppt_name">Opportunity Name</label>
                            <span class="text-danger">*</span>
                            <input type="text" placeholder="Name" name="oppt_name" class="form-control" id="oppt_name" value="">
                                <p class="text-danger" id="oppt-name-err"></p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label for="account">Account</label>
                        <span class="text-danger">*</span>
                        <div class="form-group">
                            <select name="account_id" id="select-account" class="form-control select-account" >
                            </select>
                            <p class="text-danger" id="acc-err"></p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="stage">Stage</label>
                            <span class="text-danger">* </span>
                            <select class="form-control" id="stage" name="stage">
                                <option value="Universe">Universe</option>
                                <option value="Market">Market</option>
                                <option value="Working">Working</option>
                                <option value="Buying">Buying</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="amount">Amount (Rs.)</label>
                            <span class="text-danger">*</span>
                            <input type="text" placeholder="Amount" name="amount" class="form-control" id="amount" value="{{old('amount')}}">
                            <p class="text-danger" id="amount-err"></p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="probability">Probability(%)</label>
                            <input type="text" placeholder="Probability(%)" name="probability" class="form-control" id="probability" value="{{old('probability')}}">
                            <p class="text-danger" id="prob-err"></p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="type">Type</label>
                            <select name="type" id="type" class="form-control">
                                <option value="" {{old('type')? 'selected': '' }}>--none--</option>
                                <option value="Existing Business" {{(old('type') == 'Existing Business')? 'selected': '' }}>Existing Business</option>
                                <option value="New Business" {{(old('type') == 'New Business' )? 'selected': '' }}>New Business</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="closed_date">Close Date</label>
                            <span class="text-danger">*</span>
                            <input type="text" placeholder="Close Date" name="closed_date " class="form-control datepicker" id="closed_date" value="">
                        </div>
                    </div>
                    <div class="col-sm-12 text-right">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
                        <button type="button" id="submit-oppt" class="btn btn-primary btn-sm">Submit</button>
                    </div>
                    </div>
                </form>
                </div>
            </div>
        </div>
    </div>
</div>
