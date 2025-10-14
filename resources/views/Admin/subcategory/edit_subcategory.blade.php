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
                <li class="breadcrumb-item active" aria-current="page">Edit SubCategory</li>
            </ol>
        </nav>
    </div>
    <div class="ms-auto">

        <a class="btn btn-primary px-5" href="{{ route('all.subcategory') }}">All SubCategory</a>
    </div>

</div>

<div class="card-body p-4 col-6 mx-auto">
    <h5 class="mb-4">Edit SubCategory</h5>
    <form id="myForm" class="row g-3" method="post" action="{{ route('update.subcategory',$subcategory->id) }}" >
        @csrf
        <div class="form-group col-md-12 ">
            <label for="input1" class="form-label">Category Name</label>
            <select class="form-control form-control-lg select2" name="category_id" >
                <option value="" >Select Category</option>
                @foreach ($Categories as $category )
                <option @selected($subcategory->category_id==$category->id) value="{{ $category->id }}" >{{ $category->category_name }}</option>
                @endforeach



              </select>

        </div>
        <div class="col-md-12 form-group">
            <label for="input2" class="form-label">SubCategory Name</label>
            <input type="text" name="subcategory_name" value="{{ $subcategory->subcategory_name }}" class="form-control"  placeholder="SubCategory Name" id="subcategory_name">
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
                category_id: {
                    required : true,
                },
                subcategory_name: {
                    required : true,
                },


            },
            messages :{
                category_id: {
                    required : 'Please Select Category',
                },
                subcategory_name: {
                    required : 'Please Enter SubCategory',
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


@endsection


