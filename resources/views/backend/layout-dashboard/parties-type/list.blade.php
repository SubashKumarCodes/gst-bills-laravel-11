@extends('backend.layout-dashboard.inc.app')

@section('content')
<section class="container">
  <div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Parties Type</h3></div>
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
  
    <div class="card mb-4">
      <div class="card-header">
        @include('backend.message')
        <div class="d-flex justify-content-between align-items-center">
          <h3 class="card-title m-0">Parties Type List</h3>
          <div>
            <a href="{{ url('admin/parties-type/add') }}" class="btn btn-primary">Add New Parties</a>
            <a href="{{ url('admin/parties-type/pdf_create') }}" class="btn btn-success">PDF Generator</a>
          </div>
        </div>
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
                <input type="text" name="parties_type_name" value="{{ Request()->parties_type_name }}" class="form-control" placeholder="parties_type_name">
              </div>
    
              <div style="clear: both;"></div>
              <br>
              <div class="col-md-12">
                <button class="btn btn-primary" type="submit">Search</button>
                <a href="{{ url('admin/parties-type') }}" class="btn btn-success">Reset</a>
              </div>
            </div>
          </div>
        </form>
      </div>
    
      <!-- /.card-header -->
      <div class="card-body p-0">
        <table class="table">
          <thead>
            <tr>
              <th style="width: 10%">Id</th>
              <th style="width: 30%">Parties Type Name</th>
              <th style="width: 15%">Created Date</th>
              <th style="width: 15%">Updated Date</th>
              {{-- <th>Progress</th> --}}
              <th style="width: 30%">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($getRecord as $value)
              <tr class="align-middle">
                <td>{{ $value->id }}</td>
                <td>{{ $value->parties_type_name }}</td>
                <td>{{ date('d:m:Y h:m A', strtotime($value->created_at) )  }}</td>
                <td>{{date('d:m:Y h:m A',strtotime( $value->updated_at)) }}</td>
                <td>
                  <a href="{{ url('admin/parties-type/pdf_single/'. $value->id) }}" class="btn btn-success"><i class="bi bi-file-pdf-fill"></i></a>
                  <a href="{{ url('admin/parties-type/edit/'. $value->id) }}" class="btn btn-info"><i class="bi bi-pencil-square"></i></a>
                  <a href="{{ url('admin/parties-type/delete/'.$value->id) }}" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this item?');"><i class="bi bi-trash"></i></a>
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