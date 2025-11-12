@extends('layouts.master')

@section('title', 'Emails')
@section('style')

@endsection

@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4>Quotation Emails</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                <li class="breadcrumb-item"><a href="">emails</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-fluid px-2">
        <div class="row">
            <div class="col-md-12">
                <div class="card mb-1">
                    <div class="card-body ">
                        <h6>Search By Filter</h6>
                        <div class="row">

                            <div class="col-sm-2">
                                <div class="form-group">
                                    <label for="period"><i class="icofont icofont-clock-time"></i> By Date</label>
                                    <select id="period" class="form-control" name="period">
                                        <option value="">All</option>
                                        <option value="today">Today</option>
                                        <option value="yesterday">Yesterday</option>
                                        <option value="week">This Week</option>
                                        <option value="month">This Month</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                @hasanyrole('Admin|Manager')
                                <div class="form-group">
                                    <label for="sales_person"> <i class="fa fa-user"></i> By Sales Person</label>
                                    <select id="sales_person" class="form-control" name="sales_person">
                                        <option value="">All</option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->first_name." ".$user->last_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                @endhasanyrole
                            </div>

                        </div>
                    </div>
                </div>
                <div class="card card-outline card-info">
                    {{-- <div class="card-header">
                        <h4 class="d-inline">Sent Quotations</h4>
                    </div> --}}
                    <div class="card-body">
                        <div class="table-responsive" id="filter-result">
                            <table class="table table-light table-striped" id="datatable">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>
                                        <th>Subject</th>
                                        <th>Sent To</th>
                                        <th>Related To</th>
                                        <th>Quotation No</th>
                                        @hasanyrole('Admin|Manager')
                                        <th>Sent by</th>
                                        @endhasanyrole
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($emails as $email)
                                    <tr>
                                        <td>1</td>
                                    <td>{{ $email->created_at->format('d M Y')}} <br> {{ $email->created_at->format('h:i A')}}</td>
                                        <td>
                                            <a href="{{route('email.read',$email->id)}}">
                                                {{ $email->subject }}
                                            </a>
                                        </td>
                                        <td>{{ $email->to }}</td>
                                        <td>
                                            @if($email->account)
                                                {{ $email->account['name'] }}
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>{{ $email->quotation_no }}</td>
                                        @hasanyrole('Admin|Manager')
                                        <td>{{ $email->sentBy->first_name }}</td>
                                        @endhasanyrole

                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="myModal" class="modal  fade" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="my-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-lg "  role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title" id="my-modal-title">Compose Mail</h5>
                <button class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"> <i class="fa fa-times text-light"></i> </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="mail-body">
                        <div class="mail-body-content">
                            <form name="myForm" action="">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="to_email" placeholder="To" >
                                    <span class="text-danger" id="mail-to-err"></span>
                                </div>

                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <select name="cc" id="cc" multiple>
                                            </select>
                                            {{-- <input type="email" class="form-control" id="cc" placeholder="Cc"> --}}
                                        </div>
                                        <div class="col-md-6">
                                            <select name="bcc" id="bcc" multiple>
                                            </select>
                                            {{-- <input type="email" class="form-control" id="bcc" placeholder="Bcc"> --}}
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    {!! Form::select('customer', [''=>'Company or Customer Name'], null, ['class'=>'form-control search-customer','id'=>'search-customer-email']) !!}
                                    <span class="text-danger" id="customer-err"></span>

                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card border">
                                            <div class="card-body">
                                                <div class="form-group">
                                                    <div class="row">
                                                        <div class="form-radio">
                                                            <div class="radio radio-inline">
                                                                <label>
                                                                    <input type="radio" id="quotation_type" name="is_revised" class="quotation" checked value="0">
                                                                    <i class="helper"></i>Main Quotation
                                                                </label>
                                                            </div>
                                                            <div class="radio radio-inline">
                                                                <label>
                                                                    <input type="radio" class="quotation" id="revision"  name="is_revised" value="1">
                                                                    <i class="helper"></i>Revision Quotation
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group">

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <select class="form-control" id="main_quotation">
                                                                <option value="0">Select Main Quotation</option>
                                                            </select>
                                                            <span id="main_qtn_err"></span>
                                                        </div>
                                                        <div class="col-md-6  revision">
                                                            <select class="form-control" id="revised_quotation_id">
                                                                <option value="">Select Revision Quotation</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="Subject" id="subject" name="subject">
                                    <span class="text-danger" id="subject-err"></span>
                                </div>
                                <div class="form-group">
                                    <input type="hidden" id="quotation_id" name="quotation_id" value="">
                                    <input type="hidden" id="is_revised" name="is_revised" value="">
                                    <textarea name="name" rows="5" class="form-control" id="msg">Message Body</textarea>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-12 text-right">
                                            <button type="button" class="btn  btn-info btn-sm" id="submit" name="send">
                                                <i class="fa fa-spinner fa-pulse fa-fw d-none"></i>
                                                    <span class="sr-only">Loading...</span>
                                                    <span class="submit-text">Send</span>
                                            </button>
                                            <button class="btn btn-default btn-sm" data-dismiss="modal" aria-label="Close">
                                                Close
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                         </div>
                    </div>
            </div>

        </div>
    </div>
</div>
@endsection
@section('scripts')
    <script src="//cdn.ckeditor.com/4.13.0/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('msg', {
        uiColor: '#CCEAEE'
        });
    </script>
    <script>

        $(function(){
            var postData = {
                'salesPerson':'',
                'period':''
            };

            var salesPerson = $('#sales_person');
            var period = $('#period');

            salesPerson.on('change',function(){
                postData.salesPerson = $(this).val();
                postData.period = period.val();
                // console.log(postData);

                fetchData(postData);
            })


            period.on('change',function(){
                postData.period = $(this).val();
                postData.salesPerson = salesPerson.val();
                // console.log(postData);

                fetchData(postData);
            })
            function fetchData(postData){

                $.ajax({
                    'type':'GET',
                    'url':'/email-filter',
                    'data':postData,
                    success:function(result){
                        // console.log(result);
                        $('#filter-result').html(result);

                    },
                    error:function(err){
                        console.error(err);

                    }
                })
            }

            $('#sales_person').select2({
                    multiple: false,
                    // placeholder:"Select"
                });

        });


    </script>
@endsection
