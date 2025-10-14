@extends('Admin.master.master')
@section('content')
<div class="page-content">
    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">

        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">All Category</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">

            <a class="btn btn-primary px-5" href="{{ route('add.category') }}">Add Category</a>
        </div>
    </div>
    <!--end breadcrumb-->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>SI</th>
                            <th>Name</th>
                            <th>Image</th>
                            <th>Action</th>

                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $i=1
                    @endphp
                            @foreach ($Categories as $Category )

                            <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{  $Category->category_name }}</td>
                            <td><img src="{{  $Category->image }}" alt="" width="70px"></td>
                            <td>
                                <a class="btn btn-primary px-5" href="{{ route('edit.category',$Category->id) }}" >Edit</a>
                                <a class="btn btn-danger px-5" id="delete" href="{{ route('delete.category',$Category->id) }}" >Delete</a>
                            </td>
                        </tr>
                            @endforeach

                    </tfoot>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
