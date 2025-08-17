@extends('backend.layout-dashboard.inc.app')

@section('content')
     
<section class="container">
  <div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Gst Bills Add</h3></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Gst Bills add</li>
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
          <div class="card-header"><div class="card-title">Gst Bills add</div></div>
          <!--end::Header-->
          <!--begin::Form-->
          <form action="{{ url('admin/gst_bills/edit/'.$getRecord->id) }}" method="post">
            @csrf
            <!--begin::Body-->
            <div class="card-body">
              <div class="row mb-3">
                <label for="parties_type_id" class="col-sm-3 col-form-label">Parties Type Name</label>
                <div class="col-sm-9">
                  <select type="text" name="parties_type_id" class="form-control" id="parties_type_id">
                      <option value="">--select--</option>
                    @foreach ($getPartiesType as $partiesType)
                        <option {{ $getRecord->parties_type_id == $partiesType->id ? 'selected' : "" }} value="{{ $partiesType->id }}">{{ $partiesType->parties_type_name }}</option>
                        
                    @endforeach
                  </select>

                  @error('parties_type_id')
                      <span class="text-danger">{{ $message }}</span>
                  @enderror
                </div>
              </div>

              <div class="row mb-3">
                <label for="invoice_date" class="col-sm-3 col-form-label">Invoice Date</label>
                <div class="col-sm-9">
                  <input type="date" name="invoice_date" class="form-control" id="invoice_date" value="{{ $getRecord->invoice_date }}"/>

                  @error('invoice_date')
                      <span class="text-danger">{{ $message }}</span>
                  @enderror
                </div>
              </div>


              <div class="row mb-3">
                <label for="invoice_no" class="col-sm-3 col-form-label">Invoice No</label>
                <div class="col-sm-9">
                  <input type="text" name="invoice_no" class="form-control" id="invoice_no" value="{{ $getRecord->invoice_no }}"/>

                  @error('invoice_no')
                      <span class="text-danger">{{ $message }}</span>
                  @enderror
                </div>
              </div>


              <div class="row mb-3">
                <label for="item_description" class="col-sm-3 col-form-label">Item Description</label>
                <div class="col-sm-9">
                  <textarea name="item_description" class="form-control" id="item_description">{{ $getRecord->item_description }}</textarea>

                  @error('item_description')
                      <span class="text-danger">{{ $message }}</span>
                  @enderror
                </div>
              </div>

              <div class="row mb-3">
                <label for="total_amount" class="col-sm-3 col-form-label">Total Amount</label>
                <div class="col-sm-9">
                  <input type="number" name="total_amount" class="form-control" id="total_amount" value="{{ $getRecord->total_amount }}"/>

                  @error('total_amount')
                      <span class="text-danger">{{ $message }}</span>
                  @enderror
                </div>
              </div>


              <div class="row mb-3">
                <label for="cgst_rate" class="col-sm-3 col-form-label">CGST Rate</label>
                <div class="col-sm-9">
                  <input type="number" name="cgst_rate" class="form-control" id="cgst_rate" value="{{ $getRecord->cgst_rate }}"/>

                  @error('cgst_rate')
                      <span class="text-danger">{{ $message }}</span>
                  @enderror
                </div>
              </div>


              <div class="row mb-3">
                <label for="sgst_rate" class="col-sm-3 col-form-label">SGST Rate</label>
                <div class="col-sm-9">
                  <input type="number" name="sgst_rate" class="form-control" id="sgst_rate" value="{{ $getRecord->sgst_rate }}"/>

                  @error('sgst_rate')
                      <span class="text-danger">{{ $message }}</span>
                  @enderror
                </div>
              </div>


              <div class="row mb-3">
                <label for="igst_rate" class="col-sm-3 col-form-label">IGST Rate</label>
                <div class="col-sm-9">
                  <input type="number" name="igst_rate" class="form-control" id="igst_rate" value="{{ $getRecord->igst_rate }}"/>

                  @error('igst_rate')
                      <span class="text-danger">{{ $message }}</span>
                  @enderror
                </div>
              </div>

              <div class="row mb-3">
                <label for="cgst_amount" class="col-sm-3 col-form-label">CGST Amount</label>
                <div class="col-sm-9">
                  <input type="number" name="cgst_amount" class="form-control" id="cgst_amount" value="{{ $getRecord->cgst_amount }}"/>

                  @error('cgst_amount')
                      <span class="text-danger">{{ $message }}</span>
                  @enderror
                </div>
              </div>

              <div class="row mb-3">
                <label for="sgst_amount" class="col-sm-3 col-form-label">SGST Amount</label>
                <div class="col-sm-9">
                  <input type="number" name="sgst_amount" class="form-control" id="sgst_amount" value="{{ $getRecord->sgst_amount }}"/>

                  @error('sgst_amount')
                      <span class="text-danger">{{ $message }}</span>
                  @enderror
                </div>
              </div>

              <div class="row mb-3">
                <label for="igst_amount" class="col-sm-3 col-form-label">IGST Amount</label>
                <div class="col-sm-9">
                  <input type="number" name="igst_amount" class="form-control" id="igst_amount" value="{{ $getRecord->igst_amount }}"/>

                  @error('igst_amount')
                      <span class="text-danger">{{ $message }}</span>
                  @enderror
                </div>
              </div>


              <div class="row mb-3">
                <label for="tax_amount" class="col-sm-3 col-form-label">Tax Amount</label>
                <div class="col-sm-9">
                  <input type="number" name="tax_amount" class="form-control" id="tax_amount" value="{{ $getRecord->tax_amount }}"/>

                  @error('tax_amount')
                      <span class="text-danger">{{ $message }}</span>
                  @enderror
                </div>
              </div>


              <div class="row mb-3">
                <label for="net_amount" class="col-sm-3 col-form-label">Net Amount</label>
                <div class="col-sm-9">
                  <input type="number" name="net_amount" class="form-control" id="net_amount" value="{{ $getRecord->net_amount }}"/>

                  @error('net_amount')
                      <span class="text-danger">{{ $message }}</span>
                  @enderror
                </div>
              </div>

              <div class="row mb-3">
                <label for="declaration" class="col-sm-3 col-form-label">Declaration</label>
                <div class="col-sm-9">
                  <textarea name="declaration" class="form-control" id="declaration">{{ $getRecord->declaration }}</textarea>

                  @error('declaration')
                      <span class="text-danger">{{ $message }}</span>
                  @enderror
                </div>
              </div>
                            
            </div>
            <!--end::Body-->
            <!--begin::Footer-->
            <div class="card-footer">
              <button class="btn btn-warning">Submit</button>
              <a href="{{ url('admin/gst_bills') }}" class="btn btn-info float-end">Cancel</a>
            </div>
            <!--end::Footer-->
          </form>
          <!--end::Form-->
        </div>
        <!--end::Horizontal Form-->
</section>
@endsection