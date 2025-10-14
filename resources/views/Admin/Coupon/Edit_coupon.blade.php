@extends('Admin.master.master')
@section('content')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<div class="page-content">
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">

    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Add Coupon</li>
            </ol>
        </nav>
    </div>
    <div class="ms-auto">

        <a class="btn btn-primary px-5" href="{{ route('all.coupon') }}">All Coupon</a>
    </div>

</div>

<div class="card-body p-4 col-6 mx-auto">
    <h5 class="mb-4">Add Coupon</h5>
    <form id="myForm" class="row g-3" method="post" action="{{ route('update.coupon',$coupone->id) }}">
        @csrf
        <div class="form-group col-md-12 ">
            <label for="input1" class="form-label">Coupon Name</label>
            <input type="text" name="coupon_name" class="form-control" value="{{ $coupone->coupon_name }}"  placeholder="First Name">
        </div>

        <div class="form-group col-md-12 ">
            <label for="input1" class="form-label">Coupon Discount</label>
            <input type="text" name="coupon_discount" class="form-control" value="{{ $coupone->coupon_discount }}" placeholder="First Name">
        </div>

        <div class="form-group col-md-12 ">
            <label for="input1" class="form-label">Coupon Validity</label>
            <input type="date" min="{{ Carbon\Carbon::now()->format('Y-m-d') }}" value="{{ $coupone->coupon_validity }}" name="coupon_validity" class="form-control"  placeholder="First Name">
        </div>



        <div class="col-md-12">
            <div class="d-md-flex d-grid align-items-center gap-3">
                <button type="submit" class="btn btn-primary px-4">Submit</button>
            </div>
        </div>
    </form>
</div>


</div>


<script type="text/javascript">
    $(document).ready(function (){
        $('#myForm').validate({
            rules: {
                category_name: {
                    required : true,
                },
                image: {
                    required : true,
                },


            },
            messages :{
                category_name: {
                    required : 'Please Enter Category',
                },
                image: {
                    required : 'Please Enter Image',
                },


            },
            errorElement : 'span',
            errorPlacement: function (error,element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight : function(element, errorClass, validClass){
                $(element).addClass('is-invalid');
            },
            unhighlight : function(element, errorClass, validClass){
                $(element).removeClass('is-invalid');
            },
        });
    });

</script>


    <script type="text/javascript">
	$(document).ready(function(){
		$('#image').change(function(e){
			var reader = new FileReader();
			reader.onload = function(e){
				$('#showImage').attr('src',e.target.result);
			}
			reader.readAsDataURL(e.target.files['0']);
		});
	});


</script>
@endsection


