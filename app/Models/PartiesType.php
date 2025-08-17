<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Request;

class PartiesType extends Model
{
    use HasFactory;

    protected $table = 'partiestype';

    static public function getRecordAll($request){
        $parties = self::select('partiestype.*');

        //search box start
        if(!empty(Request::get('id'))){
            $parties = $parties->where('partiestype.id','=', Request::get('id'));
        }

        if(!empty(Request::get('parties_type_name'))){
            $parties = $parties->where('partiestype.parties_type_name', 'like','%' .Request::get('parties_type_name'). '%');
        }

        //search box end
        
        $parties = $parties->paginate(1);
        return $parties;
    }

    static public function singleGetRecord($id){
        return self::find($id);
    }
}
