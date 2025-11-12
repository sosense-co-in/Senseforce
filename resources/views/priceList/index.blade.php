@extends('layouts.master')

@section('title', 'Price List')

@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4>Price List</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                <li class="breadcrumb-item"><a href="{{route('priceLists.index')}}">Price List</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-fluid">
        @include('flash::message')
        <div class="card card-outline card-info">
            <div class="card-header  py-2 ">
                <h6>Search By Filter</h6>
                <div class="row">
                    <div class="col-sm-2">
                        <div class="form-group">
                            <label for="status"><i class="icofont icofont-chart-histogram-alt"></i> By Categories</label>
                            {!! Form::select('category', $categories, old('category'), ['class'=>'form-control','placeholder'=>'All','id'=>'category']) !!}
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group">
                            <label for="period"><i class="fa fa-asterisk"></i> By Type</label>
                            {!! Form::select('type', $types, old('type'), ['class'=>'form-control','placeholder'=>'All','id'=>'prod_type']) !!}

                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group">
                            <label for="period"><i class="fa fa-cubes"></i> By Company</label>
                            {!! Form::select('brand', $brands, old('brand'), ['class'=>'form-control','placeholder'=>'All','id'=>'brand']) !!}
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group">
                            <label for="period"><i class="fa fa-plug"></i> By Rating</label>
                            {!! Form::select('voltageTypes', $voltageTypes, old('voltageTypes'), ['class'=>'form-control','placeholder'=>'All','id'=>'voltageTypes']) !!}

                        </div>
                    </div>
                    <div class="col-sm-4 text-right">
                        @can('edit_users', 'delete_users')
                        <a href="{{route('priceLists.create')}}"class="btn btn-info btn-sm"> <i class="glyphicon glyphicon-plus-sign"></i> Add New</a>
                        @endcan

                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="" id="filter-result">
                    <table class="table table-bordered table-striped table-hover table-responsive" id="datatable">
                        <thead>
                        <tr>
                            <th>Sr No</th>
                            <th>Product Title</th>
                            <th>Product Categories</th>
                            <th>Product Type</th>
                            <th>Company Brand</th>
                            <th>Rating/Details</th>
                            <th>Price List</th>
                            <th>Product Catalogue</th>
                            <th>Product Manual</th>
                            <th>Product Drawing</th>
                            @can('edit_users', 'delete_users')
                            <th class="text-center">Action</th>
                            @endcan
                        </tr>
                        </thead>
                        <tbody>
                            @php
                                $x = 1;
                            @endphp
                        @foreach($prices as $price)
                            <tr>
                                <td>{{ $x++ }}</td>
                                <td>{{ $price->name }}</td>
                                <td>{{ $price->category->name }}</td>
                                <td>{{ $price->type->name }}</td>
                                <td>{{ $price->brand->name }}</td>
                                <td>{{ $price->voltage->name }}</td>
                                <td>
                                    @if ($price->price_catalogue != null)
                                        <a href="/showPriceList/{{ $price->id }}" ><i class="fa fa-download"></i> Download </a>
                                    @else
                                        N\A
                                    @endif
                                </td>
                                <td>
                                    @if ($price->brochure != null)
                                        <a target="_blank" href="{{ $price->brochure }}"><i class="fa fa-download"></i> Download</a>
                                    @else
                                         N\A
                                    @endif
                                </td>
                                <td>
                                    @if ($price->manual != null)
                                        <a target="_blank" href="{{ $price->manual }}"><i class="fa fa-download"></i> Download</a>
                                    @else
                                         N\A
                                    @endif
                                </td>
                                <td>
                                    @if ($price->drawing != null)
                                        <a target="_blank" href="{{ $price->drawing }}"><i class="fa fa-download"></i> Download</a>
                                    @else
                                         N\A
                                    @endif
                                </td>
                                @can(['edit_users','delete_users'])
                                <td class="text-center">
                                    @include('shared.action',[
                                        'entity' => 'priceLists',
                                        'id'=>$price->id
                                    ])
                                </td>
                                @endcan
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>

    $(function(){
        var postData = {
            'category':'',
            'prod_type':'',
            'brand':'',
            'voltage':''
        };

        var category = $('#category');
        var prod_type = $('#prod_type');
        var brand = $('#brand');
        var voltage = $('#voltageTypes');

        category.on('change',function(){
            postData.category = $(this).val();
            postData.prod_type = prod_type.val();
            postData.brand = brand.val();
            postData.voltage = voltage.val();
            console.log(postData);

            fetchData(postData);
        })

        prod_type.on('change',function(){
            postData.prod_type = $(this).val();
            postData.category = category.val();
            postData.brand = brand.val();
            postData.voltage = voltage.val();

            // console.log(postData);

            fetchData(postData);
        })
        brand.on('change',function(){
            postData.brand = $(this).val();
            postData.category = category.val();
            postData.prod_type = prod_type.val();
            postData.voltage = voltage.val();

            // console.log(postData);

            fetchData(postData);
        })
        voltage.on('change',function(){
            postData.voltage = $(this).val();
            postData.category = category.val();
            postData.prod_type = prod_type.val();
            postData.brand = brand.val();

            // console.log(postData);

            fetchData(postData);
        })
        function fetchData(postData){

            $.ajax({
                'type':'GET',
                'url':'/priceList-filter',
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

    });


</script>
@endsection
