@extends('backend.auth.inc.app')

@section('custom_style')
  <style>
    
    .password-wrapper {
        position: relative;
    }

    .password-input {
        padding-right:15px; /* space for icon */
    }

    .toggle-password {
        position: absolute;
        top: 50%;
        right: -6px;
        transform: translateY(-50%);
        cursor: pointer;
        color: #aaa;
    }
  </style>
@endsection

@section('content')
<div class="login-box">
    <div class="login-logo">
      <a href=""><b>Gst</b>Billing</a>
    </div>
    <!-- /.login-logo -->
    <div class="card">
      <div class="card-body login-card-body">
        <p class="login-box-msg">Register</p>

        @if (session('success'))
            <div class="alert alert-success text-center">
                {{ session('success') }}
            </div>
        @endif
        
        @if (session('error'))
            <div class="alert alert-danger text-center">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ url('register') }}" method="post">
            @csrf
          <div class="input-group mb-3">
            <input type="text" name="name" class="form-control" placeholder="name" value="{{ old('name') }}" />
            <div class="input-group-text"><span class="bi bi-person"></span></div>
          </div>
            @error('name')
                <span class="text-danger">{{ $message }}</span>
            @enderror


          <div class="input-group mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}" />
            <div class="input-group-text"><span class="bi bi-envelope"></span></div>
          </div>
          @error('email')
                <span class="text-danger">{{ $message }}</span>
            @enderror


          {{-- <div class="input-group mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" value="{{ old('password') }}" />
            <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
          </div> --}}
          
          <div class="input-group mb-3 password-wrapper">
            <input type="password" id="password" name="password" class="form-control password-input" placeholder="Password" value="{{ old('password') }}" />
            <div class="input-group-text"><span class="toggle-password me-2" onclick="togglePassword()">👁</span></div>
          </div>
          @error('password')
                <span class="text-danger">{{ $message }}</span>
            @enderror
          <!--begin::Row-->
          <div class="row">
            <div class="col-8">
              {{-- <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" />
                <label class="form-check-label" for="flexCheckDefault"> Remember Me </label>
              </div> --}}
            </div>
            <!-- /.col -->
            <div class="col-4">
              <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">Register</button>
              </div>
            </div>
            <!-- /.col -->
          </div>
          <!--end::Row-->
        </form>
        {{-- <div class="social-auth-links text-center mb-3 d-grid gap-2">
          <p>- OR -</p>
          <a href="#" class="btn btn-primary">
            <i class="bi bi-facebook me-2"></i> Sign in using Facebook
          </a>
          <a href="#" class="btn btn-danger">
            <i class="bi bi-google me-2"></i> Sign in using Google+
          </a>
        </div> --}}
        <!-- /.social-auth-links -->
        <p class="mb-1"><a href="{{ url('forgot-password') }}">I forgot my password</a></p>
        <p class="mb-0">
          <a href="{{ url('/') }}" class="text-center"> Login </a>
        </p>
      </div>
      <!-- /.login-card-body -->
    </div>
  </div>
@endsection

@section('custom_script')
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