@extends('backend.layout-dashboard.inc.app')

@section('content')
     
<section class="container">
  <div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Parties Edit</h3></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Parties Edit</li>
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
            @include('backend.message')
            <div class="card-title">Parties edit</div>
        </div>
          <!--end::Header-->
          <!--begin::Form-->
          <form action="{{ url('admin/parties/edit/'.$getRecord->id) }}" method="post">
            @csrf
            <!--begin::Body-->
            <div class="card-body ">
              <div class="row mb-3">
                <label for="parties_type_id" class="col-sm-3 col-form-label">parties_type_name</label>
                <div class="col-sm-9">
                  <select type="text" name="parties_type_id" class="form-control" id="parties_type_id">
                    <option value="">--Select Parties Type Name--</option>
                    @foreach ($getPartiesType as $partiesType)
                        <option {{ ($getRecord->parties_type_id == $partiesType->id) ? 'selected' : '' }} value="{{ $partiesType->id }}">{{ $partiesType->parties_type_name }}</option>
                    @endforeach
                  </select>

                  @error('parties_type_id')
                      <span class="text-danger">{{ $message }}</span>
                  @enderror
                </div>
              </div>

              <div class="row mb-3">
                <label for="full_name" class="col-sm-3 col-form-label">Full Name</label>
                <div class="col-sm-9">
                  <input type="text" name="full_name" class="form-control" id="full_name" value="{{ $getRecord->full_name }}"/>

                  @error('full_name')
                      <span class="text-danger">{{ $message }}</span>
                  @enderror
                </div>
              </div>

              <div class="row mb-3">
                <label for="phone_no" class="col-sm-3 col-form-label">Phone No</label>
                <div class="col-sm-9">
                  <input type="text" name="phone_no" class="form-control" id="phone_no" value="{{ $getRecord->phone_no }}"/>

                  @error('phone_no')
                      <span class="text-danger">{{ $message }}</span>
                  @enderror
                </div>
              </div>
              
              <div class="row mb-3">
                <label for="address" class="col-sm-3 col-form-label">Address</label>
                <div class="col-sm-9">
                  <input type="text" name="address" class="form-control" id="address" value="{{ $getRecord->address }}"/>

                  @error('address')
                      <span class="text-danger">{{ $message }}</span>
                  @enderror
                </div>
              </div>

              <div class="row mb-3">
                <label for="account_holder_name" class="col-sm-3 col-form-label">Account Holder Name</label>
                <div class="col-sm-9">
                  <input type="text" name="account_holder_name" class="form-control" id="account_holder_name" value="{{ $getRecord->account_holder_name }}"/>

                  @error('account_holder_name')
                      <span class="text-danger">{{ $message }}</span>
                  @enderror
                </div>
              </div>

              <div class="row mb-3">
                <label for="account_no" class="col-sm-3 col-form-label">Account No</label>
                <div class="col-sm-9">
                  <input type="text" name="account_no" class="form-control" id="account_no" value="{{ $getRecord->account_no }}"/>

                  @error('account_no')
                      <span class="text-danger">{{ $message }}</span>
                  @enderror
                </div>
              </div>

              <div class="row mb-3">
                <label for="bank_name" class="col-sm-3 col-form-label">Bank Name</label>
                <div class="col-sm-9">
                  <input type="text" name="bank_name" class="form-control" id="bank_name" value="{{ $getRecord->bank_name }}"/>

                  @error('bank_name')
                      <span class="text-danger">{{ $message }}</span>
                  @enderror
                </div>
              </div>

              <div class="row mb-3">
                <label for="ifsc_code" class="col-sm-3 col-form-label">Ifsc Code</label>
                <div class="col-sm-9">
                  <input type="text" name="ifsc_code" class="form-control" id="ifsc_code" value="{{ $getRecord->ifsc_code }}"/>

                  @error('ifsc_code')
                      <span class="text-danger">{{ $message }}</span>
                  @enderror
                </div>
              </div>

              <div class="row mb-3">
                <label for="branch_address" class="col-sm-3 col-form-label">Branch Address</label>
                <div class="col-sm-9">
                  <input type="text" name="branch_address" class="form-control" id="branch_address" value="{{ $getRecord->branch_address }}"/>

                  @error('branch_address')
                      <span class="text-danger">{{ $message }}</span>
                  @enderror
                </div>
              </div>
                            
            </div>
            <!--end::Body-->
            <!--begin::Footer-->
            <div class="card-footer">
              <button class="btn btn-warning">Submit</button>
              <a href="{{ url('admin/parties') }}" class="btn btn-info float-end">Cancel</a>
            </div>
            <!--end::Footer-->
          </form>
          <!--end::Form-->
        </div>
        <!--end::Horizontal Form-->
</section>
@endsection