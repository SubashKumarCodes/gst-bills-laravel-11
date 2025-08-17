@extends('backend.layout-dashboard.inc.app')

@section('content')
     
<section class="container">
  <div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Parties Type Edit</h3></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Parties type edit</li>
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
          <div class="card-header"><div class="card-title">Parties type edit</div></div>
          <!--end::Header-->
          <!--begin::Form-->
          <form action="{{ url('admin/parties-type/edit/'.$getRecord->id) }}" method="post">
            @csrf
            <!--begin::Body-->
            <div class="card-body">
              <div class="row mb-3">
                <label for="parties_type_name" class="col-sm-3 col-form-label">Edit Parties Type Name</label>
                <div class="col-sm-9">
                  <input type="text" name="parties_type_name" class="form-control" id="parties_type_name" value="{{ $getRecord->parties_type_name }}"/>

                  @error('parties_type_name')
                      <span class="text-danger">{{ $message }}</span>
                  @enderror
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