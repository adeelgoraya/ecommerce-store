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
                    <li class="breadcrumb-item active" aria-current="page">All Coupon</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">

            <a class="btn btn-primary px-5" href="{{ route('add.coupon') }}">Add Coupon</a>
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
                            <th>Discount</th>
                            <th>Coupon Validity</th>
                            <th>Coupon Status</th>
                            <th>Action</th>

                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $i=1
                    @endphp
                            @foreach ($coupones as $coupon )

                            <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{  $coupon->coupon_name }}</td>
                            <td>{{  $coupon->coupon_discount }}</td>
                            <td>{{ Carbon\Carbon::parse($coupon->coupon_validity)->format('D d m y')  }}</td>
                            <td>@if ($coupon->coupon_validity >=Carbon\Carbon::now()->format('Y-m-d'))
                                <span class="badge bg-success">Valid</span>
                            @else
                            <span class="badge bg-danger">Danger</span>
                            @endif
                                </td>
                            <td>
                                <a class="btn btn-primary px-5" href="{{ route('edit.coupon',$coupon->id) }}" >Edit</a>
                                <a class="btn btn-danger px-5" id="delete" href="{{ route('delete.coupon',$coupon->id) }}" >Delete</a>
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
