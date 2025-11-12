@extends('layouts.master')
@section('title', 'Customer')
@section('style')



@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test text-dark">Add Details</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="">Customer</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
  <!-- /.content-header -->
<div class="page-body">
        <div class="container-fluid px-2">
                <div class="card">
                    <div class="card-header card-info card-outline border-bottom">
                        <h5><b>Add Organization Details</b></h5>
                    </div>
                    <div class="card-body">
                        <form action="" method="post">
                                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="role">Organization Name</label>
                                            <div class="form-group">
                                                <input type="text" placeholder="Organization Name" name="org_name" class="form-control" value="{{ old('org_name') }}">
                                                @if ($errors->has('org_name')) <p class="help-block">{{ $errors->first('org_name') }}</p> @endif
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <label for="role">Branch Name</label>
                                            <div class="form-group">
                                                    <input type="text" placeholder="Branch Name" name="b_name" class="form-control" value="{{ old('b_name') }}">
                                                    @if ($errors->has('b_name')) <p class="help-block">{{ $errors->first('b_name') }}</p> @endif
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                                <label for="role" >Address 1</label>
                                                <div class="form-group">
                                                        <input type="text" placeholder="Address" name="address1" class="form-control" value="{{ old('address') }}" id="address1">
                                                        @if ($errors->has('address')) <p class="help-block">{{ $errors->first('address') }}</p> @endif
                                                </div>
                                        </div>



                                    </div>
                                    <div class="row">

                                            <div class="col-md-4">
                                                    <input type="checkbox" name="billingtoo" class="" id="is_same_address" >

                                                    <label for="role" >Address 2 is same as Address 1</label>
                                                    <div class="form-group">
                                                            <input type="text" placeholder="Address" name="address2" id="address2" class="form-control" value="{{ old('address') }}">
                                                            @if ($errors->has('address')) <p class="help-block">{{ $errors->first('address') }}</p> @endif
                                                    </div>
                                            </div>



                                            <div class="col-md-4">
                                                    <label for="role" >State</label>
                                                    <div class="form-group">
                                                            <input type="text" placeholder="State" name="state" class="form-control" value="{{ old('state') }}">
                                                            @if ($errors->has('state')) <p class="help-block">{{ $errors->first('state') }}</p> @endif
                                                    </div>
                                            </div>
                                            <div class="col-md-4">
                                                    <label for="role" >City</label>
                                                    <div class="form-group">
                                                            <input type="text" placeholder="City" name="city" class="form-control" value="{{ old('city') }}">
                                                            @if ($errors->has('city')) <p class="help-block">{{ $errors->first('city') }}</p> @endif
                                                    </div>
                                            </div>
                                    </div>
                                    <div class="card-header card-info card-outline border-bottom">
                                            <h5><b>Add Customer Details</b></h5>
                                    </div>
                                    <div class="card-body">
                                    <div class="row">
                                            <div class="col-md-4">
                                                    <label for="role" >Customer Name</label>
                                                    <div class="form-group">
                                                            <input type="text" placeholder="Address" name="address" class="form-control" value="{{ old('address') }}">
                                                            @if ($errors->has('address')) <p class="help-block">{{ $errors->first('address') }}</p> @endif
                                                    </div>
                                            </div>
                                            <div class="col-md-4">
                                                    <label for="role" >Designation</label>
                                                    <div class="form-group">
                                                            <input type="text" placeholder="Designation" name="designation" class="form-control" value="{{ old('designation') }}">
                                                            @if ($errors->has('designation')) <p class="help-block">{{ $errors->first('designation') }}</p> @endif
                                                    </div>
                                            </div>
                                            <div class="col-md-4">
                                                    <label for="role" >Email</label>
                                                    <div class="form-group">
                                                            <input type="text" placeholder="Email Id" name="city" class="form-control" value="{{ old('email') }}">
                                                            @if ($errors->has('email')) <p class="help-block">{{ $errors->first('email') }}</p> @endif
                                                    </div>
                                            </div>
                                    </div>
                                    <div class="row" >
                                           <div class="col-md-4">
                                                <label for="role" >Contact No.</label>
                                                <div class="form-group">
                                                        <input type="text" placeholder="Contact Number" name="contact_no" id="contact_no" class="form-control" value="{{ old('contact_no') }}">
                                                        @if ($errors->has('contact_no')) <p class="help-block">{{ $errors->first('contact_no') }}</p> @endif

                                                </div>
                                        </div>


                                    </div>

                                    <button type="submit" class="btn btn-primary float-right btn-sm">Submit</button>
                                    <a href="" class="btn btn-sm btn-secondary m-r-5 float-right">Back</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
</div>
@endsection

@section('scripts')
<script>

        $('#is_same_address').on('change',function(){
            if($(this).is(':checked')){
                $('#address2').val($('#address1').val()).attr('readonly',true);
            }else{
                // alert('checked');
                $('#address2').val('').removeAttr('readonly');

            }

        });





        //     function FillBilling(f) {

        //   if(f.billingtoo.checked == true) {

        //     f.address2.value = f.address1.value;
        //     f.attr('readonly',true);

        //   }
        //   else{
        //     f.address2.value = "";
        //   }
        // }
        </script>
@endsection
<script>
function deleteRow(r) {
    var i = r.parentNode.parentNode.rowIndex;
    document.getElementById("contact_no").deleteRow(i);
}
</script>




