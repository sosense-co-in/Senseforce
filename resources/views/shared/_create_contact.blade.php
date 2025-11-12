<div id="add-contact-form" class="modal fade" data-backdrop="static" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg "  role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Create New Contact</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="#" id="oppt-form">
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="salutation">Salutation</label>
                            <select name="salutation" id="salutation" class="form-control">
                                <option value="Mr." selected>Mr.</option>
                                <option value="Ms.">Ms.</option>
                                <option value="Mrs.">Mrs.</option>
                                <option value="Dr.">Dr.</option>
                                <option value="Prof.">Prof.</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="first_name">First Name</label> <span class="text-danger">*</span>
                            <input id="first_name" class="form-control" placeholder="First Name" type="text" name="first_name" value="">
                            <p class="text-danger" id="first-name-err"></p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="middle_name">Middle Name</label>
                            <input id="middle_name" class="form-control" placeholder="Middle Name" type="text" name="middle_name" value="{{old('middle_name')}}">
                        </div>

                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="last_name">Last Name</label>
                            <input id="last_name" class="form-control" placeholder="Last Name" type="text" name="last_name" value="{{old('last_name')}}">
                            <p class="text-danger" id="last-name-err"></p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label for="account">Account</label>
                        <span class="text-danger">*</span>
                        <div class="form-group">
                            <select name="account_id" id="contact-account" class="form-control select-account" >
                            </select>
                            <p class="text-danger" id="account-err"></p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="title">Title</label>
                            <input id="title" class="form-control" placeholder="Title" type="text" name="title" value="">
                                <p class="text-danger"></p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="department">Department</label>
                            <input id="department" class="form-control" placeholder="Department" type="text" name="department" value="{{old('department')}}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="email_id">Email Id</label>
                            <input type="text" placeholder="Email Id" name="email_id" class="form-control" id="email" value="{{old('email_id')}}">
                                <p class="text-danger" id="contact-email-err"></p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="mobile">Mobile</label>
                            <input type="text" placeholder="mobile" name="mobile" class="form-control" id="mobile" value="">
                            <p class="text-danger" id="mobile-err"></p>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" class="form-control" name="description" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="col-sm-12 text-right">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
                        <button type="button" id="submit-contact" class="btn btn-primary btn-sm">Submit</button>
                    </div>
                    </div>
                </form>
                </div>
            </div>
        </div>
    </div>
</div>
