@extends('backend.layout-dashboard.inc.app')

@section('content')
<section class="container">
  <div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Parties</h3></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">list</li>
          </ol>
        </div>
      </div>
      <!--end::Row-->
    </div>
    <!--end::Container-->
  </div>
  
  <div class="card">
    <div class="card-header">
      <h1 class="card-title">Search Parties Type</h1>
    </div>

    <form action="" method="get">
      <div class="card-body">
        <div class="row">
          <div class="form-froup col-md-2">
            <label >ID</label>
            <input type="text" value="{{ Request()->id }}" name="id" class="form-control" placeholder="id">
          </div>

          <div class="form-froup col-md-3">
            <label >Parties Type Name</label>
            <input type="text" name="parties_type_name" value="{{ Request()->parties_type_name }}" class="form-control" placeholder="parties type name">
          </div>

          <div class="form-froup col-md-3">
            <label >Full Name</label>
            <input type="text" name="full_name" value="{{ Request()->full_name }}" class="form-control" placeholder="full name">
          </div>

          <div class="form-froup col-md-3">
            <label >Phone</label>
            <input type="text" name="phone_no" value="{{ Request()->phone_no }}" class="form-control" placeholder="phone no">
          </div>

          <div style="clear: both;"></div>
          <br>
          <div class="col-md-12">
            <button class="btn btn-primary" type="submit">Search</button>
            <a href="{{ url('admin/parties') }}" class="btn btn-success">Reset</a>
          </div>
        </div>
      </div>
    </form>
  </div>

    <div class="card mb-4">
      <div class="card-header">
        @include('backend.message')
        <div class="d-flex justify-content-between align-items-center">
          <h3 class="card-title m-0">Parties List</h3>
          <div>
            <a href="{{ url('admin/parties/add') }}" class="btn btn-primary">Add New Parties</a>
            <a href="{{ url('admin/parties/pdf_create') }}" class="btn btn-success">PDF Generator</a>
          </div>
        </div>
      </div>
      
    
      <!-- /.card-header -->
      <div class="card-body p-0">
        <table class="table">
          <thead>
            <tr>
              <th style="width: 5%">Id</th>
              <th style="width: 10%">Parties Type Name</th>
              <th style="width: 10%">Full Name</th>
              <th style="width:5%">Phone No</th>
              <th style="width: 5%">Address</th>
              <th style="width: 10%">Account Holder Name</th>
              <th style="width: 5%">Account No</th>
              <th style="width: 5%">Bank Name</th>
              <th style="width: 5%">Ifsc Code</th>
              <th style="width: 5%">Branch Address</th>
              <th style="width: 5%">Created</th>              
              <th style="width: 35%">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($getRecord as $value)
              <tr class="align-middle">
                <td>{{ $value->id }}</td>
                <td>{{ $value->parties_type_name }}</td>
                <td>{{ $value->full_name }}</td>
                <td>{{ $value->phone_no }}</td>
                <td>{{ $value->address }}</td>
                <td>{{ $value->account_holder_name }}</td>
                <td>{{ $value->account_no }}</td>
                <td>{{ $value->bank_name }}</td>
                <td>{{ $value->ifsc_code }}</td>
                <td>{{ $value->branch_address }}</td>
                <td>{{ $value->created_at }}</td>
                <td>
                  <a href="{{ url('admin/parties/view/'. $value->id) }}" class="btn btn-secondary"><i class="bi bi-eye-fill"></i></a>
                  <a href="{{ url('admin/parties/pdf_single/'. $value->id) }}" class="btn btn-success"><i class="bi bi-file-pdf-fill"></i></a>
                  <a href="{{ url('admin/parties/edit/'. $value->id) }}" class="btn btn-info"><i class="bi bi-pencil-square"></i></a>
                  <a href="{{ url('admin/parties/delete/'.$value->id) }}" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this item?');"><i class="bi bi-trash"></i></a>
                </td>
                
              </tr>
              @empty

              <tr>
                <td colspan="100%">No Record Found.</td>
              </tr>
            @endforelse
            
          </tbody>
        </table>
      </div>
      <!-- /.card-body -->
      {!!  $getRecord->appends(Illuminate\Support\Facades\Request::except('page'))->links() !!}
    </div>
</section>
@endsection