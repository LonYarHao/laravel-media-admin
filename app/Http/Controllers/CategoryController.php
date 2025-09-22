<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Validator;


class CategoryController extends Controller
{
    // category
    public function index(){
        $category = Category::get();
        return view('admin.category.index',compact('category'));
    }

    //category create
    public function categoryCreate(Request $request){

         $validator = $this->categoryValidationCheck($request);

            if ($validator->fails()) {
                return back()
                            ->withErrors($validator)
                            ->withInput();
            }
       $data = $this->getCategoryData($request);
       Category::create($data);
       return back();
    }
    // delete category
    public function deleteCategory($id){
      //dd($id);
      Category::where('category_id',$id)->delete();
      return back()->with(['deleteSuccess'=> 'deleted category successfully!']);
    }

   // search category
    public function categorySearch(Request $request){
       //$searchKey = $request->categorySearch;

       $category = Category::select('category_id', 'title', 'description')
                             ->when(request('categorySearch'), function($query){
                                $query->whereAny(
                                    ['categories.category_id','categories.title','categories.description'],
                                    'like',
                                    '%'.request('categorySearch').'%'
                                );
        })
        ->get();

    return view('admin.category.index', compact('category'));
    }

    // edit category page
    public function categoryEditPage($id){
        $category = Category::where('category_id',$id)->first();
      return view('admin.category.categoryEdit',compact('category'));
    }

    // update category
    public function categoryUpdate($id, Request $request){
            // validate
            $validator = $this->categoryValidationCheck($request);

            if ($validator->fails()) {
                return back()
                    ->withErrors($validator)
                    ->withInput();
            }

    // update data
            Category::where('category_id', $id)->update([
                'title' => $request->categoryName,
                'description' => $request->categoryDescription,
            ]);
    Alert::success('Success', 'Category updated successfully!');
    return to_route('admin#Category');
}


    // get category data
    private function getCategoryData($request){
        return [
         'title' => $request->categoryName,
         'description' => $request->categoryDescription,
       ];
    }

    // category validation check
     private function categoryValidationCheck($request){
    return Validator::make($request->all(), [
        'categoryName' => 'required',
        'categoryDescription' => 'required',
    ]);
    }
}
