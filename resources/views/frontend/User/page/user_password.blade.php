@extends('frontend.User.master.master')
@section('userDashboard')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>


   <div class="page-header breadcrumb-wrap">
             <div class="container">
                 <div class="breadcrumb">
                     <a href="index.html" rel="nofollow"><i class="fi-rs-home mr-5"></i>Home</a>
                     <span></span> User Account
                 </div>
             </div>
         </div>
         <div class="page-content pt-50 pb-50">
             <div class="container">
                 <div class="row">
                     <div class="col-lg-12 m-auto">
 <div class="row">

 <!-- // Start Col md 3 menu -->
 @include('frontend.User.component.user_side_bar')
 <!-- // End Col md 3 menu -->

 <div class="col-md-9">
 <div class="tab-content account dashboard-content pl-50">
 <div class="tab-pane fade active show" id="dashboard" role="tabpanel" aria-labelledby="dashboard-tab">

                                {{-- passord  --}}
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Change Password</h5>
                                        </div>
                                        <div class="card-body">
                                            <form method="post" action="{{ route('user.password.update') }}" >
                                                @csrf
                                                <div class="row">
                                                    <div class="form-group col-md-6">
                                                        <label>Old Password <span class="required">*</span></label>
                                                        <input type="password" name="old_password" class="form-control @error('old_password') is-invalid @enderror" id="current_password"   placeholder="Old Password" />
                                                        @error('old_password')
                                                        <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>



                                                    <div class="form-group col-md-6">
                                                        <label>New Password<span class="required">*</span></label>
                                                        <input type="password" name="new_password" class="form-control @error('new_password') is-invalid @enderror" id="new_password"   placeholder="New Password" />
                                                        @error('new_password')
                                                        <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <label>Confirm Password<span class="required">*</span></label>
                                                        <input type="password" name="new_password_confirmation" class="form-control" id="new_password_confirmation"   placeholder="Confirm New Password" />

                                                    </div>

                                                    <div class="col-md-12">
                                                        <button type="submit" class="btn btn-fill-out submit font-weight-bold" name="submit" value="Submit">Save Change</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>

 </div>

   </div>
    </div>





                         </div>
                     </div>
                 </div>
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
