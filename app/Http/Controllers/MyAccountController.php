<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Str;

class MyAccountController extends Controller
{
    public function my_account(Request $request){
        $data['getRecord'] = User::find(Auth::user()->id);
        return view('backend.layout-dashboard.my-account.update',$data);
    }

    public function my_account_update(Request $request){
        $user = request()->validate([
            'email' => 'required|unique:users,email,'.Auth::user()->id
        ]);

        try {
            $user = User::find(Auth::user()->id);
            $user->name = trim($request->name);
            $user->email = trim($request->email);
            if(!empty($request->password)){
                $user->password = bcrypt($request->password);
            }

            if(!empty($request->file('profile_img'))){
                if(!empty($user->profile_img) && file_exists('upload/'.$user->profile_img)){
                    unlink('upload/'.$user->profile_img);
                }

                $file = $request->file('profile_img');
                $randomStr = Str::random(30);
                $filename = $randomStr .'.'.$file->getClientOriginalExtension();
                $file->move('upload/',$filename);
                $user->profile_img = $filename;


                // $file = $request->file('profile_img');

                // $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME); // এক্সটেনশন ছাড়া নাম
                // $extension = $file->getClientOriginalExtension(); // jpg, png etc
                // $randomStr = Str::random(30); // ইউনিক র‍্যান্ডম স্ট্রিং
                
                // $filename = $originalName . '_' . $randomStr . '.' . $extension;
                
                // $file->move('upload/', $filename);
                
                // $user->profile_img = $filename;
                
            }

            $user->save();

            return redirect('admin/my_account')->with('success','My Account Successfully Updated');
        } catch (\Exception $e) {
            return redirect('admin/my_account')->with('error','find some error: '.$e->getMessage());
        }
    }
}
