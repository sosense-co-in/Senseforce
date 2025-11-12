@extends('layouts.master')
@section('title', 'Voltage')
@section('style')
@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4 class="test text-dark">Voltage Category</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="">Voltage Category</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
  <!-- /.content-header -->
<div class="page-body">
        <div class="container_fluid px-2">
        @if (Session::has('msg'))
        <div class="alert alert-success alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <strong>Success!</strong> {{ Session::get('msg') }}.
        </div>
        @endif
                <div class="card card-info card-outline">
                    <div class="card-header">
                    <h5 class="d-inline-block">Total : {{ count($voltage) }}</h5>

                        <button type="button" class="btn btn-primary float-right btn-sm" data-toggle="modal" data-target="#exampleModal"> Add New</button>
                        <!-- <a href="{{url('/customers/create')}}" class="btn float-right btn-info btn-sm">Add New</a></div> -->
                    </div>
                        <div class="card-body">
                            <table class="table table-bordered table-striped table-hover" id="datatable">
                              <thead>
                                <tr class="text-center">
                                    <th>Sr. No.</th>
                                    <th>Voltage Category</th>
                                    <th>Created at</th>
                                    <th>Action</th>
                                </tr> 
                              </thead>
                              <tbody>
                                     @php
                                    $x = 1;
                                @endphp
                                @foreach($voltage as $data)
                                <tr class="text-center">
                                <td>{{$x++}}</td>
                                <td><span class="" id="{{ 'voltage-name-'.$data->id }}">{{$data->name}}</span>
                                    <input type="text" class="d-none" id="{{ 'edit-input-'.$data->id  }}" value="{{$data->name}}">
                                </td>
                                <td>{{$data->created_at->toFormattedDateString('Y-M-D')}}</td>
                                <td> 

                                    <a class="edit-btn" data-toggle="tooltip" title="Edit" id="{{$data->id }}">
                                        <i class="ti-pencil" ></i>
                                    </a>
                                    <a class="quicksave d-none" data-toggle="tooltip" title="Save" id="{{ 'save-btn-'.$data->id }}" data-id="{{$data->id}}">
                                    <i class="ti-check" ></i>
                                    </a>

                                    <a data-toggle="tooltip" class="mx-2" data-placement="top" data-original-title="Delete" 
                                    href="{{route('voltage.destroy',$data->id)}}" ><i class="fa fa-trash"></i></a>
                                </td>
                              </tr>
                              @endforeach

                              </tbody>
                            </table>
                        </div>
                    </div>
                </div>
        </div>

</div>
<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add Voltage Category</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="{{route('voltage.store')}}" method="post">
        @csrf
      <div class="modal-body">
        <div class="col-md-8"> 
            <label for="role">Voltage Category</label>
                <div class="form-group">
                    <input type="text" placeholder="Voltage Category" name="name" class="form-control" value="{{ old('name') }}">
                </div>
        </div> 
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Save</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        
      </div>
      </form>
    </div>
  </div>
</div>
@endsection
@section('scripts')
<script>

$('.edit-btn').on('click',function()
{
    var id = $(this).attr('id');
    console.log(id);
    $('#voltage-name-'+id).addClass('d-none');
    $('#edit-input-'+id).removeClass('d-none');

     $(this).addClass('d-none');
     $('#save-btn-'+id).removeClass('d-none');
});

$('.quicksave').on('click',function()
{
    let id = $(this).attr('data-id');
    // console.log(id);
    var name =  $('#edit-input-'+id).val();
    // console.log(name);

    $.ajax({
            url:'/editvoltage',
            type:'GET',
            data:{
                    'id':id,
                    'name':name,
                },
            success:function(result)
            {
                // console.log(result);

                if(result.success)
                {
                    alert('Data Updated');

                    $('#voltage-name-'+id).text(name).removeClass('d-none');
                    $('#edit-input-'+id).addClass('d-none');

                    $('#save-btn-'+id).addClass('d-none');
                    $('#'+id).removeClass('d-none');

                }
            },
            error:function(err,request)
            {
                console.log(err);
            }
    });

});

</script>
@endsection
