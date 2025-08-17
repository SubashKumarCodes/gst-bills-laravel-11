<?php

namespace App\Http\Controllers;

use Request;
use App\Models\Parties;
use App\Models\PartiesType;
use PDF;
use Str;

class PartiesController extends Controller
{
    public function parties_type_list(Request $request){

        $data['getRecord'] = PartiesType::getRecordAll($request);
        return view('backend.layout-dashboard.parties-type.list',$data);
    }

    public function parties_type_pdf_create(){
        $getRecordAll = PartiesType::get();
        $data = [
            'title' => 'welcome to my gst bills website',
            'date' => date('m/d/Y'),
            'parties' => $getRecordAll
        ];

        $pdf = PDF::loadView('backend.layout-dashboard.parties-type.PartiesTypePDF',$data);
        return $pdf->download('gstbills.pdf');
    }

    public function parties_type_pdf_single($id){
        $getSingleRecord = PartiesType::findOrFail($id);

        $data =[
            'singlePdf' => $getSingleRecord,
            'date' => date('d/m/Y'),
            
        ];

        $pdf = PDF::loadView('backend.layout-dashboard.parties-type.PartiesTypeSinglePDF',$data);
        return $pdf->download('GstBillsPartiesType_'.$getSingleRecord->id.'.pdf');
    }

    public function parties_type_add(){
        return view ('backend.layout-dashboard.parties-type.add');
    }

    public function parties_type_edit($id){
        
        // $data['getRecord'] = PartiesType::find($id);
        $data['getRecord'] = PartiesType::singleGetRecord($id);
        return view('backend.layout-dashboard.parties-type.edit',$data);
    }

    public function parties_type_delete($id){
        $data = PartiesType::singleGetRecord($id);
        $data->delete();

        return redirect()->to('admin/parties-type')->with('success','parties type delete successfully');


    }

    public function parties_type_store(Request $request){
        $request->validate([
            'parties_type_name'=>'required|unique:partiestype,parties_type_name'
        ]);
        
        try {
            $parties = new PartiesType();
            $parties->parties_type_name = trim($request->parties_type_name);
            $parties->save();

            return redirect()->to('admin/parties-type')->with('success','Parties type add successfully');
        } catch (\Exception $e) {
            return back()->with('error','find some error:'.$e->getMessage());
        }
    }

    public function parties_type_update(Request $request,$id){
        // dd($request->all());

        $request->validate([
            'parties_type_name' => "required|unique:partiestype,parties_type_name,$id"
        ]);
        
        try {
            $parties = PartiesType::singleGetRecord($id);

            $parties->parties_type_name = trim($request->parties_type_name);
            $parties->save();

            return redirect()->to('admin/parties-type')->with('success','Parties type update successfully');
        } catch (\Exception $e) {
            return back()->with('error','find some error:'.$e->getMessage());
        }
    }


    public function parties(Request $request){

        $data['getRecord'] = Parties::getRecordAll($request);
        return view('backend.layout-dashboard.parties.list',$data);
    }

    public function parties_pdf_create(){
        // $getRecordAll = Parties::get();

        $getRecordAll = Parties::select('parties.*','partiestype.parties_type_name')
        ->join('partiestype','partiestype.id','=','parties.parties_type_id')
        ->get();

        $data = [
            'date' => date('d/m/Y'),
            'parties' => $getRecordAll
        ];

        $pdf = PDF::loadView('backend.layout-dashboard.parties.PartiesPDF',$data);
        $randomStr = Str::random(5);
        return $pdf->download('gstBills-parties-'.$randomStr.'.pdf');
    }

    public function parties_pdf_single($id){
        $getSingleParties = Parties::select('parties.*','partiestype.parties_type_name')
                ->join('partiestype','partiestype.id','=','parties.parties_type_id')
                ->where('parties.id',$id)
                ->first();

        if(!$getSingleParties){
            abort(404,'parties not found.');
        }

        $data = [
            'date' => date('d/m/Y'),
            'singleParties' => $getSingleParties
        ];

        $pdf = PDF::loadView('backend.layout-dashboard.parties.PartiesPDFSingle',$data);
        $filename = 'gstBills-singleParties'.Str::random(5).'.pdf';
        return $pdf->download($filename);
    }

    public function parties_add(){
        $data['getPartiesType'] = PartiesType::get();
        return view('backend.layout-dashboard.parties.add',$data);
    }

    public function parties_store(Request $request){
        // dd($request->all());

        $request->validate([
            'parties_type_id'        => 'required',
            'full_name'              => 'required|string|max:255',
            'phone_no'               => 'nullable|string|max:20', 
            'address'                => 'nullable|string|max:500',
            'account_holder_name'    => 'nullable|string|max:255',
            'account_no'             => 'nullable|string|max:50',
            'bank_name'              => 'nullable|string|max:255',
            'ifsc_code'              => 'nullable|string|max:20',
            'branch_address'         => 'nullable|string|max:255',
        ]);
        

        try {

            $parties = new Parties();

            $parties->parties_type_id=trim($request->parties_type_id);
            $parties->full_name=trim($request->full_name);
            $parties->phone_no=trim($request->phone_no);
            $parties->address=trim($request->address);
            $parties->account_holder_name=trim($request->account_holder_name);
            $parties->account_no=trim($request->account_no);
            $parties->bank_name=trim($request->bank_name);
            $parties->ifsc_code=trim($request->ifsc_code);
            $parties->branch_address=trim($request->branch_address);
            $parties->save();

            return redirect('admin/parties')->with('success','parties create successfully');
        } catch (\Exception $e) {
            return back()->with('error','find some error: '.$e->getMessage());
        }
    }

    public function parties_edit($id){
        $data['getRecord'] = Parties::singleGetRecord($id);
        $data['getPartiesType'] = PartiesType::get();
        return view('backend.layout-dashboard.parties.edit',$data);
    }

    public function parties_update($id,Request $request){
        // dd($id);

        $request->validate([
            'parties_type_id'        => 'required',
            'full_name'              => 'required|string|max:255',
            'phone_no'               => 'nullable|string|max:20', 
            'address'                => 'nullable|string|max:500',
            'account_holder_name'    => 'nullable|string|max:255',
            'account_no'             => 'nullable|string|max:50',
            'bank_name'              => 'nullable|string|max:255',
            'ifsc_code'              => 'nullable|string|max:20',
            'branch_address'         => 'nullable|string|max:255',
        ]);
        

        try {

            $parties = Parties::singleGetRecord($id);

            $parties->parties_type_id=trim($request->parties_type_id);
            $parties->full_name=trim($request->full_name);
            $parties->phone_no=trim($request->phone_no);
            $parties->address=trim($request->address);
            $parties->account_holder_name=trim($request->account_holder_name);
            $parties->account_no=trim($request->account_no);
            $parties->bank_name=trim($request->bank_name);
            $parties->ifsc_code=trim($request->ifsc_code);
            $parties->branch_address=trim($request->branch_address);
            $parties->save();

            return redirect('admin/parties')->with('success','parties edit successfully');
        } catch (\Exception $e) {
            return back()->with('error','find some error: '.$e->getMessage());
        }
    }

    public function parties_delete($id){
        $parties = Parties::singleGetRecord($id);
        $parties->delete();

        return redirect('admin/parties')->with('success','parties delete successfully');
    }

    public function parties_view($id){
        $data['getRecord'] = Parties::singleGetRecord($id);
        return view('backend.layout-dashboard.parties.view',$data);
    }
}
