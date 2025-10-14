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
                <li class="breadcrumb-item active" aria-current="page">Edit Category</li>
            </ol>
        </nav>
    </div>
    <div class="ms-auto">

        <a class="btn btn-primary px-5" href="{{ route('all.category') }}">All Category</a>
    </div>

</div>

<div class="card-body p-4 col-6 mx-auto">
    <h5 class="mb-4">Edit Category</h5>
    <form id="myForm" class="row g-3" method="post" action="{{ route('update.category',$category->id) }}" enctype="multipart/form-data">
        @csrf
        <div class=" col-md-12 ">
            <label for="input1" class="form-label">Category Name</label>
            <input type="text" name="category_name" class="form-control"  placeholder="First Name" value="{{ $category->category_name }}">
        </div>
        <div class="col-md-12 ">
            <label for="input2" class="form-label">Category Image</label>
            <input type="file" name="image" class="form-control" id="image">
        </div>

        <div class="col-sm-9 text-secondary">
            <img id="showImage" src="{{ $category->image }}" alt="Admin" class="rounded-circle p-1 bg-primary" width="110">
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


