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
                <li class="breadcrumb-item active" aria-current="page">Add Brand</li>
            </ol>
        </nav>
    </div>
    <div class="ms-auto">

        <a class="btn btn-primary px-5" href="{{ route('brand.index') }}">All Brand</a>
    </div>

</div>

<div class="card-body p-4 col-6 mx-auto">
    <h5 class="mb-4">Edit Brand</h5>
    <form id="myForm" class="row g-3" method="post" action="{{ route('update.brand',$brand->id) }}" enctype="multipart/form-data">
        @csrf
        <div class="form-group col-md-12 ">
            <label for="input1" class="form-label">Brand Name</label>
            <input type="text" name="brand_name" class="form-control"  placeholder="Brand Name" value="{{ $brand->brand_name }}">
        </div>
        <div class="col-md-12 form-group">
            <label for="input2" class="form-label">Brand Image</label>
            <input type="file" name="image" class="form-control" id="image">
        </div>

        <div class="col-sm-9 text-secondary">
            <img id="showImage" src="{{ $brand->brand_image }}" alt="Admin" class="rounded-circle p-1 bg-primary" width="110">
        </div>

        <div class="col-md-12">
            <div class="d-md-flex d-grid align-items-center gap-3">
                <button type="submit" class="btn btn-primary px-4">Submit</button>
            </div>
        </div>
    </form>
</div>


</div>


{{-- <script type="text/javascript">
    $(document).ready(function (){
        $('#myForm').validate({
            rules: {
                brand_name: {
                    required : true,
                },
                image: {
                    required : true,
                },


            },
            messages :{
                brand_name: {
                    required : 'Please Enter brand',
                },
                image: {
                    required : 'Please select Image',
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

</script> --}}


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
