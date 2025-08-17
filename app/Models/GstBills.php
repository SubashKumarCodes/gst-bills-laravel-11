<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Request;

use function Laravel\Prompts\select;

class GstBills extends Model
{
    use HasFactory;

    protected $table = 'gst_bills';

    static public function getRecordAll($request){
        $gstBills = GstBills::select('gst_bills.*','partiestype.parties_type_name');
        $gstBills = $gstBills->join('partiestype','partiestype.id','gst_bills.parties_type_id');

        //search box start
        if(!empty(Request()->id)){
            $gstBills = $gstBills->where('gst_bills.id','=',Request()->get('id'));
        }

        if(!empty(Request()->parties_type_name)){
            $gstBills = $gstBills->where('partiestype.parties_type_name','like','%'.Request()->get('parties_type_name').'%');
        }

        if(!empty(Request()->invoice_date)){
            $gstBills = $gstBills->where('gst_bills.invoice_date','like','%'.Request()->get('invoice_date').'%');
        }

        if(!empty(Request()->invoice_no)){
            $gstBills = $gstBills->where('gst_bills.invoice_no','like','%'.Request()->get('invoice_no').'%');
        }

        if(!empty(Request()->total_amount)){
            $gstBills = $gstBills->where('gst_bills.total_amount','like','%'.Request()->get('total_amount').'%');
        }
        //search box end

        $gstBills = $gstBills->paginate(2);
        return $gstBills;
    }

    static public function singleGetRecord($id){
        return self::findOrFail($id);
    }

    public function get_parties_type_name(){
        return $this->belongsTo(PartiesType::class,'parties_type_id');
    }
}
