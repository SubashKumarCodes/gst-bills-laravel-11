@extends('backend.layout-dashboard.inc.app')

@section('content')
     
<section class="container">
  <div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Gst Bills View</h3></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Gst Bills View</li>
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
          <div class="card-header"><div class="card-title">Parties View</div></div>
          <!--end::Header-->
          <!--begin::Form-->
          <form >
            
            <!--begin::Body-->
            <div class="card-body">
              <div class="row mb-3">
                    <label for="id" class="col-sm-3 col-form-label">Id :</label>
                    <div class="col-sm-9">
                        {{ $getRecord->id }}
                    </div>
             </div>
              
             <div class="row mb-3">
                <label for="parties_type_id" class="col-sm-3 col-form-label">Parties Type Name :</label>
                <div class="col-sm-9">
                    {{ $getRecord->parties_type_name }}
                </div>
              </div>

              <div class="row mb-3">
                <label for="invoice_date" class="col-sm-3 col-form-label">Invoice Date :</label>
                <div class="col-sm-9">
                  {{ $getRecord->full_name }}
                </div>
              </div>


              <div class="row mb-3">
                <label for="invoice_no" class="col-sm-3 col-form-label">Invoice No :</label>
                <div class="col-sm-9">
                    {{ $getRecord->phone_no }}
                </div>
              </div>


              <div class="row mb-3">
                <label for="item_description" class="col-sm-3 col-form-label">Item Description :</label>
                <div class="col-sm-9">
                    {{ $getRecord->address }}
                </div>
              </div>

              <div class="row mb-3">
                <label for="total_amount" class="col-sm-3 col-form-label">Total Amount :</label>
                <div class="col-sm-9">
                    Rs. {{ $getRecord->account_holder_name }}
                </div>
              </div>


              <div class="row mb-3">
                <label for="cgst_rate" class="col-sm-3 col-form-label">CGST Rate :</label>
                <div class="col-sm-9">
                    {{ $getRecord->account_no }}
                </div>
              </div>


              <div class="row mb-3">
                <label for="sgst_rate" class="col-sm-3 col-form-label">SGST Rate :</label>
                <div class="col-sm-9">
                    {{ $getRecord->bank_name }}
                </div>
              </div>


              <div class="row mb-3">
                <label for="igst_rate" class="col-sm-3 col-form-label">IGST Rate :</label>
                <div class="col-sm-9">
                    {{ $getRecord->ifsc_code }}
                </div>
              </div>

              <div class="row mb-3">
                <label for="cgst_amount" class="col-sm-3 col-form-label">CGST Amount :</label>
                <div class="col-sm-9">
                    {{ $getRecord->branch_address }}
                </div>
              </div>

              <div class="row mb-3">
                <label for="sgst_amount" class="col-sm-3 col-form-label">SGST Amount :</label>
                <div class="col-sm-9">
                    {{ \Carbon\Carbon::parse($getRecord->created_at)->format('d-m-Y h:i A') }}
                </div>
              </div>

              <div class="row mb-3">
                <label for="igst_amount" class="col-sm-3 col-form-label">IGST Amount :</label>
                <div class="col-sm-9">
                    {{ \Carbon\Carbon::parse($getRecord->updated_at)->format('d-m-Y h:i A') }}
                </div>
              </div>
                            
            </div>
            <!--end::Body-->
            <!--begin::Footer-->
            <div class="card-footer">

              <a href="{{ url('admin/parties') }}" class="btn btn-info float-end">Back</a>
            </div>
            <!--end::Footer-->
          </form>
          <!--end::Form-->
        </div>
        <!--end::Horizontal Form-->
</section>
@endsection