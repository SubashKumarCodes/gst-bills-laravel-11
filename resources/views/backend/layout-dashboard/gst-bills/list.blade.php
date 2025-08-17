@extends('backend.layout-dashboard.inc.app')

@section('content')
<section class="container">
  <div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Gst Bills</h3></div>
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
            <input type="text" name="parties_type_name" value="{{ Request()->parties_type_name }}" class="form-control" placeholder="parties_type_name">
          </div>

          <div class="form-froup col-md-3">
            <label >Invoice Date</label>
           <input type="date" value="{{ Request()->invoice_date }}" class="form-control" name="invoice_date" placeholder="invoice date">
          </div>

          <div class="form-froup col-md-3">
            <label >Invoice No</label>
            <input type="text" name="invoice_no" value="{{ Request()->invoice_no }}" class="form-control" placeholder="invoice no">
          </div>


          <div class="form-froup col-md-3">
            <label >Total Amount</label>
            <input type="number" name="total_amount" value="{{ Request()->total_amount }}" class="form-control" placeholder="total amount">
          </div>

          <div style="clear: both;"></div>
          <br>
          <div class="col-md-12">
            <button class="btn btn-primary" type="submit">Search</button>
            <a href="{{ url('admin/gst_bills') }}" class="btn btn-success">Reset</a>
          </div>
        </div>
      </div>
    </form>
  </div>
    <div class="card mb-4">
      <div class="card-header">
        @include('backend.message')
        <div class="d-flex justify-content-between align-items-center">
          <h3 class="card-title m-0">Gst Bills List</h3>
          <a href="{{ url('admin/gst_bills/add') }}" class="btn btn-primary">Add New Gst Bills</a>
        </div>
      </div>
      
    
      <!-- /.card-header -->
      <div class="card-body p-0 table-responsive">
        <table class="table ">
          <thead>
            <tr>
              <th style="width: 5%">Id</th>
              <th style="width: 20%">Parties Type Name</th>
              <th style="width: 15%">Invoice Date</th>
              <th style="width: 10%">Invoice No</th>
              {{-- <th style="width: 5%">Item Description</th> --}}
              <th style="width: 15%">Total Amount</th>
              {{-- <th style="width: 5%">Cgst Rate</th>
              <th style="width: 5%">Sgst Rate</th>
              <th style="width: 5%">Igst Rate</th>
              <th style="width: 5%">Cgst Amount</th>
              <th style="width: 5%">Sgst Amount</th>              
              <th style="width: 5%">Igst Amount</th>               --}}
              <th style="width: 5%">Tax Amount</th>              
              <th style="width: 10%">Net Amount</th>              
              {{-- <th style="width: 5%">Declaration</th>               --}}
              <th style="width: 30%">Actions</th>
            </tr>
          </thead>
          <tbody>
            @php
              $totalAmount = 0;
            @endphp

            @forelse ($getRecord as $value)

          @php
            $totalAmount = $totalAmount + $value->total_amount
          @endphp
              <tr class="align-middle">
                <td>{{ $value->id }}</td>
                <td>{{ $value->parties_type_name }}</td>
                <td>{{ $value->invoice_date }}</td>
                <td>{{ $value->invoice_no }}</td>
                {{-- <td>{{ $value->item_description }}</td> --}}
                <td>Rs. {{ $value->total_amount }}</td>
                {{-- <td>{{ $value->cgst_rate }}</td>
                <td>{{ $value->sgst_rate }}</td>
                <td>{{ $value->igst_rate }}</td>
                <td>{{ $value->cgst_amount }}</td>
                <td>{{ $value->sgst_amount }}</td>
                <td>{{ $value->igst_amount }}</td> --}}
                <td>{{ $value->tax_amount }}</td>
                <td>{{ $value->net_amount }}</td>
                {{-- <td>{{ $value->declaration }}</td> --}}
                
                <td>
                  <a href="{{ url('admin/gst_bills/view/'. $value->id) }}" class="btn btn-secondary"><i class="bi bi-eye-fill"></i></a>
                  <a href="{{ url('admin/gst_bills/edit/'. $value->id) }}" class="btn btn-info "><i class="bi bi-pencil-square"></i></a>
                  <a href="{{ url('admin/gst_bills/delete/'.$value->id) }}" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this item?');"><i class="bi bi-trash"></i></a>
                </td>
                
              </tr>
              @empty

              <tr>
                <td colspan="100%">No Record Found.</td>
              </tr>
            @endforelse

            @if (!empty($totalAmount))
              <tr>
                <th colspan="4">Total (Rs)</th>
                <td>Rs.{{ number_format($totalAmount, 2) }}</td>
                <th colspan="3"></th>
              </tr>
            @endif
          </tbody>
        </table>
      </div>
      <!-- /.card-body -->
      {!!  $getRecord->appends(Illuminate\Support\Facades\Request::except('page'))->links() !!}
    </div>
</section>
@endsection