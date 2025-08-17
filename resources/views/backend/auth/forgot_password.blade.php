@extends('backend.auth.inc.app')

@section('custom_style')
    
@endsection

@section('content')
<div class="login-box">
    <div class="login-logo">
      <a href=""><b>Gst</b>Billing</a>
    </div>
    <!-- /.login-logo -->
    <div class="card">
      <div class="card-body login-card-body">
        <p class="login-box-msg">Forget Password</p>
        <form action="" method="post">
            @csrf

          <div class="input-group mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email" />
            <div class="input-group-text"><span class="bi bi-envelope"></span></div>
          </div>

          <!--begin::Row-->
          <div class="row">
            <div class="col-8">
              
            </div>
            <!-- /.col -->
            <div class="col-4">
              <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">send</button>
              </div>
            </div>
            <!-- /.col -->
          </div>
          <!--end::Row-->
        </form>
        
        <!-- /.social-auth-links -->
        <p class="mb-1"><a href="{{ url('register') }}">Register</a></p>
        <p class="mb-0">
          <a href="{{ url('/') }}" class="text-center"> Login </a>
        </p>
      </div>
      <!-- /.login-card-body -->
    </div>
  </div>
@endsection

@section('custom_script')
    
@endsection