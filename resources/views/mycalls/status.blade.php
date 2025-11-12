@extends('layouts.master')

@section('title', 'Create')
@section('style')
<style>
    label{
        font-weight:600;
    }
</style>

@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4>Status Change</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="">Enquiry info</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="card-body">
    <div class="card-block">
        <h5>Status Change History</h5><hr>
        
        <div class="card">
                
            <div class="card-body  border border-secondary">
                <div class="col-sm-12">
                    <table class="table">
                        <tr>
                            <th>Call Date</th>
                            <th>Contact person Name</th>
                            <th>Company name</th>
                            <th>Status</th>
                            <th>Customer Notiied?</th>
                        </tr>
                        

                    </table>
                </div>
            </div>
        </div>
       

        <h5>Change status</h5><hr>
       
            
        <div class="row">
            <div class="col-sm-3 text-right">
                <label for="">Select Item</label>
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    <select id="product" class="form-control" name="product">
                        <option>Working</option>
                         <option>Buying</option>
                    </select>
                    
                </div>

            </div>
        </div>
        
       
         <div class="row">
            <div class="col-sm-3 text-right">
                <label for="notify">Remark</label>
            </div>
            <div class="col-sm-6">
                <div class="form-group">
                    <textarea id="my-textarea" class="form-control" name="Comment" rows="4"></textarea>
                </div>
            </div>

            <div class="col-sm-9">
                
                <button type="submit" class="btn btn-primary float-right">Submit</button>
            </div>
        </div>

           
            </div>
        </div>
        </form>
    </div>
</div>
@endsection