<?php

namespace App\Http\Controllers;

use App\Models\GstBills;
use App\Models\PartiesType;
use Illuminate\Http\Request;

class GstBillsController extends Controller
{
    public function gst_bills( Request $request){
        $data['getRecord'] = GstBills::getRecordAll($request);
        return view('backend.layout-dashboard.gst-bills.list',$data);
    }

    public function gst_bills_add(){
        $data['getPartiesType'] = PartiesType::get();
        return view('backend.layout-dashboard.gst-bills.add',$data);
    }

    public function gst_bills_store(Request $request){
        // dd($request->all());
        $request->validate([
            'parties_type_id'   => 'required',
            'invoice_date'      => 'required|date',
            'invoice_no'        => 'required|string|max:50',
            'item_description'  => 'required|string',
            'total_amount'      => 'required|numeric|min:0',
            'cgst_rate'         => 'required|numeric|min:0',
            'sgst_rate'         => 'required|numeric|min:0',
            'igst_rate'         => 'required|numeric|min:0',
            'cgst_amount'       => 'required|numeric|min:0',
            'sgst_amount'       => 'required|numeric|min:0',
            'igst_amount'       => 'required|numeric|min:0',
            'tax_amount'        => 'required|numeric|min:0',
            'net_amount'        => 'required|numeric|min:0',
            'declaration'       => 'required|string',

        ]);

        try {
            $gstBills = new GstBills;

            $gstBills->parties_type_id = trim($request->parties_type_id);
            $gstBills->invoice_date = trim($request->invoice_date);
            $gstBills->invoice_no = trim($request->invoice_no);
            $gstBills->item_description = trim($request->item_description);
            $gstBills->total_amount = trim($request->total_amount);
            $gstBills->cgst_rate = trim($request->cgst_rate);
            $gstBills->sgst_rate = trim($request->sgst_rate);
            $gstBills->igst_rate = trim($request->igst_rate);
            $gstBills->cgst_amount = trim($request->cgst_amount);
            $gstBills->sgst_amount = trim($request->sgst_amount);
            $gstBills->igst_amount = trim($request->igst_amount);
            $gstBills->tax_amount = trim($request->tax_amount);
            $gstBills->net_amount = trim($request->net_amount);
            $gstBills->declaration = trim($request->declaration);

            $gstBills->save();

            return redirect('admin/gst_bills')->with('success','Gst Bills Create Successfully');
        } catch (\Exception $e) {
            return back()->with('error','find some error:' .$e->getMessage());
        }
    }

    public function gst_bills_edit($id){
        // dd($id);
        $data['getRecord'] = GstBills::singleGetRecord($id);
        $data['getPartiesType'] = PartiesType::get();
        return view('backend.layout-dashboard.gst-bills.edit',$data);
    }

    public function gst_bills_update(Request $request, $id){
        // dd($request->all());

        $request->validate([
            'parties_type_id'   => 'required',
            'invoice_date'      => 'required|date',
            'invoice_no'        => 'required|string|max:50',
            'item_description'  => 'required|string',
            'total_amount'      => 'required|numeric|min:0',
            'cgst_rate'         => 'required|numeric|min:0',
            'sgst_rate'         => 'required|numeric|min:0',
            'igst_rate'         => 'required|numeric|min:0',
            'cgst_amount'       => 'required|numeric|min:0',
            'sgst_amount'       => 'required|numeric|min:0',
            'igst_amount'       => 'required|numeric|min:0',
            'tax_amount'        => 'required|numeric|min:0',
            'net_amount'        => 'required|numeric|min:0',
            'declaration'       => 'required|string',

        ]);

        try {
            $gstBills = GstBills::singleGetRecord($id);

            $gstBills->parties_type_id = trim($request->parties_type_id);
            $gstBills->invoice_date = trim($request->invoice_date);
            $gstBills->invoice_no = trim($request->invoice_no);
            $gstBills->item_description = trim($request->item_description);
            $gstBills->total_amount = trim($request->total_amount);
            $gstBills->cgst_rate = trim($request->cgst_rate);
            $gstBills->sgst_rate = trim($request->sgst_rate);
            $gstBills->igst_rate = trim($request->igst_rate);
            $gstBills->cgst_amount = trim($request->cgst_amount);
            $gstBills->sgst_amount = trim($request->sgst_amount);
            $gstBills->igst_amount = trim($request->igst_amount);
            $gstBills->tax_amount = trim($request->tax_amount);
            $gstBills->net_amount = trim($request->net_amount);
            $gstBills->declaration = trim($request->declaration);

            $gstBills->save();

            return redirect('admin/gst_bills')->with('success','Gst Bills Update Successfully');
        } catch (\Exception $e) {
            return back()->with('error','find some error:' .$e->getMessage());
        }
    }

    public function gst_bills_delete($id){
        $gstBills = GstBills::singleGetRecord($id);

        $gstBills->delete();

        return redirect('admin/gst_bills')->with('success','gst bills delete successfully');
    }

    public function gst_bills_view($id){
        $data['getRecord'] = GstBills::singleGetRecord($id);
        return view('backend.layout-dashboard.gst-bills.view',$data);
    }
}
