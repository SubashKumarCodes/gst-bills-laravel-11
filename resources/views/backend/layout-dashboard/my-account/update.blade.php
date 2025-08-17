@extends('backend.layout-dashboard.inc.app')

@section('custom_style')
    <style>
        
        .password-wrapper {
            position: relative;
        }

        .password-input {
            padding-right: 40px; /* space for icon */
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #aaa;
        }
    </style>
@endsection

@section('content')
     
<section class="container">
  <div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">My Account</h3></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Account Update</li>
          </ol>
        </div>
      </div>
      <!--end::Row-->
    </div>
    <!--end::Container-->
  </div>
  
  
  <!--begin::Horizontal Form-->
       <div class="card card-warning card-outline mb-4">
          <!--begin::Header-->
          <div class="card-header">
                <div class="card-title">
                    My Account Update
                </div>
                @include('backend.message')
            </div>
          <!--end::Header-->
          <!--begin::Form-->
          <form action="{{ url('admin/my_account/update') }}" method="post" enctype="multipart/form-data">
            @csrf
            <!--begin::Body-->
            <div class="card-body">
              <div class="row mb-3">
                <label for="name" class="col-sm-3 col-form-label">Name</label>
                <div class="col-sm-9">
                  <input type="text" name="name" class="form-control" id="name" value="{{ $getRecord->name }}"/>

                  @error('name')
                      <span class="text-danger">{{ $message }}</span>
                  @enderror
                </div>
              </div>


              <div class="row mb-3">
                <label for="email" class="col-sm-3 col-form-label">Email</label>
                <div class="col-sm-9">
                  <input type="text" name="email" class="form-control" id="email" value="{{ $getRecord->email }}"/>

                  @error('email')
                      <span class="text-danger">{{ $message }}</span>
                  @enderror
                </div>
              </div>


              <div class="row mb-3">
                <label for="profile_img" class="col-sm-3 col-form-label">Profile Image</label>
                <div class="col-sm-9">
                  <input type="file" name="profile_img" class="form-control" id="profile_img"/>

                  @if (!empty($getRecord->profile_img))
                      @if (file_exists('upload/'.$getRecord->profile_img))
                          <img src="{{ url('upload/'.$getRecord->profile_img) }}" style="height: 100px; width: 100px;" alt="">
                      @endif
                  @endif

                  @error('profile_img')
                      <span class="text-danger">{{ $message }}</span>
                  @enderror
                </div>
              </div>


              <div class="row mb-3">
                <label for="password" class="col-sm-3 col-form-label">Password</label>
                <div class="col-sm-9 password-wrapper">
                  <input type="password" id="password" name="password" class="form-control password-input" placeholder="leave blank if you are not change the password">
                  <span class="toggle-password me-2" onclick="togglePassword()">👁</span>
                </div>
              </div>
                            
            </div>
            <!--end::Body-->
            <!--begin::Footer-->
            <div class="card-footer">
              <button class="btn btn-warning">Submit</button>
              <a href="{{ url('admin/parties-type') }}" class="btn btn-info float-end">Cancel</a>
            </div>
            <!--end::Footer-->
          </form>
          <!--end::Form-->
        </div>
        <!--end::Horizontal Form-->
</section>
@endsection

@section('custom_js')
    <script>
        function togglePassword() {
            const passwordField = document.getElementById('password');
            const icon = document.querySelector('.toggle-password');
            const isPassword = passwordField.type === 'password';
            
            passwordField.type = isPassword ? 'text' : 'password';
            icon.textContent = isPassword ? '🙈' : '👁';
        }
    </script>
@endsection