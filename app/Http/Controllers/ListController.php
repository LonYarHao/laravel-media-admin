<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ListController extends Controller
{
    // admin list
    public function index(){
        $userData = User::select('id','name','email','address','phone','gender')
                          ->get();
        return view('admin.list.index',compact('userData'));
    }

    //delete admin account
    public function deleteAccount($id){
     //dd($id);
     User::where('id',$id)->delete();
     return back()->with(['deleteSuccess'=>'admin account successfully deleted']);
    }

    //search admin account
 public function listSearch(Request $request){
    //$searchKey = $request->adminSearchKey;

    $userData = User::select('id', 'name', 'email', 'phone', 'address', 'gender')
         ->when( request('adminSearchKey') ,function($query){
                        $query->whereAny( ['users.id','users.name','users.email','users.phone','users.address','users.gender'] ,
                        'like' , '%'.request('adminSearchKey').'%' );
                    })
        ->get();

    return view('admin.list.index', compact('userData'));
}

}
