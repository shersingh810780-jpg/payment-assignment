<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{

public function register(Request $request)
{

$request->validate([
'name'=>'required',
'email'=>'required|email|unique:users',
'mobile'=>'required',
'country'=>'required',
'password'=>'required|min:6'
]);

$user = User::create([
'name'=>$request->name,
'email'=>$request->email,
'mobile'=>$request->mobile,
'country'=>$request->country,
'password'=>Hash::make($request->password)
]);

$token = $user->createToken('api')->plainTextToken;

// return response()->json([
// 'user'=>$user,
// 'token'=>$token
// ]);
return redirect('login');

}

public function login(Request $request)
{
$user = User::where('email',$request->email)->first();

if(!$user || !Hash::check($request->password,$user->password))
{
return back()->with('error','Invalid Login');
}

Auth::login($user);   // SESSION LOGIN

return redirect('/dashboard');

}

public function logout(Request $request)
{

$request->user()->tokens()->delete();



return redirect('/login');

}

public function updateDate(string $id){
$user = User::find($id);
return view('profileUp', compact('user'));
}


public function updateProfile(Request $request)
{

$user = Auth::user();

$user->update([
'name'=>$request->name,
'email'=>$request->email,
'mobile'=>$request->mobile,
'country'=>$request->country
]);

return redirect('/dashboard')->with('success','Data Update Successfully');

}
public function profileup(){
   return view('profileUp');
}


public function loginView(){
   return view('login');
}

public function dashboard(){
   return view('dashboard');
}


// forget Password

public function resetPassword()
{
   return view('reset-password');
}

public function resetPasswordPost(Request $request)
{
   $request->validate([
      'password' => 'required|min:8|confirmed'
   ]);

   $user = auth()->user();
   $user->password = Hash::make($request->password);
   $user->save();

   return redirect('/dashboard')->with('success','Password Update Successfully');
}

}