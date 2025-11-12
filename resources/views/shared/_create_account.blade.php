<div id="add-account-form" class="modal fade" data-backdrop="static"  tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg"  role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Create New Account</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
            <div class="modal-body">
                <form action="/" id="account-form"  method="post">
                <h6>Account Information</h6><br>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="name">Account Name</label>
                            <span class="text-danger">*</span>
                            <input type="text" placeholder="Account Name" name="name" class="form-control" id="name" value="{{ old('name') }}">
                            <p class="text-danger" id="name-err"></p>

                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="text" placeholder="Phone Number" name="phone" class="form-control" id="phone" value="{{old('phone')}}">
                            <p class="text-danger" id="phone-err"></p>

                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="email">Email Id</label>
                            <input type="text" placeholder="Email Id" name="email" class="form-control" id="email_id" value="{{old('email')}}">
                            <p class="text-danger" id="email-err"></p>
                        </div>
                    </div>

                </div>
                <h6>Address Information</h6>
                <div class="row">
                    <div class="col-sm-6 mt-2 p-4">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="ship_addr">Shipping Street</label>
                                    <textarea id="ship_addr" class="form-control" name="ship_addr" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="form-group">
                                    <label for="ship_city">Shipping City</label>
                                    <input type="text" placeholder="Shipping City" name="ship_city" class="form-control" id="ship_city" value="{{old('ship_city')}}">

                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="ship_state">Shipping State</label>
                                    <input type="text" placeholder="Shipping State" name="ship_state" class="form-control" id="ship_state" value="{{old('ship_state')}}">

                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="form-group">
                                    <label for="ship_country">Shipping Country</label>
                                    <input type="text" placeholder="Shipping Country" name="ship_country" class="form-control" id="ship_country" value="{{old('ship_country')}}">

                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="ship_zip">Zip/Postal Code</label>
                                    <input type="text" placeholder="Shipping Zip" name="ship_zip" class="form-control" id="ship_zip" value="{{old('ship_zip')}}">
                                    <p class="text-danger" id="ship-zip-err"></p>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 mt-2 p-4">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="bill_addr">Billing Street</label>
                                    <textarea id="bill_addr" class="form-control" name="bill_addr" rows="3"></textarea>
                                </div>
                            </div>

                            <div class="col-md-7">
                                <div class="form-group">
                                    <label for="bill_city">Billing City</label>
                                    <input type="text" placeholder="Billing City" name="bill_city" class="form-control" id="bill_city" value="{{old('bill_city')}}">

                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="bill_state">Biiling State</label>
                                    <input type="text" placeholder="Biiling State" name="bill_state" class="form-control" id="bill_state" value="{{old('bill_state')}}">

                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="form-group">
                                    <label for="bill_country">Billing Country</label>
                                    <input type="text" placeholder="Billing Country" name="bill_country" class="form-control" id="bill_country" value="{{old('bill_country')}}">

                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="bill_zip">Zip/Postal Code</label>
                                    <input type="text" placeholder="Billing Zip" name="bill_zip" class="form-control" id="bill_zip" value="{{old('bill_zip')}}">
                                    <p class="text-danger" id="bill-zip-err"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-12 text-right">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
                        <button type="submit" id="submit-account" class="btn btn-primary btn-sm">Submit</button>
                    </div>
                </div>
            </form>
            </div>

            </div>
        </div>
    </div>
</div>
