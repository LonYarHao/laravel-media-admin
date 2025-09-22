<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    // to admin page
    public function index(){
        $id= Auth::user()->id;
        $user = User::select('id','name','email','phone','address','gender')
                          ->where('id',$id)
                          ->first();
        return view('admin.profile.index',compact('user'));
    }

    //update admin account
    public function updateAdminAccount(Request $request){
      $userData = $this->getUserInfo($request);
    //  dd($userData);
        $validator = $this->userValidationCheck($request);

            if ($validator->fails()) {
                return back()
                            ->withErrors($validator)
                            ->withInput();
            }
      User::where('id',Auth::user()->id)->update($userData);
      return back()->with(['updateSuccess'=>'admin account updated!']);
    }

    //get user info
    private function getUserInfo($request){
        return[
          'name' =>$request->name,
          'email' =>$request->email,
          'phone' =>$request->phone,
          'address' =>$request->address,
          'gender' =>$request->gender,
        ];
    }

    // to change password page
    public function directChangePassword(){
        return view('admin.profile.changePassword');
    }

    //change password
    public function changeNewPassword(Request $request){
       $validator = $this->passwordValidationCheck($request);
         if ($validator->fails()) {
        return back()
            ->withErrors($validator)
            ->withInput();
    }
    $dbData = User::where('id',Auth::user()->id)->first();
    $dbPassword =$dbData->password;

    $hashNewPassword = Hash::make($request->newPassword);

    if(Hash::check($request->oldPassword, $dbPassword)){
        // dd('correct');
        User::where('id',Auth::user()->id)->update([
            'password' => $hashNewPassword
        ]);
        return redirect()->route('dashboard');
    }
    else {
        return back()->with(['Failed'=>'Old Password do not match']);
    }
    }

    //user validation check
   private function userValidationCheck($request){
    return Validator::make($request->all(), [
        'name' => 'required|unique:users,name,' . Auth::user()->id . '|max:255',
        'email' => 'required|email',
    ]);
    }

        // password validation check
    private function passwordValidationCheck($request){
        return Validator::make($request->all(), [
        'oldPassword' => 'required',
        'newPassword' => 'required|min:8|max:15',
        'confirmPassword' => 'required|same:newPassword|min:8|max:15',
    ]);
    }

}
