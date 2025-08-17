<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Request;

class Parties extends Model
{
    use HasFactory;

    protected $table = 'parties';

    static public function getRecordAll($request){
        $parties = self::select('parties.*','partiestype.parties_type_name');
        $parties = $parties->join('partiestype','partiestype.id','parties.parties_type_id');

                //search box start
                if(!empty(Request::get('id'))){
                    $parties = $parties->where('parties.id','=', Request::get('id'));
                }
        
                if(!empty(Request::get('parties_type_name'))){
                    $parties = $parties->where('partiestype.parties_type_name', 'like','%' .Request::get('parties_type_name'). '%');
                }

                if(!empty(Request::get('full_name'))){
                    $parties = $parties->where('parties.full_name', 'like','%' .Request::get('full_name'). '%');
                }

                if(!empty(Request::get('phone_no'))){
                    $parties = $parties->where('parties.phone_no', 'like','%' .Request::get('phone_no'). '%');
                }
        
                //search box end

        $parties = $parties->paginate(1);
        return $parties;
    }

    static public function singleGetRecord($id){
        return self::find($id);
    }
    // static public function getRecordAll(){
    //     $parties = self::select('parties.*');

    //     $parties = $parties->paginate(1);
    //     return $parties;
    // }
}
