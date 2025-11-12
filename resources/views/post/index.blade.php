@extends('layouts.master')
@section('title', 'users')
@section('content')
<!-- Content Header (Page header) -->
<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <div class="d-inline">
                    <h4>Users</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="page-header-breadcrumb">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="/home"> <i class="feather icon-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="/posts">Posts</a> </li>
                </ul>
            </div>
        </div>
    </div>
</div>
    <div class="page-body">
        <div class="card">
            <div class="card-header">
                Header
            </div>
            <div class="card-body">
                <table class="table table-striped table-hover" id="data-table">
                    <thead>
                    <tr>
                        <th>Id</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Created At</th>
                        @can('edit_posts', 'delete_posts')
                            <th class="text-center">Actions</th>
                        @endcan
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($posts as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->title }}</td>
                            <td>{{ $item->user['first_name'] }}</td>
                            <td>{{ $item->created_at->toFormattedDateString() }}</td>
                            @can('edit_posts', 'delete_posts')
                            <td class="text-center">
                                @include('shared._actions', [
                                    'entity' => 'posts',
                                    'id' => $item->id
                                ])
                            </td>
                            @endcan
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

        </div>


        {{-- <div class="text-center">
            {{ $posts->links() }}
        </div> --}}
    </div>

@endsection
