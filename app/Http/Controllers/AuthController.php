<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Str;

class AuthController extends Controller
{
    public function login(){
        $data['meta_title'] = 'login';
        return view('backend.auth.login', $data);
    }


    public function register(){
        $data['meta_title'] = 'register';
        return view('backend.auth.register', $data);
    }

    public function forgot_password(){
        $data['meta_title'] = 'forget password';
        return view('backend.auth.forgot_password', $data);
    }

    public function logout(){
        Auth::logout();
        return redirect('/');
    }

    public function register_post(Request $request){
        // dd($request->all());
        $request->validate([
            'name'=> 'required',
            'email' => 'email|required|unique:users',
            'password' => 'required|min:5'
        ]);

        
        try {
            $user = new User();
            $user->name = trim($request->name);
            $user->email = trim($request->email);
            $user->password = bcrypt($request->password);
            $user->remember_token = Str::random(40);
            $user->save();
    
            return redirect('/')->with( 'success','Registration Successfully');
            
        } catch (\Exception $e) {
            return back()->with('error','find some error: '. $e->getMessage());
        }
    }

    public function login_post(Request $request){
        // dd($request->all());

        try {
            if (Auth::attempt(['email'=> $request->email, 'password'=> $request->password])) {
                // echo "successfully logged in";

                if (Auth::user()->is_role ==1) {
                    return redirect()->intended('admin/dashboard')->with('success','login successfull');
                } else {
                    return redirect('/')->with('error','admin not available');
                }
                

            } else {
                return redirect()->back()->with('error', 'Please enter the correct emails and password');
            }
           
        } catch (\Exception $e) {
            return back()->with('error','find some problem: ', $e->getMessage());
        }
        
    }
}
